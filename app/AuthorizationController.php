<?php
namespace app;

use App\FunctionsController;
use duncan3dc\Laravel\Blade;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use GuzzleHttp\Psr7\Request;

trait AuthorizationController {

    public function __construct() {
        if (! isset($_SESSION)) {
            session_start();
        }

        Blade::addPath(__DIR__ . "/views", "");

        $dotenv = \Dotenv\Dotenv::create($_SERVER["DOCUMENT_ROOT"]);
        $dotenv->load();

        $this->token        = $_ENV["TOKEN"];
        $this->functions    = new FunctionsController();
        $this->grupo        = $_ENV["GRUPO"];
        $this->inmobiliaria = $_ENV["INMOBILIARIA"];
        $this->endpoint     = "https://api.domus.la/3.0/";

        $this->client = new Client();
    }

    /**
     * makeRequest
     * Función que hace todas las peticiones al API
     */
    public function makeRequest($method, $url, $headers = [], $body = null) {
        $headers["Content-type"] = "Application/json";
        $headers["Accept"]       = "Application/json";

        $content = [
            "headers" => $headers,
        ];

        if ($body != null) {
            $content["json"] = $body;
        }

        try {
            $res = $this->client->request($method, $url, $content);

            return json_decode($res->getBody(), true);
        } catch (ServerException $e) {
            $response             = $e->getResponse();
            $responseBodyAsString = $response->getBody()->getContents();

            return null;
        } catch (ClientException $e) {
            $response             = $e->getResponse();
            $responseBodyAsString = $response->getBody()->getContents();

            return null;
        } catch (RequestException $e) {
            $response             = $e->getResponse();
            $responseBodyAsString = $response->getBody()->getContents();

            return null;
        }
    }

    //Función que muestra los tipos de Inmueble
    public function tipos() {
        if (! isset($_SESSION["webpage_types"]) || $_SESSION["webpage_types"] == null) {
            $tipos = $this->makeRequest("GET", "{$this->endpoint}search/types", [
                "Authorization" => $this->token,
                "Inmobiliaria"  => $this->inmobiliaria,
                "Grupo"         => $this->grupo,
            ]);

            $_SESSION["webpage_types"] = $tipos;
        }

        return $_SESSION["webpage_types"];
    }

    // Lista de ciudades con inmuebles
    public function ciudades() {
        if (! isset($_SESSION["webpage_cities"]) || $_SESSION["webpage_cities"] == null) {
            $ciudades = $this->makeRequest("GET", "{$this->endpoint}search/cities", [
                "Authorization" => $this->token,
                "Inmobiliaria"  => $this->inmobiliaria,
                "Grupo"         => $this->grupo,
            ]);

            $_SESSION["webpage_cities"] = $ciudades;
        }

        return $_SESSION["webpage_cities"];
    }

    //Función que muestra las zonas de Inmueble
    public function zonas() {
        if (! isset($_SESSION["webpage_zones"]) || $_SESSION["webpage_zones"] == null) {
            $zones = $this->makeRequest("GET", "{$this->endpoint}search/zones", [
                "Authorization" => $this->token,
                "Inmobiliaria"  => $this->inmobiliaria,
                "Grupo"         => $this->grupo,
            ]);

            $_SESSION["webpage_zones"] = $zones;
        }

        return $_SESSION["webpage_zones"];
    }

    //Función que muestra las gestiones de Inmueble
    public function gestiones() {
        if (! isset($_SESSION["webpage_biz"]) || $_SESSION["webpage_biz"] == null) {
            $biz = $this->makeRequest("GET", "{$this->endpoint}search/biz", [
                "Authorization" => $this->token,
                "Inmobiliaria"  => $this->inmobiliaria,
                "Grupo"         => $this->grupo,
            ]);

            $_SESSION["webpage_biz"] = $biz;
        }

        return $_SESSION["webpage_biz"];
    }

    //Función que muestra los inmuebles recientes
    public function recientes($cantidad = 1, $filtro = "", $json = 0) {
        if (! isset($_SESSION["lista_inmuebles_{$cantidad}_{$filtro}"]) || $_SESSION["lista_inmuebles_{$cantidad}_{$filtro}"] == null) {
            $properties = $this->makeRequest("GET", "{$this->endpoint}properties?{$filtro}", [
                "Authorization" => $this->token,
                "Perpage"       => $cantidad,
                "Inmobiliaria"  => $this->inmobiliaria,
                "Grupo"         => $this->grupo,
            ]);

            $_SESSION["lista_inmuebles_{$cantidad}_{$filtro}"] = $properties;
        }

        if ($json == 1) {
            return json_encode($_SESSION["lista_inmuebles_{$cantidad}_{$filtro}"]);
        }

        return $_SESSION["lista_inmuebles_{$cantidad}_{$filtro}"];
    }

    //Detalle del inmueble
    public function detalle($codigo, $json = 0) {
        if (! isset($_SESSION["detalle_inmueble_{$codigo}"]) || $_SESSION["detalle_inmueble_{$codigo}"] == null) {
            $property = $this->makeRequest("GET", "{$this->endpoint}properties/{$codigo}", [
                "Authorization" => $this->token,
                "Inmobiliaria"  => $this->inmobiliaria,
                "Grupo"         => $this->grupo,
            ]);

            $_SESSION["detalle_inmueble_{$codigo}"] = $property;
        }

        return $_SESSION["detalle_inmueble_{$codigo}"];
    }

    // Función que muestra los proyectos recientes
    public function proyectos($cantidad = 1, $filtro = "", $json = 0) {
        if (! isset($_SESSION["lista_proyectos_{$cantidad}_{$filtro}"]) || $_SESSION["lista_proyectos_{$cantidad}_{$filtro}"] == null) {
            $proyectos = $this->makeRequest("GET", "{$this->endpoint}projects-v2?status=1&$filtro", [
                "Authorization" => $this->token,
                "Perpage"       => $cantidad,
                "Inmobiliaria"  => $this->inmobiliaria,
                "Grupo"         => $this->grupo,
            ]);

            $_SESSION["lista_proyectos_{$cantidad}_{$filtro}"] = $proyectos;
        }

        return $_SESSION["lista_proyectos_{$cantidad}_{$filtro}"];
    }

    //Detalle del proyecto
    public function detalle_proyecto($codigo, $json = 0) {
        if (! isset($_SESSION["detalle_proyecto_{$codigo}"]) || $_SESSION["detalle_proyecto_{$codigo}"] == null) {
            $proyecto = $this->makeRequest("GET", "{$this->endpoint}projects-v2/{$codigo}", [
                "Authorization" => $this->token,
                "Inmobiliaria"  => $this->inmobiliaria,
                "Grupo"         => $this->grupo,
            ]);

            $_SESSION["detalle_proyecto_{$codigo}"] = $proyecto;
        }

        return $_SESSION["detalle_proyecto_{$codigo}"];
    }

    //Lista de asesores
    public function brokers($json = 0) {
        if (! isset($_SESSION["webpage_brokers"]) || $_SESSION["webpage_brokers"] == null) {
            $biz = $this->makeRequest("GET", "{$this->endpoint}administrative/brokers", [
                "Authorization" => $this->token,
                "Inmobiliaria"  => $this->inmobiliaria,
            ]);

            $_SESSION["webpage_brokers"] = $biz;
        }

        return $_SESSION["webpage_brokers"];
    }

    //Agente de la ficha
    public function agente($codigo, $json = 0) {
        $brokers = $this->brokers();
        $agente  = null;

        if ($brokers != null) {
            foreach ($brokers["data"] as $broker) {
                if ($broker["code"] == $codigo) {
                    $agente = $broker;
                }
            }
        }

        return $agente;
    }

    //Detalle del inmueble
    public function similares($inmueble, $cantidad, $json = 0) {
        $biz = $inmueble["biz_code"];

        if ($biz == "1") {
            $pricemin_name = "pcmin";
            $pricemax_name = "pcmax";
            $pricemin      = ($inmueble["rent"] - 500000);
            $pricemax      = ($inmueble["rent"] + 500000);
        } else {
            $pricemin_name = "pvmin";
            $pricemax_name = "pvmax";
            $pricemin      = ($inmueble["saleprice"] - 10000000);
            $pricemax      = ($inmueble["saleprice"] + 10000000);
        }

        $type = $inmueble["type_code"];

        return $this->recientes($cantidad, "biz={$biz}&type={$type}&{$pricemin_name}={$pricemin}&{$pricemax_name}={$pricemax}");
    }
}
