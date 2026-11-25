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
    }
?>