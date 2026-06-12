<?php

require_once __DIR__ . '/../vendor/autoload.php';

try {

    $client = new MongoDB\Client(
        "mongodb://admin:admin123@172.31.32.139:27017/admin"
    );

    $dbMongo = $client->dinoco_social;

} catch (Exception $e) {

    die("Error MongoDB: " . $e->getMessage());

}
