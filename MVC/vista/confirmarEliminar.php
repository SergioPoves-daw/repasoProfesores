<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="MVC/vista/style.css">
        <title>Eliminar</title>
    </head>
    <body>
        <h1>ELIMINAR PROFESOR</h1>
        <p>Estás seguro de que deseas eliminar al profesor <?php echo $datos["nombreApellidos"] ?>?</p>
        <a href="index.php?controlador=Cprofesor&metodo=eliminarProfesor&id=<?php echo $datos["idProfesor"] ?>">Si</a>
        <a href="index.php?controlador=Cprofesor&metodo=listarProfesores">No</a>
    </body>
</html>