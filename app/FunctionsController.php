<?php

namespace app;

use PHPMailer\PHPMailer\PHPMailer;
use GuzzleHttp\Client;

class FunctionsController {

	public function replacespacios($string) {
        $characters = array(
            "Á" => "A", "Ç" => "c", "É" => "e", "Í" => "i", "Ñ" => "n", "Ó" => "o", "Ú" => "u",
            "á" => "a", "ç" => "c", "é" => "e", "í" => "i", "ñ" => "n", "ó" => "o", "ú" => "u",
            "à" => "a", "è" => "e", "ì" => "i", "ò" => "o", "ù" => "u",
        );

        $string = strtr($string, $characters);
        $string = strtolower(trim($string));
        $string = preg_replace("/[^a-z0-9-]/", "-", $string);
        $string = preg_replace("/-+/", "-", $string);

        if (substr($string, strlen($string) - 1, strlen($string)) === "-") {
            $string = substr($string, 0, strlen($string) - 1);
        }

        return str_replace("/", "-", str_replace(" ", "-", strtolower(trim($string, " "))));
    }

	public function cletter($string) {
		return ucwords(mb_strtolower(trim($string, " ")));
	}

	public function tolower($string) {
		return mb_strtolower(str_replace(" ", "-", $string));
	}

	public function rederFilter() {
		$filtro = new FiltroInmueblesController();
		return $filtro->index();
	}

	public function flatten($array, $prefix = "") {
		//Esta función aplana el array
		$result = array();
		foreach($array as $key=>$value) {
			if(is_array($value)) {
				$result = $result + $this->flatten($value, $prefix . $key . ".");
			}
			else {
				$result[$key] = $value;
			}
		}
		return $result;
	}

	public function clearCache() {
        if (isset($_SESSION)) {
            session_destroy();
            unset($_SESSION);

            echo "Caché borrada";
            return \Flight::redirect("/");
        } else {
            echo "Sin caché por borrar";
            return \Flight::redirect("/");
        }
    }

	public function generic_form($request) {

		//Definimos el correo electrónico y lo demás
		$mailsettings = [
			"host" => "smtp-relay.sendinblue.com",
			"port" => "587",
			"fromusername" => "comercial@topliving.com.co",
			"username" => "comercial@topliving.com.co",
			"password" => $_ENV["MAIL_PASSWORD"]
		];

		$name = strip_tags(isset($request["name"]) ? $request["name"] : "No especificado", "");
		$email = strip_tags(isset($request["email"]) ? $request["email"] : "No especificado", "");
		$phone = strip_tags(isset($request["phone"]) ? $request["phone"] : "No especificado", "");
		$messages = strip_tags(isset($request["message"]) ? $request["message"] : "No especificado", "");
		$tipo = strip_tags(isset($request["category"]) ? $request["category"] : "No especificado", "");
		$remoteip = strip_tags(isset($request["remoteip"]) ? $request["remoteip"] : "No especificado", "");
		$remoteurl = strip_tags(isset($request["remoteurl"]) ? $request["remoteurl"] : "No especificado", "");
		$fecha = date("m-d-Y");

		$destinatario = "comercial@topliving.com.co";
		// $destinatario = "desarrolloweb@domus.la";

		if ($tipo == 1) {
			//Formulario de contacto genérico
			$asunto = "Contacto desde Formulario de contacto";
			$subjects = "Mensaje enviado desde contacto de Pagina Web";

			$message = file_get_contents("views/mail-templates/contacto_send.html");
			$message = str_replace("%asunto%", $asunto, $message);
			$message = str_replace("%fecha%", $fecha, $message);
			$message = str_replace("%name%", $name, $message);
			$message = str_replace("%email%", $email, $message);
			$message = str_replace("%phone%", $phone, $message);
			$message = str_replace("%subject%", $subjects, $message);
			$message = str_replace("%originurl%", $remoteurl, $message);
			$message = str_replace("%remoteip%", $remoteip, $message);
			$message = str_replace("%message%", $messages, $message);
		}

		if ($tipo == 2) {
			//Formulario de contacto genérico
			$indicator = strip_tags($request["indicator"], "");
			$country = strip_tags($request["country"], "");

			$asunto = "Mensaje desde Publica tu inmueble";
			$subjects = "Mensaje enviado desde publicar inmueble en Pagina Web";

			$message = file_get_contents("views/mail-templates/publica_send.html");
			$message = str_replace("%asunto%", $asunto, $message);
			$message = str_replace("%fecha%", $fecha, $message);
			$message = str_replace("%name%", $name, $message);
			$message = str_replace("%email%", $email, $message);
			$message = str_replace("%phone%", $phone, $message);
			$message = str_replace("%country%", $country, $message);
			$message = str_replace("%indicator%", $indicator, $message);
			$message = str_replace("%subject%", $subjects, $message);
			$message = str_replace("%originurl%", $remoteurl, $message);
			$message = str_replace("%remoteip%", $remoteip, $message);
		}

		if ($tipo == 3) {
			//Formulario desde detalle del inmueble
			$codpro = strip_tags($request["codpro"], "");

			$asunto = "Solicitud de agendar visita en Inmueble $codpro en Pagina web";
			$subjects = "Agendamiento de visita en Inmueble $codpro en la Página Web";

			$message = file_get_contents("views/mail-templates/detalle_send.html");
			$message = str_replace("%asunto%", $asunto, $message);
			$message = str_replace("%fecha%", $fecha, $message);
			$message = str_replace("%name%", $name, $message);
			$message = str_replace("%email%", $email, $message);
			$message = str_replace("%phone%", $phone, $message);
			$message = str_replace("%codpro%", $codpro, $message);
			$message = str_replace("%subject%", $subjects, $message);
			$message = str_replace("%originurl%", $remoteurl, $message);
			$message = str_replace("%remoteip%", $remoteip, $message);
			$message = str_replace("%message%", $messages, $message);
		}

		// echo $message; die;

		//Enviamos el mensaje desde API
		$mail_sent = $this->sendEmail(
			$mailsettings,
			$destinatario,
			$asunto . " " . $fecha,
			$message,
			$email,
			$name
		);

		echo $mail_sent;

		if ($mail_sent != "201") {
			$data = array(
				"status" => 0,
				"message" => "Problema al enviar el correo",
				"usuario" => $mailsettings["fromusername"]
			);
		} else {
			$data = array(
				"status" => 1,
				"message" => "se envio con exito el correo"
			);
		}

		return \Flight::json($data);

		$mail = new PHPMailer();
		$mail->isSMTP();
		$mail->SMTPDebug = 0;
		$mail->Host = $mailsettings["host"];
		$mail->Port = $mailsettings["port"];
		$mail->SMTPSecure = "tls";
		$mail->SMTPAuth = true;
		$mail->Username = $mailsettings["username"];
		$mail->Password = $mailsettings["password"];
		$mail->setFrom("no-reply@domus.la", "Pagina web Top Living");
		$mail->Subject = $asunto . " - " . $fecha;
		$mail->CharSet = "UTF-8";
		$mail->Encoding = "base64";
		$mail->msgHTML($message);
		$mail->addAddress($destinatario, "Top Living");
		$mail->addReplyTo($email, $name);

		if (!$mail->send()) {

			$data = array(
				"status" => 0,
				"message" => "Problema al enviar el correo",
				"usuario" =>$mailsettings["fromusername"],
				//"contraseña" => $mailsettings["password"]
			);

			return \Flight::json($data);
		} else {
			$data = array(
				"status" => 1,
				"message" => "se envio con exito el correo",
				"type" => $tipo
			);

			return \Flight::json($data);
		}
	}

	//Función para enviar correos electrónicos
	public function sendEmail($mailsettings, $destinatario, $asunto, $message, $email, $name) {
		$client = new Client();
		$res = $client->request("POST", "https://api.sendinblue.com/v3/smtp/email", [
			"headers" => [
				"accept" => "application/json",
				"api-key" => $_ENV["BREVO_API_KEY"],
				"content-type" => "application/json"
			],
			"json" => [
				"sender" => [
					"name" => "Notificaciones formularios",
					"email" => $mailsettings["fromusername"]
				],
				"to" => [
					[
						"name" => "Inmobiliaria Top Living",
						"email" => $destinatario
					]
				],
				"replyTo" => [
					"name" => $name,
					"email" => $email
				],
				"subject" => $asunto,
				"htmlContent" => $message
			]
		]);

		return $res->getStatusCode();
	}

}
