<?php
    class Cinicio {
        public $vista;

        function mostrarMenu() {
            $this->vista = 'MVC/vista/menu.html';
        }

        function mostrarValidacion() {
            $this->vista = 'MVC/vista/validacion.php';
        }
    }
?>