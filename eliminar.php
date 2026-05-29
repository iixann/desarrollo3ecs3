<?php

//Recibe el id del cliente por parámetro a través de la URL (método GET), procesa la baja en la base de datos y redirige al listado principal. 

require 'conexion.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = 'DELETE FROM clientes WHERE id = :id';
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
}
header('Location: index.php');
exit;
