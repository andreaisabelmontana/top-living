<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "vendor/autoload.php";

foreach (glob(__DIR__ . "/app/*.php") as $filename) {
	include $filename;
}

use App\DetallePageController;

$detalle = new DetallePageController();

$dotenv = new Dotenv\Dotenv(__DIR__);
$dotenv->load();

Flight::route("/@name/@codigo/@agente", function($name, $codigo, $agente) use ($detalle) {
	echo $detalle->index($codigo, $agente);
});

Flight::start();
