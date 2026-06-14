<?php

$curso= $_GET["curso"] ?? "No definido";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos recibidos GET</title>
</head>
<body>
    <h1>DATOS QUE RECIBIO EL GET</h1>
    <p>El curso seleccionado fue:</p>
    <strong><?= $curso ?></strong>

    <br><br>
    <a href="index.php">Regresar</a>
</body>
</html>