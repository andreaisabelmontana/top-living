<?php
namespace app;

use duncan3dc\Laravel\Blade;

class ListaPageController {

    use AuthorizationController;

    public function index() {

        /*
		En este punto se recoge la url y se tranforma para poder ser usada
		a la hora de obtener los filtros respectivos
		*/
        $actual_link    = $_SERVER["REQUEST_URI"];
        $limpia1        = str_replace("/busqueda/", "", $actual_link);
        $arrayvariables = explode("/", $limpia1);
        $arrayurl       = [];
        $tamano         = sizeof($arrayvariables);

        /*
		En este punto se obtienen los diferentes parámetros de búsqueda
		Y dependiendo de si son o no pares, se asignan a un key y un value en
		el array
		*/
        for ($x = 0; $x <= $tamano; $x++) {
            if ($x % 2 == 0) {
                if ($x < $tamano) {
                    $next         = $x + 1;
                    $arrayurl[$x] = [$arrayvariables[$x] => $arrayvariables[$next]];
                }
            }
        }

        $aplanado = $this->functions->flatten($arrayurl, "");

        //Ciudades
        $ciudadtransformer = array_map(function ($operator) {
            $ciudad = $this->functions->replacespacios($operator["name"]);
            return [
                str_replace(" ", "-", $ciudad) => $operator["code"],
            ];
        }, $this->ciudades()["data"] ?? []);
        $ciudadplana = $this->functions->flatten($ciudadtransformer, "");

        //Zonas
        $zonestransformer = array_map(function ($operator) {
            $zonas = $this->functions->replacespacios($operator["name"]);
            return [
                $zonas => $operator["code"],
            ];
        }, $this->zonas()["data"] ?? []);
        $zonesplana = $this->functions->flatten($zonestransformer, "");

        //Tipos de inmueble
        $typestransformer = array_map(function ($operator) {
            $tipos = $this->functions->replacespacios($operator["name"]);
            return [
                str_replace(" ", "-", $tipos) => $operator["code"],
            ];
        }, $this->tipos()["data"] ?? []);
        $typesplana = $this->functions->flatten($typestransformer, "");

        //Gestiones
        $biztransformer = array_map(function ($operator) {
            $gestiones = $this->functions->replacespacios($operator["name"]);
            return [
                str_replace("/", "-", $gestiones) => $operator["code"],
            ];
        }, $this->gestiones()["data"] ?? []);
        $bizplana = $this->functions->flatten($biztransformer, "");

        //Comienzo de armado del filtro
        $filtro          = "";
        $codigo          = "";
        $ciudad          = "";
        $tipo            = "";
        $gestion         = "";
        $zona            = "";
        $preciomin       = "";
        $preciomax       = "";
        $arrmin          = "";
        $arrmax          = "";
        $areamin         = "";
        $areamax         = "";
        $barrio          = "";
        $orden           = "";
        $minhabitaciones = "";
        $habmax          = "";
        $minbanos        = "";
        $maxbanos        = "";
        $minparkea       = "";
        $maxparkea       = "";
        $page            = "";
        $minage          = "";
        $maxage          = "";
        $amenities       = "";
        $destacado       = "";
        $comparativo     = "";
        $sede            = "";
        $agente          = "";

        if (array_key_exists("codigo", $aplanado)) {
            $filtro .= "codpro=" . $aplanado["codigo"] . "&";
            $codigo .= $aplanado["codigo"];
        }

        if (array_key_exists("pagina", $aplanado)) {
            $filtro .= "page=" . $aplanado["pagina"] . "&";
            $page = $aplanado["pagina"];
        }

        if (array_key_exists("agente", $aplanado)) {
            $filtro .= "broker=" . $aplanado["agente"] . "&";
            $agente = $aplanado["agente"];
        }

        if (array_key_exists("barrio", $aplanado)) {
            $filtro .= "neighborhood=" . str_replace("-", "%20", $aplanado["barrio"]) . "&";
            $barrio = $aplanado["barrio"];
        }

        if (array_key_exists("amenities", $aplanado)) {
            $filtro .= "amenities=" . $aplanado["amenities"] . "&";
            $amenities = $aplanado["amenities"];
        }

        if (array_key_exists("destacado", $aplanado)) {
            $filtro .= "great=" . $aplanado["destacado"] . "&";
            $destacado = $aplanado["destacado"];
        }

        if (array_key_exists("sede", $aplanado)) {
            $filtro .= "branch=" . $aplanado["sede"] . "&";
            $sede = $aplanado["sede"];
        }

        if (array_key_exists("preciomin", $aplanado)) {
            if (isset($aplanado["gestion"])) {
                if ($aplanado["gestion"] == "arriendo") {
                    $filtro .= "pcmin=" . $aplanado["preciomin"] . "&";
                } else {
                    $filtro .= "pvmin=" . $aplanado["preciomin"] . "&";
                }
            }

            $preciomin = $aplanado["preciomin"];
        }

        if (array_key_exists("preciomax", $aplanado)) {
			if (isset($aplanado["gestion"])) {
                if ($aplanado["gestion"] == "arriendo") {
                    $filtro .= "pcmax=" . $aplanado["preciomax"] . "&";
                } else {
                    $filtro .= "pvmax=" . $aplanado["preciomax"] . "&";
                }
            }

            $preciomax = $aplanado["preciomax"];
        }

        if (array_key_exists("minhabitaciones", $aplanado)) {
            $filtro .= "minbed=" . $aplanado["minhabitaciones"] . "&";
            $minhabitaciones = $aplanado["minhabitaciones"];
        }

        if (array_key_exists("maxhabitaciones", $aplanado)) {
            $filtro .= "maxbed=" . $aplanado["maxhabitaciones"] . "&";
            $maxhabitaciones = $aplanado["maxhabitaciones"];
        }

        if (array_key_exists("minbanos", $aplanado)) {
            $filtro .= "minbath=" . $aplanado["minbanos"] . "&";
            $minbanos = $aplanado["minbanos"];
        }

        if (array_key_exists("maxbanos", $aplanado)) {
            $filtro .= "maxbath=" . $aplanado["maxbanos"] . "&";
            $maxbanos = $aplanado["maxbanos"];
        }

        if (array_key_exists("arrmin", $aplanado)) {
            $filtro .= "pcmin=" . $aplanado["arrmin"] . "&";
            $preciomin = $aplanado["arrmin"];
        }

        if (array_key_exists("arrmax", $aplanado)) {
            $filtro .= "pcmax=" . $aplanado["arrmax"] . "&";
            $preciomax = $aplanado["arrmax"];
        }

        if (array_key_exists("areamin", $aplanado)) {
            $filtro .= "minarea=" . $aplanado["areamin"] . "&";
            $areamin = $aplanado["areamin"];
        }

        if (array_key_exists("areamax", $aplanado)) {
            $filtro .= "maxarea=" . $aplanado["areamax"] . "&";
            $areamax = $aplanado["areamax"];
        }

        if (array_key_exists("ciudad", $aplanado)) {
            $x = $ciudadplana[$aplanado["ciudad"]];
            $filtro .= "city=" . $x . "&";
            $ciudad = $x;
            foreach ($this->ciudades()["data"] ?? [] as $ciudades) {
                if ($ciudades["code"] == $x) {
                    $ciudad = $ciudades["code"];
                }
            }
        }

        if (array_key_exists("tipo", $aplanado)) {
            $x = $typesplana[$aplanado["tipo"]];
            $filtro .= "type=" . $x . "&";
            $tipo = $x;
            foreach ($this->tipos()["data"] ?? [] as $type) {
                if ($type["code"] == $x) {
                    $tipo = $type["name"];
                }
            }
        }

        if (array_key_exists("gestion", $aplanado)) {
            $x = isset($bizplana[$aplanado["gestion"]]) ? $bizplana[$aplanado["gestion"]] : "";
            $filtro .= "biz=" . $x . "&";
            $gestion = $x;
            foreach ($this->gestiones()["data"] ?? [] as $biz) {
                if ($biz["code"] == $x) {
                    $gestion = $biz["code"];
                }
            }
        }

        if (array_key_exists("zona", $aplanado)) {
            $x = $zonesplana[$aplanado["zona"]];
            $filtro .= "zone=" . $x . "&";
            $zona = $x;
            foreach ($this->zonas() ?? [] as $zone) {
                if ($zone["code"] == $x) {
                    $zona = $zone["code"];
                }
            }
        }

        if (array_key_exists("comparativo", $aplanado)) {
            $comparativo = $aplanado["comparativo"];
        }

        if ($gestion == 1) {
            $active = "activeArriendo";
        } else {
            $active = "activeVenta";
        }

        // echo $filtro; die;

        // $inmuebles = $this->recientes(12, 1, $filtro);

        // print_r($inmuebles); die;

        $detect = new \Mobile_Detect;

        $inmuebles = $this->recientes(50, $filtro);

        echo Blade::render("templates.header", [
            "clase"           => $this->functions,
            "titulo"          => "Lista de inmuebles",
            "activeInmuebles" => "active",
            "activeArriendo"  => $gestion != 2 ? "active" : "",
            "activeVenta"     => $gestion != 1 ? "active" : "",
        ]);

        echo Blade::render("lista", [
            "clase"           => $this->functions,
            "gestion"         => $gestion,
            "ciudads"         => $ciudad,
            "zonass"          => $zona,
            "tiposs"          => $tipo,
            "minhabitaciones" => $minhabitaciones,
            "minbanos"        => $minbanos,
            "areamin"         => $areamin,
            "areamax"         => $areamax,
            "comparativo"     => $comparativo,
            "preciomin"       => $preciomin,
            "preciomax"       => $preciomax,
            "amenities"       => $amenities,
            "codigo"          => $codigo,
            "agente"          => $agente,
            "barrio"          => $barrio,
            "ciudades"        => $this->ciudades(),
            "zonas"           => $this->zonas(),
            "tipos"           => $this->tipos(),
            "inmuebles"       => $inmuebles,
            "recientes"       => $this->recientes(4),
            "sede"            => $sede,
            "active"          => $active,
            "filtro"          => $filtro,
            "detect"          => $detect,
        ]);

        echo Blade::render("templates.footer", [
            "lista" => 1,
        ]);
    }

    public function proyects() {

        /*
		En este punto se recoge la url y se tranforma para poder ser usada
		a la hora de obtener los filtros respectivos
		*/
        $actual_link    = $_SERVER["REQUEST_URI"];
        $limpia1        = str_replace("/projects/", "", $actual_link);
        $arrayvariables = explode("/", $limpia1);
        $arrayurl       = [];
        $tamano         = sizeof($arrayvariables);

        /*
		En este punto se obtienen los diferentes parámetros de búsqueda
		Y dependiendo de si son o no pares, se asignan a un key y un value en
		el array
		*/
        for ($x = 0; $x <= $tamano; $x++) {
            if ($x % 2 == 0) {
                if ($x < $tamano) {
                    $next         = $x + 1;
                    $arrayurl[$x] = [$arrayvariables[$x] => $arrayvariables[$next]];
                }
            }
        }

        $aplanado = $this->functions->flatten($arrayurl, "");

        //Ciudades
        $ciudadtransformer = array_map(function ($operator) {
            $ciudad = $this->functions->replacespacios($operator["name"]);
            return [
                str_replace(" ", "-", $ciudad) => $operator["code"],
            ];
        }, $this->ciudades()["data"] ?? []);
        $ciudadplana = $this->functions->flatten($ciudadtransformer, "");

        //Comienzo de armado del filtro
        $filtro      = "";
        $codigo      = "";
        $ciudad      = "";
        $comparativo = "";
        $name        = "";

        if (array_key_exists("codigo", $aplanado)) {
            $filtro .= "code=" . $aplanado["codigo"] . "&";
            $codigo .= $aplanado["codigo"];
        }

        if (array_key_exists("pagina", $aplanado)) {
            $filtro .= "page=" . $aplanado["pagina"] . "&";
            $page = $aplanado["pagina"];
        }

        if (array_key_exists("nombre", $aplanado)) {
            $filtro .= "name=" . str_replace("-", " ", $aplanado["nombre"]) . "&";
            $name = str_replace("-", " ", urldecode($aplanado["nombre"]));
        }

        if (array_key_exists("ciudad", $aplanado)) {
            $x = $ciudadplana[$aplanado["ciudad"]];
            $filtro .= "city_id=" . $x . "&";
            $ciudad = $x;
            foreach ($this->ciudades()["data"] as $ciudades) {
                if ($ciudades["code"] == $x) {
                    $ciudad = $ciudades["code"];
                }
            }
        }

        if (array_key_exists("comparativo", $aplanado)) {
            $comparativo = $aplanado["comparativo"];
        }

        echo Blade::render("templates.header", [
            "clase"           => $this->functions,
            "titulo"          => "Lista de proyectos",
            "activeProyectos" => "active",
        ]);

        echo Blade::render("proyectos", [
            "clase"       => $this->functions,
            "ciudads"     => $ciudad,
            "comparativo" => $comparativo,
            "codigo"      => $codigo,
            "ciudades"    => $this->ciudades(),
            "proyectos"   => $this->proyectos(12, $filtro),
            "name"        => $name,
            "clase"       => $this->functions,
            "filtro"      => $filtro,
        ]);

        echo Blade::render("templates.footer", [
            "lista" => 1,
        ]);
    }

}
