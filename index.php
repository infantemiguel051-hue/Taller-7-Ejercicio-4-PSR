<?php

require_once __DIR__ ."/vendor/autoload.php";

use View\PeliculasVista;
use Controller\PeliculaController;

$vista = new PeliculasVista();
$controller = new PeliculaController($vista);

$controller->gestionarCatalogo(); 