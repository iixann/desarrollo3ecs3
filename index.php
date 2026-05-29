<?php

//Pantalla principal y de interfaz de usuario. Debe requerir la conexión, ejecutar una consulta de lectura (SELECT) y recorrer los registros para listarlos dentro de una tabla HTML. Cada fila de cliente debe incluir un botón o enlace de acción para eliminar. 

require 'conexion.php';

$sql = 'SELECT * FROM clientes';
$stmt = $conexion->prepare($sql);
$stmt->execute();
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes</title>
</head>

<body>
    <h1>Listado de Clientes</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($clientes as $cliente): ?>
            <tr>
                <td><?php echo ($cliente['id']); ?></td>
                <td><?php echo ($cliente['nombre']); ?></td>
                <td><?php echo ($cliente['email']); ?></td>
                <td><a href="eliminar.php?id=<?php echo $cliente['id']; ?>">Eliminar</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>