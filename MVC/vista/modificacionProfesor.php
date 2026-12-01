<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="MVC/vista/style.css">
        <title>Modificar</title>
    </head>
    <body>
        <h1>Modificar profesor <?php echo $datos["nombreApellidos"] ?></h1>
        <form action="index.php?controlador=Cprofesor&metodo=modificarProfesor&id=<?php echo $datos["idProfesor"] ?>" method="POST">
            <p>
                <label for="nombre">Nombre: </label>
                <input id="nombre" name="nombre" placeholder="Nombre del profesor" value="<?php echo $datos["nombreApellidos"] ?>" size=30/>
            </p>
            
            <p>
                <label for="siglas">Siglas: </label>
                <input id="siglas" name="siglas" placeholder="Nombre del profesor" value="<?php echo $datos["siglas"] ?>"/>
            </p>

            <p>
                <label for="correo">Correo: </label>
                <input id="correo" name="correo" placeholder="Nombre del profesor" value="<?php echo $datos["correo"] ?>"/>
            </p>

            <p>
                <p>Etapa principal (opcional): </p>
                <input type="radio" name="etapa" id="null" value="" <?php echo ($datos["etapa_principal"] === null) ? 'checked' : '' ?>/>
                <label for="null">Sin especificar</label>

                <input type="radio" name="etapa" id="eso" value="ESO" <?php echo ($datos["etapa_principal"] === "ESO") ? 'checked' : '' ?>>
                <label for="eso">ESO</label>

                <input type="radio" name="etapa" id="bachillerato" value="Bachillerato" <?php echo ($datos["etapa_principal"] === "Bachillerato") ? 'checked' : '' ?>>
                <label for="bachillerato">Bachillerato</label>

                <input type="radio" name="etapa" id="ciclos" value="Ciclos" <?php echo ($datos["etapa_principal"] === "Ciclos") ? 'checked' : '' ?>>
                <label for="ciclos">Ciclos</label>
            </p>

            <p>
                <p>Tutor: </p>
                <input type="radio" name="tutor" id="si" value="SI" checked>
                <label for="si">Si</label>

                <input type="radio" name="tutor" id="NO" value="NO">
                <label for="no">No</label>
            </p>

            <input type="submit" value="Modificar">
        </form>
        <a href="index.php?controlador=Cprofesor&metodo=listarProfesores">Volver</a>
    </body>
</html>