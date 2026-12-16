<?php

namespace app;

use duncan3dc\Laravel\Blade;

class FiltroInmueblesController {

    use AuthorizationController;

    public function index() {

        echo Blade::render("templates.filtro", array(
            "clase" => $this->functions,
            "ciudades" => $this->ciudades()["data"],
            "zonas" => $this->zonas(),
            "tipos" => $this->tipos()
        ));
    }

}
