<?php

use Slim\Factory\AppFactory;
use Src\Models\UserModel;

require __DIR__ . '/../vendor/autoload.php';

$dbSettings = require __DIR__ . '/../app/config/db.php';


try {
    $pdo = new PDO(
        "{$dbSettings['driver']}:host={$dbSettings['host']};dbname={$dbSettings['database']};charset={$dbSettings['charset']}",
        $dbSettings['username'],
        $dbSettings['password'],
        $dbSettings['options']
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$userModel = new UserModel($pdo);

$app = AppFactory::create();

require __DIR__ . '/../app/routes/web.php';
require __DIR__ . '/../app/routes/api.php';

$app->run();