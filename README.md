# App Engine MongoDB Issue Reproduction

This project demonstrates a Google App Engine buildpack issue with the MongoDB PHP extension and tests Firestore MongoDB compatibility.

## The Issue

When deploying PHP 8.4 applications with MongoDB extension to App Engine, the deployment may fail with:

```
Warning: PHP Startup: Unable to load dynamic library 'mongodb.so' (tried: /layers/google.php.runtime/php/lib/php/extensions/no-debug-non-zts-20240924/mongodb.so (libsnappy.so.1: cannot open shared object file: No such file or directory), /layers/google.php.runtime/php/lib/php/extensions/no-debug-non-zts-20240924/mongodb.so.so (/layers/google.php.runtime/php/lib/php/extensions/no-debug-non-zts-20240924/mongodb.so.so: cannot open shared object file: No such file or directory)) in Unknown on line 0
```

**Root Cause**: The MongoDB extension requires `libsnappy.so.1` which is missing from the standard buildpack.

**Issue Tracking**: https://github.com/GoogleCloudPlatform/buildpacks/issues/550

## Deployment and Testing

### Deploy to App Engine

```bash
# Set your Firestore credentials
export MONGODB_USERNAME=your-user
export MONGODB_PASSWORD=your-pass
export MONGODB_CONNECTION_STRING=your-uid.nam5.firestore.goog:443
export MONGODB_DATABASE=test
export PROJECT_ID=your-project-id

# Deploy to App Engine
./deploy
```

The deploy script will:
1. Create app.yaml with your environment variables
2. Deploy to App Engine
3. Test the deployed service
4. Display the service URL

### Manual Deployment

```bash
gcloud app deploy --project=your-project-id
```

Then visit: `https://mongodb-test-dot-your-project-id.uc.r.appspot.com`

## Firestore MongoDB Connectivity Testing

The project includes comprehensive Firestore connectivity testing in `index.php`:

1. Connects to Firestore using MongoDB protocol
2. Lists databases and collections
3. Performs insert/retrieve operations
4. Validates full CRUD functionality

### Configuration

Set these environment variables (see `.env.example`):

- `MONGODB_USERNAME` - Your Firestore database user
- `MONGODB_PASSWORD` - User password
- `MONGODB_CONNECTION_STRING` - Format: `<uid>.<region>.firestore.goog:443`
- `MONGODB_DATABASE` - Database name (e.g., "test")

### Local Testing (requires MongoDB/Firestore access)

```bash
export MONGODB_USERNAME=your-user
export MONGODB_PASSWORD=your-pass
export MONGODB_CONNECTION_STRING=your-uid.nam5.firestore.goog:443
export MONGODB_DATABASE=test
php index.php
```

Note: Local testing requires the MongoDB PHP extension to be installed locally.

## Documentation

- [App Engine PHP Runtime](https://cloud.google.com/appengine/docs/standard/php-gen2/runtime#dynamically_loadable_extensions)
- [Firestore MongoDB Compatibility - Create and Query](https://cloud.google.com/firestore/mongodb-compatibility/docs/create-and-query-database)
- [Firestore MongoDB Compatibility - Connect](https://cloud.google.com/firestore/mongodb-compatibility/docs/connect)