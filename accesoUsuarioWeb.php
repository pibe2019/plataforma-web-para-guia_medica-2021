<!DOCTYPE html>
<html lang="es"><!--en(ingles) , es(español)-->
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>accesoUser</title>
	<link rel="stylesheet" type="text/css" href="css/estilologeo.css">
	<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>-->
	<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<body>
	<?php include("cerrarSesion2.php");?>
	<div id="conteneUsuario">
	<div id="contenedorUsuario">
		<header class="header"><h1>Bienvenido</h1></header>
		<form id="logeo">
			<input type="email" id="correo" placeholder="direccion de email" class="input" required="true"><br>
			<input type="password" id="clave" placeholder="ingrese contraseña" class="input" required="true"><br>
			<input type="button" value="Ingresar"class="inputt" onclick="validarIngresoU(logeo);">
		</form>
		<script src="js/logeo.js"></script>
		
	</div>
	</div>

</body>
</html>