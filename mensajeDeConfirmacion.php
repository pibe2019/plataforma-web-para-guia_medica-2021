<?php 
//ini_set ("SMTP", "localhost");
//ini_set ("sendmail_from", "webmaster@mithramcharity.com");
$documentoti= $_POST['nombre'];
$documentonu= $_POST['apellido'];
$destinatario= $_POST['email'];
$dni= $_POST['dni'];
$clave= $_POST['password'];
$mensaje='<p>Felisitaciones ya formas parte de nuestros usuarios frecuentes---/<br>...visite nuestra pagina e ingresa los codigos de tu voleto de pasaje<br> acumula 15 y ganate un certificado de descuento</p>
          <div><a href="https://ilone.000webhostapp.com/index.php#"  title="click"><img src="https://ilone.000webhostapp.com/imagenes/a.jpg"> <==click </div>';
$correoorigen="ilonecancer6@gmail.com";//$destinatario="ilonecancer6@gmail.com";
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
}//header('location:enviarcorreo.php');
?>