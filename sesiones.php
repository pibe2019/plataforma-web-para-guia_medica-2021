<?php
//session_start();

if(!isset($_SESSION['apellidoRepresentante'])) {
	header('Location:accesoUsuarioWeb.php');
}else{
	//print($_SESSION['apellidoRepresentante']);
}


?>