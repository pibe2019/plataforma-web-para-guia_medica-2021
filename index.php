<!DOCTYPE html>
<html lang="es"><!--es:español, en: ingles-->
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1.0">
	<meta name="keywords" content="geolocalizacion, hospitales, establecimientos de salud, trujillo, postas medicas, clinicas">
	<meta name="description" content=""><!-- -->
	<title>Registra tu Establecimientos de salud</title>
	<link rel="stylesheet" type="text/css" href="css\estilos.css">
	<link rel="stylesheet" type="text/css" href="css\estiloGestionAdmin.css">	
	<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>-->
	 <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
	 <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
	<!--<script src="solicitudRegistro.js"></script>-->
</head>
<body class="body">
	<div id="noMueve">
	<h2 class="geo"> Geolocaliza tu establecimiento de Salud</h2>
	<header>
		<nav class="menu">
			<ul>
				<a href="#" onclick="index();" style="text-decoration: none; color: black;"><li id="li">Inicio</li></a>
				<a href="#" onclick="cargaurl('Productos.php','detalle1');" style="text-decoration: none; color: black;"><li id="li">Productos</li></a>
				<a href="#" onclick="cargaurl('solicitudRegistro.php','detalle1');" style="text-decoration: none; color: black;"><li id="li">Solicitar Registro</li></a>
				<li id="li">Acceder
					<ul class="papa">
						<!--<a href="#" onclick="cargaurl('accesoUsuarioWeb.php','detalle1');" style="text-decoration: none; color: black;"><li>Usuario</li></a>-->
						<a href="accesoUsuarioWeb.php" target="_blank" style="text-decoration: none; color: black;"><li>Representante</li></a>
						<a href="#" onclick="cargaurlAdmin('accesoAdminWeb.php','detalle1');" style="text-decoration: none; color: black;"><li>Administrador</li></a>
					</ul>

				</li>
			
			</ul>
		</nav>
	</header>
	</div>
		<div id="detalle1">
		<div align="center" whid><img src="imagenes/medicos.jpg" style="max-width:100%;width:auto;height:auto; object-fit: cover;" alt="doctores de diferentes profesioens" ></div>
		<p align="center" style="text-align: justify; margin-left: 10%; margin-right: 10%;">Ayudanos a difundir los servicios que brinda los establecimientos de salud publicos o privados para que la poblacion trujillana tenga a su alcanse una alternativa para satisfacer sus necesidades de informacion.<br>Forma parte de nuestra sociedad sin fines de lucro e inscribe tu establecimiento de salud para que todo los trujillanos tengan el acceso a la informacion de sus servicios y asi poder evitar <em>Aglomeraciones</em> .</p>
		</div>
<div id="detalle2"></div>
</body>
<script type="text/javascript" src="js/funciones.js"></script>
</html>
