<?php
    require_once 'MVC/modelo/Mprofesor.php';

    class Cprofesor {
        public $vista;
        public $mensaje;

        function listarProfesores() {
            $modelo = new Mprofesor();
            $profesores = $modelo->obtenerProfesores();
            $this->vista = 'MVC/vista/listarProfesores.php';
            return $profesores;
        }
        
        function obtenerProfesor($id) {
            $modelo = new Mprofesor();
            $profesor = $modelo->obtenerProfesor($id);
            return $profesor;
        }

        function altaProfesor() {
            if (isset($_POST["nombre"])) $nombre = $_POST["nombre"];
            if (isset($_POST["siglas"])) $siglas = $_POST["siglas"];
            if (isset($_POST["correo"])) $correo = $_POST["correo"];
            $etapa = $_POST["etapa"] ?? $etapa = null;
            if (isset($_POST["tutor"])) $tutor = $_POST["tutor"];

            $this->vista = 'MVC/vista/validacion.php';

            if ($this->validar($nombre, $siglas, $correo, $tutor)) {
                $modelo = new Mprofesor();
                $val = $modelo->altaProfesor($nombre, $siglas, $correo, $etapa, $tutor);

                if ($val) $this->mensaje = "Guardado correctamente";
                else $this->mensaje = "Error";
            }

            else {
                $this->mensaje = "Error";
            }
        }
        
        function obtenerProfModificar() {
            if (isset($_GET["id"])) $id = $_GET["id"];

            if ($id) {
                $modelo = new Mprofesor();
                $this->vista = 'MVC/vista/modificacionProfesor.php';
                $profesor = $modelo->obtenerProfesor($id);
                return $profesor;
            }

            else {
                $this->mensaje = "No se ha podido obtener al profesor";
                $this->vista = 'validacion.php';
            }
        }

        function modificarProfesor() {
            if (isset($_GET["id"])) $id = $_GET["id"];
            if (isset($_POST["nombre"])) $nombre = $_POST["nombre"];
            if (isset($_POST["siglas"])) $siglas = $_POST["siglas"];
            if (isset($_POST["correo"])) $correo = $_POST["correo"];
            $etapa = $_POST["etapa"] ?? null;
            if (isset($_POST["tutor"])) $tutor = $_POST["tutor"];

            $this->vista = "MVC/vista/validacion.php";

            if ($this->validar($nombre, $siglas, $correo, $tutor)) {
                $modelo = new Mprofesor();
                $val = $modelo->modificarProfesor($id, $nombre, $siglas, $correo, $etapa, $tutor);

                if ($val) $this->mensaje = "Modificado correctamente";
                else $this->mensaje = "Error";
            }

            else {
                $this->mensaje = "Error";
            }
        }

        function obtenerProfEliminar() {
            if (isset($_GET["id"])) $id = $_GET["id"];

            if ($id) {
                $modelo = new Mprofesor();
                $profesor = $modelo->obtenerProfesor($id);
                $this->vista = "MVC/vista/confirmarEliminar.php";
                return $profesor;
            }

            else {
                $this->mensaje = "No se ha podido obtener al profesor";
                $this->vista = 'MVC/vista/validacion.php';
            }
        }

        function eliminarProfesor() {
            if (isset($_GET["id"])) $id = $_GET["id"];

            $this->vista = "MVC/vista/validacion.php";

            if ($id) {
                $modelo = new Mprofesor();
                $val = $modelo->eliminarProfesor($id);

                if ($val) $this->mensaje = "Eliminado correctamente";
                else $this->mensaje = "Error al eliminar al profesor";
            }

            else {
                $this->vista = "Error al eliminar al profesor";
            }
        }

        function validar($nombre, $siglas, $correo, $tutor) {
            return (!empty($nombre) && !empty($siglas) && !empty($correo) && !empty($tutor)); 
        }
    }
?>