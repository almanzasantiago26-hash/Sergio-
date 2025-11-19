<?php

require "controller.php";

$controller = new controller;

$controller->index();

if ($_SERVER['REQUEST_METHOD'] === "POST"){
    $controller->guardar();
}