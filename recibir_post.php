<?php
$nombre = $_POST["nombre"] ?? "";
$correo = $_POST["correo"] ?? "";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos recibidos POST</title>
</head>
<body>
    <h1>DATOS RECIBIDOS CON POST</h1>
    <p><strong>Nombre: </strong> <?= $nombre ?></p>
    <p><strong>Correo: </strong> <?= $correo ?></p>

    <a href="index.php">Regresar</a>
</body>
</html>