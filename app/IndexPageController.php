<?php

namespace app;

use duncan3dc\Laravel\Blade;

class IndexPageController {

	use AuthorizationController;

	public function index() {

		$recientes = $this->recientes(5);
		$destacados = $this->recientes(5, "great=on");

		echo Blade::render("templates.header", array(
			"clase" => $this->functions,
			"titulo" => "Inicio",
			"activeInicio" => "active"
		));

		echo Blade::render("index", array(
			"detect" => new \Mobile_Detect,
			"clase" => $this->functions,
			"recientes" => $recientes,
			"destacados" => $destacados
		));

		echo Blade::render("templates.footer");
	}

	public function arriendos() {

		echo Blade::render("templates.header", array(
			"clase" => $this->functions,
			"titulo" => "Arriendos",
			"activeServicios" => "active",
			"activeArriendos" => "active"
		));

		echo Blade::render("arriendos", array(
			"clase" => $this->functions
		));

		echo Blade::render("templates.footer");
	}

	public function ventas() {

		echo Blade::render("templates.header", array(
			"clase" => $this->functions,
			"titulo" => "Ventas",
			"activeServicios" => "active",
			"activeVentas" => "active"
		));

		echo Blade::render("ventas", array(
			"clase" => $this->functions
		));

		echo Blade::render("templates.footer");
	}

	public function avaluos() {

		echo Blade::render("templates.header", array(
			"clase" => $this->functions,
			"titulo" => "Avalúos",
			"activeServicios" => "active",
			"activeAvaluos" => "active"
		));

		echo Blade::render("avaluos");

		echo Blade::render("templates.footer", array(
			"activeAvaluos" => "active"
		));
	}

	public function nosotros() {

		echo Blade::render("templates.header", array(
			"clase" => $this->functions,
			"titulo" => "Nosotros",
			"activeInmobiliaria" => "active",
			"activeNosotros" => "active"
		));

		echo Blade::render("nosotros", array(
			"clase" => $this->functions
		));

		echo Blade::render("templates.footer", array(
			"nosotros" => 1
		));
	}

	public function diseno() {

		echo Blade::render("templates.header", array(
			"clase" => $this->functions,
			"titulo" => "Diseño",
			"activeInmobiliaria" => "active",
			"activeDiseno" => "active"
		));

		echo Blade::render("diseno", array(
			"clase" => $this->functions
		));

		echo Blade::render("templates.footer", array(
			"diseno" => 1
		));
	}

	public function publica() {

		echo Blade::render("templates.header", array(
			"clase" => $this->functions,
			"titulo" => "Publica tu inmueble",
			"activeInmobiliaria" => "active",
			"activePublica" => "active"
		));

		echo Blade::render("publica", array(
			"clase" => $this->functions
		));

		echo Blade::render("templates.footer", array(
			"publica" => 1
		));
	}

	public function equipo() {

		echo Blade::render("templates.header", array(
			"clase" => $this->functions,
			"titulo" => "Nuestro equipo",
			"activeInmobiliaria" => "active",
			"activeEquipo" => "active"
		));

		echo Blade::render("equipo", array(
			"clase" => $this->functions,
			"brokers" => $this->brokers()
		));

		echo Blade::render("templates.footer", array(
			"equipo" => 1
		));
	}

	public function contacto() {

		echo Blade::render("templates.header", array(
			"clase" => $this->functions,
			"titulo" => "Contacto",
			"activeContacto" => "active"
		));

		echo Blade::render("contacto");

		echo Blade::render("templates.footer");
	}

	public function error401() {
		echo Blade::render("error");
	}

	public function consignar() {

		echo Blade::render("templates.header", array(
			"clase" => $this->functions,
			"titulo" => "Consignar inmueble",
			"activeConsignar" => "active"
		));

		echo Blade::render("consignar", array(
			"tipo" => 1
		));

		echo Blade::render("templates.footer");
	}

	public function consignarTiempo() {

		echo Blade::render("templates.header", array(
			"clase" => $this->functions,
			"titulo" => "Consignar inmueble",
			"activeConsignar" => "active"
		));

		echo Blade::render("consignar", array(
			"tipo" => 2
		));

		echo Blade::render("templates.footer");
	}

	public function error404() {

		header("HTTP/1.0 404 Not Found", true, 404);

		echo Blade::render("templates.header", array(
			"clase" => $this->functions,
			"titulo" => "Error 404"
		));

		echo Blade::render("error404");

		echo Blade::render("templates.footer");
	}

	public function gracias() {

		echo Blade::render("templates.header", array(
			"clase" => $this->functions,
			"titulo" => "Gracias por contactarnos"
		));

		echo Blade::render("gracias");

		echo Blade::render("templates.footer");
	}

	public function clearCache() {
        echo $this->functions->clearCache();
    }

	public function form() {
		return $this->functions->generic_form($_REQUEST);
	}

}
