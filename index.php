<?php
    DEFINE('CONTROLADOR', 'Cprofesor');
    DEFINE('METODO', 'listarProfesores');

    $controlador = $_GET["controlador"] ?? CONTROLADOR;
    $metodo = $_GET["metodo"] ?? METODO;

    require_once $controlador . '.php';

    $proceso = new $controlador();
    $datos = $proceso->$metodo();
    include $proceso->vista;
?>