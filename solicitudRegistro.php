<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="widht=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
		<link rel="stylesheet" type="text/css" href="css/estiloSolicitud.css">
		<!--<script type="text/javascript" src="js/funciones.js"></script>-->
	<link rel="stylesheet"  href="https://fonts.googleapis.com/css?family=Raleway|Ubuntu">
	<title>solicitud de nuevo usuario</title>
</head>
<body>
	<script type="text/javascript">
	 	function soloNumeros(e){
	    var key = window.Event ? e.which : e.keyCode
	    return (key >= 48 && key <= 57)}
	    function soloLetras(e){
	    var key = window.Event ? e.which : e.keyCode
	    return ((key >= 65 && key <= 90) || (key >= 97 && key <= 122) || key == 32 )}
	 </script>
 <div class="contenedor-formulario">
 	<ul class="contenedor-tabs">
 		<h>Registrate como nuevo usuaro para que puedas registrar tu establecimiento de salud</h>
 		<h3>LLENAR DATOS</h3>
 	</ul>
	<!-- registrarse -->
	<div id="registrarse">
		<!--<form action="" method="post" id="r">-->
			<form id="r">
			<!--<div class="rr">-->		
			    <input type="text" required class="input" id="nombres" onKeyPress="return soloLetras(event)" maxlength="30" >
				<label class="label">nombre</label>
				
			    <input type="text" required class="input" id="apellidos" onKeyPress="return soloLetras(event)" maxlength="30">
				<label class="label">apellido</label>
				
			    <input type="text" required class="input"  id="dni" onKeyPress="return soloNumeros(event)" maxlength="8">
				<label class="label">dni<span class="req">*</span></label>
				
			    <input type="email" required="" class="input" id="email" maxlength="50">
				<label class="label">email <span class="req">*</span></label>
				
                <input type="password" required class="input" id="password" maxlength="50">
				<label class="label">contraseña <span class="req">*</span></label>
				
	            <input type="password" required class="input" id="passwordrep" maxlength="50">
				<label class="label repit">repetir contraseña <span class="req"></span></label>
        <!--<div id="boton">-->
			<input type="button" onclick="registrarUsuarioRepresentante(r);" class="button button-black" value=" Registrar "><br>
		<!--</div>-->
			<!--</div>-->
		</form>
		<script src="js/solicitudRegistro.js"></script>
	</div>
	<div id="enviado"></div>
 </div>
 
</body>
</html>