<?php
include('conexion.php');
$cn= Conectarse();
$email = $_POST["email"];
$password = $_POST["password"];
$sql="select idrepresentante, apellidoRe, nombreRe from representante where passwordRe='$password' and correoRe='$email' and estadoRe='a' and tipoRe='u' ";
$result=mysqli_query($cn,$sql);
$cantidad="0";
?>
<?php
if ($rusuario=mysqli_fetch_array($result)) {
	session_start();
	$_SESSION["idRepresentante"]=$rusuario["idrepresentante"];
	$_SESSION["nombreRepresentante"]=$rusuario["apellidoRe"];
	$_SESSION["apellidoRepresentante"]=$rusuario["nombreRe"];
	echo "<script>entroUsuario();</script>";
	//header('Location:accesoUsuarioWeb.php');no s epuede
} else{ 
     echo $cantidad;
	?>

<?php } ?>