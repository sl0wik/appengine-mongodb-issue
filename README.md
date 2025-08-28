Run: `gcloud builds submit . --pack image=gcr.io/{PROJECT}/appengine-mongodb-issue`

Error:
```
Warning: PHP Startup: Unable to load dynamic library 'mongodb.so' (tried: /layers/google.php.runtime/php/lib/php/extensions/no-debug-non-zts-20240924/mongodb.so (libsnappy.so.1: cannot open shared object file: No such file or directory), /layers/google.php.runtime/php/lib/php/extensions/no-debug-non-zts-20240924/mongodb.so.so (/layers/google.php.runtime/php/lib/php/extensions/no-debug-non-zts-20240924/mongodb.so.so: cannot open shared object file: No such file or directory)) in Unknown on line 0
```

Documentation:
https://cloud.google.com/appengine/docs/standard/php-gen2/runtime#dynamically_loadable_extensions