<?php

//conexion a la base de datos por PDO

$DSN = 'mysql:host=localhost;dbname=sistema_clientes';
$USUARIO = 'root';
$CONTRASENA = '';
$opciones = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];


try {
    $conexion = new PDO($DSN, $USUARIO, $CONTRASENA, $opciones);
} catch (PDOException $e) {
    echo 'Error de conexión: ' . $e->getMessage();
    exit;
}
