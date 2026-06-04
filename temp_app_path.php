<?php
$app = require __DIR__.'/bootstrap/app.php';
echo get_class($app) . PHP_EOL;
echo $app->getCachedPackagesPath() . PHP_EOL;
