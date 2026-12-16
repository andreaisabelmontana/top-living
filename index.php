<?php

/*if (isset($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
	$protocol = trim($_SERVER['HTTP_X_FORWARDED_PROTO']);
}
elseif (isset($_SERVER['REQUEST_SCHEME'])) {
	$protocol = trim($_SERVER['REQUEST_SCHEME']);
}
else {
	$protocol = 'http';
}

if ($protocol == 'http') {
	header('Location: https://topliving.com.co/');
	exit();
}*/

ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);

require "vendor/autoload.php";

foreach (glob(__DIR__ . "/app/*.php") as $filename) {
	include $filename;
}

include "ficha/app/DetailPageController.php";

use App\IndexPageController;
use App\ListaPageController;
use App\DetallePageController;
use App\DetailPageController;

$index = new IndexPageController();
$lista = new ListaPageController();
$detalle = new DetallePageController();
$details = new DetailPageController();

$dotenv = Dotenv\Dotenv::create(__DIR__);
$dotenv->load();

//Index y subpáginas
Flight::route("/", array($index, "index"));
Flight::route("/nosotros", array($index, "nosotros"));
Flight::route("/contacto", array($index, "contacto"));
Flight::route("/equipo", array($index, "equipo"));
Flight::route("/diseno", array($index, "diseno"));
Flight::route("/publica", array($index, "publica"));

//Búsqueda de inmuebles
Flight::route("/busqueda/*", array($lista, "index"));

//Búsqueda de proyectos
Flight::route('/proyectos/*', array($lista, 'proyects'));

//Filtro para el mapa
Flight::route("/filtro/mapa/@cantidad/@filtros", function($cantidad, $filtros) use ($index) {
	echo $index->recientes($cantidad, $filtros, 1);
});

//Detalle del Inmueble
Flight::route("/inmuebles/@name/@codigo", function($name, $codigo) use ($detalle) {
	echo $detalle->index($name, $codigo);
});

// Detalle del proyecto
Flight::route('/proyecto/@name/@codigo', function($name, $codigo) use ($detalle) {
	echo $detalle->proyecto($codigo);
});

// Limpiar caché
Flight::route("/clear-cache", [$index, "clearCache"]);

// Flight::map("notFound", function() use ($index) {
// 	echo $index->error404();
// });
//
// Flight::map("error", function() use ($index) {
// 	echo $index->error404();
// });

Flight::route("POST /svr/form", array($index, "form"));

Flight::route("/ficha/@name/@codigo/@agente", function($name, $codigo, $agente) use ($details) {
	echo $details->index($codigo, $agente);
});

Flight::start();
