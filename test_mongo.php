<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "Inicio<br>";

require_once 'config/mongodb.php';

echo "Mongo cargado<br>";

try {

    $dbMongo->test->insertOne([
        'mensaje' => 'Conexion exitosa',
        'fecha' => new MongoDB\BSON\UTCDateTime()
    ]);

    echo "MongoDB FUNCIONA";

} catch (Exception $e) {

    echo "ERROR: " . $e->getMessage();

}