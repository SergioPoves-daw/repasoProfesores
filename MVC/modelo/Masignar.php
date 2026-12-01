<?php
    class Masignar {
        public $conexion;

        function __construct() {
            require_once 'configdb.php';
            $this->conexion = $conexion;
        }

        function obtenerClasesAsignaturasProfesores() {
            $datos = [
                "clases" => [],
                "asignaturas" => [],
                "profesores" => []
            ];

            try {
                $sql = "SELECT idClase, nombre FROM clases";
                $res = $this->conexion->query($sql);

                while ($fila = $res->fetch_assoc()) {
                    $datos["clases"][] = $fila;
                    print_r($datos);
                }

                return $datos;
            }

            catch (Exception $e) {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error - '</p>';
            }
        }
    }
?>