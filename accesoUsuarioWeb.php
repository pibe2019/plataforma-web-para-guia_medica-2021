<?php include("cerrarSesion2.php");?>
<!DOCTYPE html>
<html lang="es"><!--en(ingles) , es(español)-->
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>accesoUser</title>
	<link rel="stylesheet" type="text/css" href="css/estilologeo.css">
	<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>-->
	<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
	<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>
<body>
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

	    <script type="text/javascript">
	    	localStorage.removeItem('urlUsuario');//contenedor usuario
localStorage.removeItem('contenedorDatosDeUsuario');
localStorage.removeItem('codigoUsuariooo');//contenedor usuario


localStorage.removeItem('contenedorDatosDeUsuario');//vista principal- menu principal
localStorage.removeItem('codigo nuevaEspecialidad');//cuando edita el doctor y selecciona nueva especialidad
//localStorage.removeItem('codigo clave3');
localStorage.removeItem('codigo clave2');//para q se mantenga visible el formulario virgen doctor
localStorage.removeItem('codigo clave');//para q se mantenga visible el formulario virgen especialidad
localStorage.removeItem('codigouser');//cuando esta en el formulario establecimiento de salud
localStorage.removeItem('url');//cuando esta en el formulario establecimiento de salud
localStorage.removeItem('contenedor');//cuando esta en el formulario establecimiento de salud

       </script>

</body>
</html>

