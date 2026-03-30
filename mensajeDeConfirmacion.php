<?php 
//ini_set ("SMTP", "localhost");
//ini_set ("sendmail_from", "webmaster@mithramcharity.com");
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
//require 'PHPMailerAutoload.php';
$documentoti= $_POST["nombre"];
$documentonu= $_POST["apellido"];
$destinatario= $_POST["email"];
$dni= $_POST["dni"];
$clave= $_POST["password"];
//$FromServ="ilonecancer6@gmail.com";

$body= "Buen día " . $documentoti . " " . $documentonu . "<br> a sido registrado como usuario para el registro de su establecimiento de salud, <br>
 estos son los datos para que pueda ingresar a la plataforma para el registro dele stablecimiento de salud: <br>
 direccion email: " . $destinatario . "<br>" . "contraseña: " . $clave . "<br> para que su cuenta sea activada envie un mesaje al whatssap del administrador de la plataforma " . "<br>" . "whatssap: " . "973 408 604" . "<br>" . "registre su establecimniento de salud en la plataforma web : => <br>" . "<h1>click en la imagen<h1> <div><a href='https://guiamedica.xyz/accesoUsuarioWeb.php'  title='click'><img src='https://guiamedica.xyz/imagenes/imagenclick.png'>  <== click </div>' " ;


//Instantiation and passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = 0;                      //Enable verbose debug output .. SMTP::DEBUG_SERVER
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'ilonecancer6@gmail.com';                     //SMTP username -- para el acceso del correo de donde saldran los mensajes   elmerrodriguez@guiamedica.xyz
    $mail->Password   = 'ilone_25';                               //SMTP password -- contraseña para el acceso al correp de username   pibe2021a
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         //Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
    $mail->Port       = 587;                                    //TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above 

    //Recipients
    $mail->setFrom('ilonecancer6@gmail.com', 'Elmer');           //  remitente
    $mail->addAddress($destinatario, $documentoti);     //Add a recipient
    $mail->addAddress('ilonecancer6@gmail.com');               //Name is optional
    $mail->addReplyTo('ilonecancer6@gmail.com', 'administrador');//responder a quien lo a enviado
    /*$mail->addCC('cc@example.com');
    $mail->addBCC('bcc@example.com');*/

    //Attachments
   /*$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name*/

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'solisitud de registro a guia medica';
    $mail->Body    = $body;
    $mail->CharSet = 'UTF-8';
    /*$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';*/
    $mail->SMTPOptions = array(
'ssl' => array(
'verify_peer' => false,
'verify_peer_name' => false,
'allow_self_signed' => true
)
);

    $mail->send();
    echo 'se a enviado un correo de verificacion, revisar su bandeja de correo';
} catch (Exception $e) {
    echo "FALLO --- no se a podido enviar un mensaje de verificaion. Mailer Error: {$mail->ErrorInfo}";
}




/*



$asunto='validacion email';
$menssage='verificacion y confirmacion de correo';
$headers = "MIME-Version: 1.0\r\n";
$headers .='From: ilonecancer6@gmail.com ' . "\r\n" . 
'Reply-To: ilonecancer6@gmail.com' . "\r\n" . 
'X-Mailer: PHP/' . phpversion();
//echo $destinatario . $asunto . $menssage . $headers;
if(mail($destinatario, $asunto, $menssage, $headers)) echo "correo enviado";
else echo "fallo el envio , correo no enviado";

/*
$mensaje='<p>Felisitaciones ya formas parte de nuestros usuarios frecuentes---/<br>...visite nuestra pagina  e ingresa con el correo y contraseña registrados previa validacion del pedido por parte del administrador</p>
          <div><a href="https://guiadesalud.000webhostapp.com/accesoUsuarioWeb.php"  title="click"><img src=""> <==click </div>';
$correoorigen="guiasalud@hotmail.com";//$destinatario="ilonecancer6@gmail.com";
$asunto="Vienvenido aformar parte de los usuarios frecuentes de la empresa de Transporte Huanchaco";
$carta  ="DE: Tramsporte HUANCHACO S.A \n";
$carta .="correo: $correoorigen<br> \n";
$carta .="asunto: confirmacion de cuenta de usuario <br>\n";
$carta .="su dni es: $dni <br>\n";
$carta .="su clave es: $clave <br>\n";
$carta .="<br>mensaje: $mensaje \n";
$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html;charset=iso-8859-1\r\n";
//$headers .= "From: ilonecancer6@gmail.com\r\n";
if( mail($destinatario, $asunto, $carta, $headers)){
	echo "se a enviado un correo de verificacion, revisar su bandeja";
}else{
	echo " FALLO --- no se a podido enviar un mensaje de verificaion a su correo";
}//header('location:enviarcorreo.php');*/
?>