<?php
    class Mprofesor {
        public $conexion;

        function __construct() {
            require_once 'configdb.php';
            $this->conexion = $conexion;
        }

        function obtenerProfesores() {
            $sql = 'SELECT * FROM profesores';
            $resultado = $this->conexion->query($sql);
            $profesores = [];

            while ($profesor = $resultado->fetch_assoc()) {
                $profesores[] = $profesor;
            }

            return $profesores;
        }
    }
?>