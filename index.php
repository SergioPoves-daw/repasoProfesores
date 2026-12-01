<?php
    DEFINE('CONTROLADOR', 'Cinicio');
    DEFINE('METODO', 'mostrarMenu');

    $controlador = $_GET["controlador"] ?? CONTROLADOR;
    $metodo = $_GET["metodo"] ?? METODO;

    require_once 'MVC/controlador/' . $controlador . '.php';

    $proceso = new $controlador();
    $datos = $proceso->$metodo();
    include $proceso->vista;
?>