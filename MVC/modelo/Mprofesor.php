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

        function obtenerProfesor($id) {
            $sql = 'SELECT * FROM profesores WHERE idProfesor = ' . $id . ';';
            $res = $this->conexion->query($sql);
            return $res->fetch_assoc();
        }

        function altaProfesor($nombre, $siglas, $correo, $etapa, $tutor) {
            try {
                $sql = 'INSERT INTO profesores (nombreApellidos, siglas, correo, etapa_principal, tutor) VALUES (?, ?, ?, ?, ?)';
                $stmt = $this->conexion->prepare($sql);

                $stmt->bind_param('sssss', $nombre, $siglas, $correo, $etapa, $tutor);
                $stmt->execute();

                return $stmt->affected_rows > 0;
            }
            
            catch (Exception $e) {
                echo '<p>Error ' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
                return false;
            }
        }

        function modificarProfesor($id, $nombre, $siglas, $correo, $etapa, $tutor) {
            try {
                $sql = 'UPDATE profesores SET nombreApellidos= ?, siglas= ?, correo = ?, etapa_principal = ?, tutor = ? WHERE idProfesor = ?;';
                
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param('sssssi', $nombre, $siglas, $correo, $etapa, $tutor, $id);
                $stmt->execute();

                return $stmt->affected_rows > 0;
            }

            catch (Exception $e) {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
                return false;
            }
        }

        function eliminarProfesor($id) {
            try {
                $sql = "DELETE FROM profesores WHERE idProfesor = ?;";

                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param('i', $id);
                $stmt->execute();

                return $stmt->affected_rows > 0;
            }

            catch (Exception $e) {
                echo '<p>' . $this->conexion->errno . ': ' . $this->conexion->error . '</p>';
                return false;
            }
        }
    }
?>