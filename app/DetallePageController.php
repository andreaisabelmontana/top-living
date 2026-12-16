<?php

namespace app;

use duncan3dc\Laravel\Blade;

class DetallePageController {

	use AuthorizationController;

	public function index($name, $codigo) {

		$inmueble = $this->detalle($codigo)["data"];

		if ($inmueble["images"]) {
			$meta_image = $inmueble["images"][0]["imageurl"];
		}
		else {
			$meta_image = "/assets/img/logo.png";
		}

		$meta_description = substr($inmueble["description"], 0, 100)."...";
		$meta_title = ucfirst(strtolower($inmueble["type"]))." en ".strtolower($inmueble["biz"])." en ".strtolower($inmueble["neighborhood"]);
		$meta_url= "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
		$meta_url2 = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/ficha/$name/" . base64_encode($inmueble["idpro"]) . "/" . base64_encode($inmueble["key_for_a"]);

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

		if ($inmueble["status"] == 1) {

			echo Blade::render("templates.header", array(
				"clase" => $this->functions,
				"titulo" => $meta_title,
				"detalle" => 2,
				"width" => $width,
				"height" => $height,
				"meta_image" => $meta_image,
				"meta_description" => $meta_description,
				"meta_url" => $meta_url,
				"meta_title" => $meta_title,
				"activeInmuebles" => "active",
				"activeArriendo" => $inmueble["biz"] != "VENTA" ? "active" : "",
				"activeVenta" => $inmueble["biz"] != "ARRIENDO" ? "active" : ""
			));

			echo Blade::render("detalle", array(
				"codigo" => $codigo,
				"clase" => $this->functions,
				"imagenes" => $imagenes,
				"inmueble" => $inmueble,
				"recientes" => $this->recientes(4),
				"similares" => $this->similares($inmueble, 4),
				"meta_url" => $meta_url,
				"meta_url2" => $meta_url2,
				"titulo" => $meta_title
			));

			echo Blade::render("templates.footer", array(
				"phone" => $inmueble["broker"][0]["telephone"],
				"mobile" => $inmueble["broker"][0]["movil_phone"]
			));
		} else {
			$index = new IndexPageController();
			return $index->error404();
		}
	}

	public function proyecto($codigo) {
		$index = new IndexPageController();
		$request = $_GET;

		$proyecto = $this->detalle_proyecto($codigo)["data"] ?? null;

		if ($proyecto == null) {
			return $index->error404();
		}

		if ($proyecto["pictures"]) {
			$meta_image = $proyecto["pictures"][0]["url"];
		}
		else {
			$meta_image = "/assets/img/logo.jpg";
		}

		$meta_description = substr($proyecto["description"], 0, 100)."...";
		$meta_title = ucfirst(strtolower($proyecto["name"]));
		$meta_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

		if ($proyecto["pictures"]) {
			$data = getimagesize($proyecto["pictures"][0]["url"]);
			$width = $data[0];
			$height = $data[1];
		}
		else {
			$width = "500";
			$height = "500";
		}

		$imagenes = [];

		foreach ($proyecto["pictures"] as $images) {
			array_push($imagenes, $images["url"]);
		}

		echo Blade::render("templates.header", array(
			"clase" => $this->functions,
			"titulo" => $meta_title,
			"detalle" => 2,
			"width" => $width,
			"height" => $height,
			"meta_image" => $meta_image,
			"meta_description" => $meta_description,
			"meta_url" => $meta_url,
			"meta_title" => $meta_title,
			"activeProyectos" => "active"
		));

		echo Blade::render("proyecto", array(
			"codigo" => $codigo,
			"detalle" => 2,
			"width" => $width,
			"height" => $height,
			"meta_image" => $meta_image,
			"meta_description" => $meta_description,
			"meta_title" => $meta_title,
			"meta_url" => $meta_url,
			"titulo" => "Detalle de Proyecto " . $codigo,
			"clase" => $this->functions,
			"imagenes" => $imagenes,
			"proyecto" => $proyecto,
			"request" => $request
		));

		echo Blade::render("templates.footer");
	}

}
