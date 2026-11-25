<?php
    DEFINE('CONTROLADOR', 'Cprofesor');
    DEFINE('METODO', 'listarProfesores');

    $controlador = CONTROLADOR ?? $_GET["controlador"];
    $metodo = METODO ?? $_GET["metodo"];

    require_once $controlador . '.php';

    $proceso = new $controlador();
    $datos = $proceso->$metodo();
    include $proceso->vista;
?>