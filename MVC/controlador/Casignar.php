<?php
    require_once 'MVC/modelo/Masignar.php';

    class Casignar {
        public $mensaje;
        public $vista;

        function obtenerClasesAsignaturasProfesores() {
            $modelo = new Masignar();
            $datos = $modelo->obtenerClasesAsignaturasProfesores();
            $this->vista = "MVC/vista/asignarProfesorAsignatura.php";
            return $datos;
        }
    }
?>