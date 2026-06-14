<?php 
 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GET Y POST</title>
</head>
<body>
    <h1>Prueba ejercicio GET y POST</h1>
    <hr>
    <h2>EJERCICIO GET</h2>
    <p>Dale clic a alguno de los enlaces</p>

    <nav>
        <a href="recibir_get.php?curso=inicio">Inicio</a>
        <a href="recibir_get.php?curso=unidades">Unidades</a>
        <a href="recibir_get.php?curso=contacto">Contacto</a>
    </nav>

    <hr>
    <h2>EJERCICIO POST</h2>
    <form method="POST" action="recibir_post.php"> 
        <label> Nombre: </label><br>
        <input type="text" name="nombre"><br>

        <label> Correo: </label><br>
        <input type="email" name="correo">
        <br>
        <br>
        <button type="submit">Enviar</button>

    </form>
</body>
</html>