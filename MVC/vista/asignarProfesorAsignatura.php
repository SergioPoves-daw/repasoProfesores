<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="MVC/vista/style.css">
        <title>Asignación</title>
    </head>
    <body>
        <h1>ASIGNACIÓN</h1>
        <form action="index.php?controlador=Casignar&metodo=asignarDatos" method="POST">
            <label for="clase">Clase: </label>
            <select id="clase" name="clase">
                <?php
                    foreach($datos["clases"] as $clase) {
                        echo '<option value="' , $clase["idClase"] . '">' . $clase["nombre"] . '</option>';
                    }
                ?>
            </select>
        </form>
    </body>
</html>