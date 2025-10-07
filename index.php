<?php
require_once __DIR__ . '/vendor/autoload.php';

// Firestore MongoDB connection test
// Connection string format: mongodb://<username>:<password>@<uid>.nam5.firestore.goog:443/<database>?loadBalanced=true&tls=true&authMechanism=SCRAM-SHA-256&retryWrites=false

// Get connection details from environment variables
$username = getenv('MONGODB_USERNAME') ?: 'test-user';
$password = getenv('MONGODB_PASSWORD') ?: 'test-password';
$connectionString = getenv('MONGODB_CONNECTION_STRING') ?: 'localhost:27017';
$database = getenv('MONGODB_DATABASE') ?: 'test';

// Build full connection URI
$uri = sprintf(
    'mongodb://%s:%s@%s/%s?loadBalanced=true&tls=true&authMechanism=SCRAM-SHA-256&retryWrites=false',
    urlencode($username),
    urlencode($password),
    $connectionString,
    $database
);

echo "=== Firestore MongoDB Connection Test ===\n\n";

try {
    echo "Attempting to connect to Firestore...\n";
    echo "Connection string: " . preg_replace('/:[^:]*@/', ':****@', $uri) . "\n\n";

    $client = new MongoDB\Client($uri);

    // Test connection by listing databases
    echo "Connection successful!\n\n";

    echo "Available databases:\n";
    foreach ($client->listDatabases() as $dbInfo) {
        echo "- " . $dbInfo['name'] . "\n";
    }

    // Try to access the specified database and list collections
    $db = $client->selectDatabase($database);
    echo "\nCollections in '$database' database:\n";
    foreach ($db->listCollections() as $collectionInfo) {
        echo "- " . $collectionInfo['name'] . "\n";
    }

    // Try a simple operation
    $collection = $db->selectCollection('test_collection');
    $insertResult = $collection->insertOne(['test' => 'document', 'timestamp' => time()]);
    echo "\nTest document inserted with ID: " . $insertResult->getInsertedId() . "\n";

    $document = $collection->findOne(['_id' => $insertResult->getInsertedId()]);
    echo "Retrieved document: " . json_encode($document) . "\n";

    echo "\n✓ All tests passed successfully!\n";

} catch (MongoDB\Driver\Exception\Exception $e) {
    echo "✗ MongoDB Connection Error:\n";
    echo "Type: " . get_class($e) . "\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "Code: " . $e->getCode() . "\n";
    exit(1);
} catch (Exception $e) {
    echo "✗ General Error:\n";
    echo "Message: " . $e->getMessage() . "\n";
    exit(1);
}