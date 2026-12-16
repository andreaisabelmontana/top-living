<?php

namespace app;

use App\FunctionsController;
use duncan3dc\Laravel\Blade;
use GuzzleHttp\Client;

trait AuthorizationControllerFicha {

	public function __construct() {
		Blade::addPath(__DIR__ . "/ficha/views", "");

		$dotenv = \Dotenv\Dotenv::create($_SERVER["DOCUMENT_ROOT"]);
		$dotenv->load();

		$this->token = $_ENV["TOKEN"];
		$this->functions = new FunctionsController();
		$this->grupo = $_ENV["GRUPO"];
		$this->inmobiliaria = $_ENV["INMOBILIARIA"];
		$this->endpoint = "https://api.domus.la/";

		$this->client = new Client();
	}

	//Función que muestra los tipos de Inmueble
	public function tipos() {

		$res = $this->client->request("GET", $this->endpoint . "search/types", [
			"headers" => [
				"Authorization" => $this->token,
				"inmobiliaria" => $this->inmobiliaria
			]
		]);

		$tipos = json_decode($res->getBody(), true);
		return $tipos;
	}

	//Función que muestra las ciudades de Inmueble
	public function ciudades() {

		$res = $this->client->request("GET", $this->endpoint . "search/cities", [
			"headers" => [
				"Authorization" => $this->token,
				"inmobiliaria" => $this->inmobiliaria
			]
		]);

		$ciudades = json_decode($res->getBody(), true);
		return $ciudades;
	}

	//Función que muestra las zonas de Inmueble
	public function zonas() {

		$res = $this->client->request("GET", $this->endpoint . "search/zones", [
			"headers" => [
				"Authorization" => $this->token,
				"inmobiliaria" => $this->inmobiliaria
			]
		]);

		$zonas = json_decode($res->getBody(), true);
		return $zonas;
	}

	//Función que muestra las gestiones de Inmueble
	public function gestiones() {

		$res = $this->client->request("GET", $this->endpoint . "search/biz", [
			"headers" => [
				"Authorization" => $this->token,
				"inmobiliaria" => $this->inmobiliaria
			]
		]);

		$biz = json_decode($res->getBody(), true);
		return $biz;
	}

	//Función que muestra los inmuebles recientes
	public function recientes($cantidad = 1, $filtro = "", $json = 0) {

		$res = $this->client->request("GET", $this->endpoint . "pro-grid?status=1&$filtro", [
			"headers" => [
				"Authorization" => $this->token,
				"perpage" => $cantidad,
				"inmobiliaria" => $this->inmobiliaria
			]
		]);

		if ($json == 0) {
			return json_decode($res->getBody(), true);
		} else {
			return $res->getBody();
		}
	}

	//Detalle del inmueble
	public function detalle($codigo, $json = 0) {

		$res = $this->client->request("GET", $this->endpoint . "b2b/detail-id-public/$codigo", []);

		if ($json == 0) {
			return json_decode($res->getBody(), true);
		} else {
			return $res->getBody();
		}
	}

	//Agente de la ficha
	public function broker($codigo, $json = 0) {

		$res = $this->client->request("GET", $this->endpoint . "b2b/user/information/$codigo", []);

		if ($json == 0) {
			return json_decode($res->getBody(), true);
		} else {
			return $res->getBody();
		}
	}

	//Función que muestra los inmuebles comparados
	public function comparativo($codigos) {

		$res = $this->client->request('GET', $this->endpoint . "pro-compare?codpro=$codigos", [
			'headers' => [
				'Authorization' => $this->token,
				"grupo" => $this->grupo,
				"inmobiliaria" => $this->inmobiliaria
			]
		]);

		return $res->getBody();
	}

	//Detalle del inmueble
	public function similares($codigo, $cantidad, $json = 0) {

		$res = $this->client->request("GET", $this->endpoint . "pro-detail/$codigo", [
			"headers" => [
				"Authorization" => $this->token,
				"inmobiliaria" => $this->inmobiliaria
			]
		]);

		$inmueble = json_decode($res->getBody(), true);

		$biz = $inmueble["data"][0]["biz"] =='ARRIENDO' ? '1' : '2';

		if ($biz == "1") {
			$pricemin_name = "pcmin";
			$pricemax_name = "pcmax";
			$pricemin = ($inmueble["data"][0]["rent"] - 500000);
			$pricemax = ($inmueble["data"][0]["rent"] + 500000);
		} else {
			$pricemin_name = "pvmin";
			$pricemax_name = "pvmax";
			$pricemin = ($inmueble["data"][0]["saleprice"] - 10000000);
			$pricemax = ($inmueble["data"][0]["saleprice"] + 10000000);
		}

		$type = "";
		switch ($inmueble["data"][0]["type"]) {
			case 'CASA':
			$type = '2';
			break;
			case 'LOCAL':
			$type = '4';
			break;
			case 'BODEGA':
			$type = '5';
			break;
			case 'OFICINA':
			$type = '6';
			break;
			case 'APARTAESTUDIO':
			$type = '3';
			break;
			case 'LOTE':
			$type = '7';
			break;
			case 'CONSULTORIO':
			$type = '9';
			break;
			case 'CASALOTE':
			$type = '15';
			break;
			case 'CASA CONDOMINIO':
			$type = '14';
			break;
			case 'CASA CAMPESTRE':
			$type = '12';
			break;
			case 'EDIFICIO':
			$type = '8';
			break;
			default:
			$type='1';
			break;
		}

		$res = $this->client->request('GET', $this->endpoint . "pro-grid?biz=".$biz."&type=".$type . "&" . $pricemin_name . "=" . $pricemin . "&" . $pricemax_name . "=" . $pricemax, [
			'headers' => [
				'Authorization' => $this->token,
				'perpage' => $cantidad,
				"inmobiliaria" => $this->inmobiliaria
			]
		]);

		if ($json == 0) {
			return json_decode($res->getBody(), true);
		} else {
			return $res->getBody();
		}
	}

	public function blog() {
		$res = $this->client->request('GET', "http://blog.agactivosinmobiliarios.domusweb.co/feed/feedname");

		return json_decode($res->getBody(), true);
	}

}
