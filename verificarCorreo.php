<?php
include('conexion.php');
$cn= Conectarse();
$email =$_POST["email"];
$dni =$_POST["dni"];

$sqlverificarDni="SELECT * from representante where dniRe='$dni' and estadoRe='a' ";
$resultVerificacionDni=mysqli_query($cn,$sqlverificarDni);
$nfDni=$resultVerificacionDni->num_rows;//cuenta el numero de filas


$sql1="SELECT * from representante where correoRe='$email'";
$result1=$cn->query($sql1);

$nfCorreo=mysqli_num_rows($result1);

if ($nfDni == 0) {
	if ($nfCorreo == 0) {
		$cantidad=3;//no se reite ni dni ni correo
	}else $cantidad=2;//correo se rèpite
	
}else $cantidad=1;//dni se repite



header('content-type:text/javascript;charset=utf-8'); //no es necesario
echo json_encode($cantidad);//no es necesario json_encode
?>