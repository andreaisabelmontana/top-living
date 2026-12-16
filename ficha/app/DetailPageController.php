<?php

namespace app;

require_once "AuthorizationController.php";

use duncan3dc\Laravel\BladeInstance;

class DetailPageController {

	use AuthorizationControllerFicha;

	public function index($codigo, $agente) {

		// echo $_SERVER['DOCUMENT_ROOT']; die;

		$blade = new BladeInstance($_SERVER['DOCUMENT_ROOT'] . "/ficha/views", $_SERVER['DOCUMENT_ROOT'] . "/ficha/cache/views");

		$codigo = base64_decode($codigo);
		$agente = base64_decode($agente);

		$inmueble = $this->detalle($codigo)["data"][0];
		$asesor = $this->broker($agente)["data"];

		if ($inmueble["images"]) {
			$meta_image = $inmueble["images"][0]["imageurl"];
		}
		else {
			$meta_image = "/assets/img/logo.png";
		}

		$meta_description = substr($inmueble["description"], 0, 100)."...";
		$meta_title = ucfirst(strtolower($inmueble["type"])). " en " .strtolower($inmueble["biz"]). " en ".strtolower($inmueble["neighborhood"]) . " - " . $this->functions->cletter($asesor["inmo"]["name"]);
		$meta_url = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

		if ($inmueble["images"]) {
			$data = getimagesize($inmueble["images"][0]["imageurl"]);
			$width = $data[0];
			$height = $data[1];
		}
		else {
			$width = "500";
			$height = "500";
		}

		$imagenes = [];

		foreach ($inmueble["images"] as $images) {
			array_push($imagenes, $images["imageurl"]);
		}

		$interiores = 0;
		$exteriores = 0;
		$sector = 0;
		$generales = 0;

		foreach ($inmueble["amenities"] as $caracteristica) {
			if ($caracteristica["type"] == "1") {
				$interiores = 1;
			}

			if ($caracteristica["type"] == "2") {
				$exteriores = 1;
			}

			if ($caracteristica["type"] == "3") {
				$sector = 1;
			}

			if ($caracteristica["type"] == "4") {
				$generales = 1;
			}
		}

		echo $blade->render("templates.header", array(
			"detalle" => 2,
			"inmobiliaria" => $this->functions->cletter($asesor["inmo"]["name"]),
			"inmueble" => $inmueble,
			"asesor" => $asesor,
			"width" => $width,
			"height" => $height,
			"titulo" => $meta_title,
			"meta_image" => $meta_image,
			"meta_description" => $meta_description,
			"meta_title" => $meta_title,
			"meta_url" => $meta_url
		));

		echo $blade->render("detalle", array(
			"codigo" => $codigo,
			"clase" => $this->functions,
			"imagenes" => $imagenes,
			"inmueble" => $inmueble,
			"asesor" => $asesor,
			"meta_url" => $meta_url,
			"interiores" => $interiores,
			"exteriores" => $exteriores,
			"sector" => $sector,
			"generales" => $generales
		));

		echo $blade->render("templates.footer", array(
			"clase" => $this->functions,
			"inmueble" => $inmueble,
			"asesor" => $asesor
		));
	}

}
