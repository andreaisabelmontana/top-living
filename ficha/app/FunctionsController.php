<?php

namespace app;

use PHPMailer\PHPMailer\PHPMailer;

class FunctionsController {

	public function replacespacios($string) {
		return str_replace(" ", "-", strtolower(trim($string, " ")));
	}

	public function cletter($string) {
		return ucwords(strtolower(trim($string, " ")));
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

	public function generic_form($request) {

		//Definimos el correo electrónico y lo demás
		$mailsettings = [
			"host" => getenv("MAIL_HOST"),
			"port" => getenv("MAIL_PORT"),
			"fromusername" => getenv("MAIL_FROM_USERNAME"),
			"username" => getenv("MAIL_USERNAME"),
			"password" => getenv("MAIL_PASSWORD")
		];

		$name = strip_tags(isset($request["name"]) ? $request["name"] : "No especificado", "");
		$email = strip_tags(isset($request["email"]) ? $request["email"] : "No especificado", "");
		$phone = strip_tags(isset($request["phone"]) ? $request["phone"] : "No especificado", "");
		$messages = strip_tags(isset($request["message"]) ? $request["message"] : "No especificado", "");
		$tipo = strip_tags(isset($request["category"]) ? $request["category"] : "No especificado", "");
		$fecha = date("m-d-Y");

		$destinatario = "servicioalcliente@internegociosltda.net";

		if ($tipo == 1) {
			//Formulario de contacto genérico
			$asunto = "Contaco desde Pagina web";
			$subjects = "Mensaje enviado desde contaco de Pagina Web";

			$message = file_get_contents("views/mail-templates/detalle_send.html");
			$message = str_replace("%asunto%", $asunto, $message);
			$message = str_replace("%fecha%", $fecha, $message);
			$message = str_replace("%name%", $name, $message);
			$message = str_replace("%email%", $email, $message);
			$message = str_replace("%phone%", $phone, $message);
			$message = str_replace("%subjects%", $subjects, $message);
			$message = str_replace("%message%", $messages, $message);
		}

		else if ($tipo == 2) {
			//Formulario desde detalle del inmueble
			$codpro = strip_tags($request["codpro"], "");
			$asunto = "Contaco desde Inmueble $codpro en Pagina web";
			$subjects = "Mensaje enviado desde el Inmueble $codpro en la Pagina Web";

			$message = file_get_contents("views/mail-templates/detalle_send_codpro.html");
			$message = str_replace("%asunto%", $asunto, $message);
			$message = str_replace("%fecha%", $fecha, $message);
			$message = str_replace("%name%", $name, $message);
			$message = str_replace("%email%", $email, $message);
			$message = str_replace("%phone%", $phone, $message);
			$message = str_replace("%codpro%", $codpro, $message);
			$message = str_replace("%subjects%", $subjects, $message);
			$message = str_replace("%message%", $messages, $message);
		}

		else if ($tipo == 3) {
			//Consignación de inmuebles
			$barrio = strip_tags($request["neighborhood"], "");
			$tipoinmueble = strip_tags($request["type"], "");
			$price = strip_tags($request["price"], "");
			$asunto = "Consignacion de Inmueble desde Pagina web";
			$subjects = "Mensaje enviado desde consignacion de Inmueble";

			$message = file_get_contents("views/mail-templates/consigne_send.html");
			$message = str_replace("%asunto%", $asunto, $message);
			$message = str_replace("%fecha%", $fecha, $message);
			$message = str_replace("%name%", $name, $message);
			$message = str_replace("%email%", $email, $message);
			$message = str_replace("%phone%", $phone, $message);
			$message = str_replace("%type%", $tipoinmueble, $message);
			$message = str_replace("%barrio%", $barrio, $message);
			$message = str_replace("%precio%", $price, $message);
			$message = str_replace("%subjects%", $subjects, $message);
			$message = str_replace("%message%", $messages, $message);
		}

		$mail = new PHPMailer();
		$mail->isSMTP();
		$mail->SMTPDebug = 0;
		$mail->Host = $mailsettings["host"];
		$mail->Port = $mailsettings["port"];
		$mail->SMTPSecure = "tls";
		$mail->SMTPAuth = true;
		$mail->Username = $mailsettings["username"];
		$mail->Password = $mailsettings["password"];
		$mail->setFrom($mailsettings["fromusername"], "Pagina Web Internegocios");
		$mail->addAddress($destinatario, "Pagina Web Garbiras");
		// $mail->addAddress("desarrolloweb@domus.la", "Pagina Web Internegocios");
		$mail->Subject = $asunto;
		$mail->msgHTML($message);
		if (!$mail->send()) {

			$data = array(
				"status" => 0,
				"message" => "Problema al enviar el correo",
				"usuario" =>$mailsettings["fromusername"],
			);

			return \Flight::json($data);
		} else {

			$data = array(
				"status" => 1,
				"message" => "se envio con exito el correo"
			);

			return \Flight::json($data);
		}
	}

}
