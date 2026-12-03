<?php

function conectar():PDO{
    $host='127.0.0.1';
    $db='proyecto_multiframework';
    $usuario='root';
    $clave='';

    return new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $usuario, $clave, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}
