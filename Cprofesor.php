<?php
    require_once 'Mprofesor.php';

    class Cprofesor {
        public $vista;
        public $mensaje;

        function listarProfesores() {
            $modelo = new Mprofesor();
            $profesores = $modelo->obtenerProfesores();
            $this->vista = 'listarProfesores.php';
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

            $this->vista = 'validacion.php';

            if ($this->validar($nombre, $siglas, $correo, $tutor)) {
                $modelo = new Mprofesor();
                $modelo->altaProfesor($nombre, $siglas, $correo, $etapa, $tutor);
                $this->mensaje = "Guardado correctamente";
            }

            else {
                $this->mensaje = "Error";
            }
        }
        
        function obtenerProfModificar() {
            if (isset($_GET["id"])) $id = $_GET["id"];

            if ($id) {
                $modelo = new Mprofesor();
                $this->vista = 'modificacionProfesor.php';
                $profesor = $modelo->obtenerProfesor($id);
                return $profesor;
            }

            else {
                $this->mensaje = "No se ha podido obtener al profesor";
                $this->vista = 'validacion.php';
            }
            
        }

        function validar($nombre, $siglas, $correo, $tutor) {
            return (!empty($nombre) && !empty($siglas) && !empty($correo) && !empty($tutor)); 
        }
    }
?>