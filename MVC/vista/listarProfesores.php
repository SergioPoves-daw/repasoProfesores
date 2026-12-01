<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="MVC/vista/style.css">
        <title>Lista de profesores</title>
    </head>
    <body>
        <h1>LISTA DE PROFESORES</h1>
        <table>
            <tr>
                <th>Nombre</th>
                <th>Siglas</th>
                <th>Correo</th>
                <th>Etapa principal</th>
                <th>Tutor</th>
                <th>Gestión</th>
            </tr>
            <?php
                if (isset($datos)) {
                    foreach ($datos as $profesor) {
                        echo '<tr>';
                            echo '<td>' . $profesor["nombreApellidos"] . '</td>';
                            echo '<td>' . $profesor["siglas"] . '</td>';
                            echo '<td>' . $profesor["correo"] . '</td>';
                            echo '<td>' . $profesor["etapa_principal"] . '</td>';
                            echo '<td>' . $profesor["tutor"] . '</td>';
                            echo '<td>
                                <a href="index.php?controlador=Cprofesor&metodo=obtenerProfModificar&id=' . $profesor["idProfesor"] . '">M</a>
                                <a href="index.php?controlador=Cprofesor&metodo=obtenerProfEliminar&id=' . $profesor["idProfesor"] . '">E</a>
                            </td>';
                        echo '<tr>';
                    }
                }

                else {
                    echo '<tr>';
                    echo '<td>No hay profesores</td>';
                    echo '<tr>';
                }
            ?>
        </table>
        <a href="MVC/vista/altaProfesor.html">Añadir</a>
        <a href="index.php">Volver</a>
    </body>
</html>