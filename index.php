<?php
require_once __DIR__ . '/vendor/autoload.php';

// Test different authentication approaches with Firestore

$username = getenv('MONGODB_USERNAME') ?: 'test-user';
$password = getenv('MONGODB_PASSWORD') ?: 'test-password';
$connectionString = getenv('MONGODB_CONNECTION_STRING') ?: 'localhost:27017';
$database = getenv('MONGODB_DATABASE') ?: 'test';

echo "=== Firestore MongoDB Authentication Tests ===\n\n";

// Display MongoDB extension info
echo "MongoDB Extension Info:\n";
if (extension_loaded('mongodb')) {
    $mongoExtVersion = phpversion('mongodb');
    echo "✓ MongoDB extension loaded\n";
    echo "  Version: $mongoExtVersion\n";
    echo "  PHP Version: " . phpversion() . "\n";
} else {
    echo "✗ MongoDB extension NOT loaded\n";
}

echo "\nTesting with:\n";
echo "Username: $username\n";
echo "Connection: $connectionString\n";
echo "Database: $database\n\n";

// Test 1: SCRAM-SHA-256 (standard)
echo "Test 1: SCRAM-SHA-256 with standard encoding\n";
try {
    $uri = sprintf(
        'mongodb://%s:%s@%s/%s?loadBalanced=true&authMechanism=SCRAM-SHA-256&tls=true&retryWrites=false',
        urlencode($username),
        urlencode($password),
        $connectionString,
        $database
    );
    $client = new MongoDB\Client($uri);
    $result = $client->selectDatabase($database)->command(['ping' => 1]);
    echo "✓ SUCCESS with SCRAM-SHA-256\n\n";
} catch (Exception $e) {
    echo "✗ FAILED: " . $e->getMessage() . "\n\n";
}

// Test 2: SCRAM-SHA-1
echo "Test 2: SCRAM-SHA-1\n";
try {
    $uri = sprintf(
        'mongodb://%s:%s@%s/%s?loadBalanced=true&authMechanism=SCRAM-SHA-1&tls=true&retryWrites=false',
        urlencode($username),
        urlencode($password),
        $connectionString,
        $database
    );
    $client = new MongoDB\Client($uri);
    $result = $client->selectDatabase($database)->command(['ping' => 1]);
    echo "✓ SUCCESS with SCRAM-SHA-1\n\n";
} catch (Exception $e) {
    echo "✗ FAILED: " . $e->getMessage() . "\n\n";
}

// Test 3: No explicit auth mechanism (let driver choose)
echo "Test 3: No explicit authMechanism\n";
try {
    $uri = sprintf(
        'mongodb://%s:%s@%s/%s?loadBalanced=true&tls=true&retryWrites=false',
        urlencode($username),
        urlencode($password),
        $connectionString,
        $database
    );
    $client = new MongoDB\Client($uri);
    $result = $client->selectDatabase($database)->command(['ping' => 1]);
    echo "✓ SUCCESS with auto-selected mechanism\n\n";
} catch (Exception $e) {
    echo "✗ FAILED: " . $e->getMessage() . "\n\n";
}

// Test 4: Different password encoding
echo "Test 4: Raw password (no URL encoding)\n";
try {
    $uri = sprintf(
        'mongodb://%s:%s@%s/%s?loadBalanced=true&authMechanism=SCRAM-SHA-256&tls=true&retryWrites=false',
        $username,
        $password,
        $connectionString,
        $database
    );
    $client = new MongoDB\Client($uri);
    $result = $client->selectDatabase($database)->command(['ping' => 1]);
    echo "✓ SUCCESS with raw password\n\n";
} catch (Exception $e) {
    echo "✗ FAILED: " . $e->getMessage() . "\n\n";
}

echo "=== Tests Complete ===\n";
