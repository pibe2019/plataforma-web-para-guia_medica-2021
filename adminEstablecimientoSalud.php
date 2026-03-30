<?php SESSION_START();?>
<a href="https://icons8.com/icon/rBh1fuOC6Bjx/hospital"></a>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" type="text/css" href="css/gestionDatosEstablecimeintoSalud.css">
	<link rel="stylesheet" type="text/css" href="css/iconos.css">
	<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>-->
	<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
	<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons"
      rel="stylesheet">
	 <script type="text/javascript">
	 	function soloNumeros(e){
	    var key = window.Event ? e.which : e.keyCode
	    return (key >= 48 && key <= 57)}
	    function soloNumerosEmergAtencio(e){
	    var key = window.Event ? e.which : e.keyCode
	    return (key >= 48 && key <= 57) || key==43}
	    /*function soloLetras(e){
	    var key = window.Event ? e.which : e.keyCode
	    return ((key >= 65 && key <= 90) || (key >= 97 && key <= 122) || key == 32)}*/
	    function soloLetras(e){
	    var key = window.Event ? e.which : e.keyCode
	    return ((key < 48 || key > 57) && (key < 91 || key > 95) && (key < 123 || key > 126) && (key < 33 || key > 47))}
	    //cuando ingresas por primera vez a llenar los datos del establecimiento(virgen)
	    	function longitudLatitud(e){
			var key = window.Event ? e.which : e.keyCode
			return ((key >=48 && key<=57) || key==46 || key==45)}
	 </script>
	 <?php include("sesiones.php");?>
	<title>establecimiento de salud</title>
</head>
  <body>
  	<div class="loader" id="loader"><img src="https://acegif.com/wp-content/uploads/loading-1.gif" alt=""></div>
	<?php 
	include('conexion.php');
    $cn= Conectarse();
    $codigoUsuarioRepresentante = $_SESSION["idRepresentante"];
    $sql="select codigoEstablecimiento from establecimientodesalud where codigoRe='$codigoUsuarioRepresentante' and estadoEstablecimiento='a' ";
    $result=mysqli_query($cn,$sql);
    $resuestablecimiento=mysqli_fetch_array($result);
	?>
	<script type="text/javascript">var codigo =  <?php echo $codigoUsuarioRepresentante ?></script>
	<div id="contenedoraes">
		<header class="headerBienvenida">
			<H3>Bienvenido <?php echo $_SESSION["apellidoRepresentante"]; ?> <!--<?php echo $_SESSION["nombreRepresentante"]; ?>--></H3>
		</header>
		<!--<div class="toggle2-btn">
				<span>&#9776;</span>
			</div>-->
		<div id="sidebar" class="">	
		<aside>
			<div class="toggle-btn">
				<span>&#9776;</span>
			</div>
			
		<nav>
			<ul id="ul-menu">
				<li id="liimagen">
					<img id="foto" src="icon/medicina2.gif" alt="doctor">
				</li><br>
				<a id="a">Menú</a><hr id="lineabaja" color= "#4A8ACC">
				<a title="Gestona los datos del establecimiento de salud" id="letrasMenu" href="#" onclick="mostraVistaPrincipalUsuario(codigo);"><li id="liadmin">&nbsp;Esteblecimiento&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img alt="icono" class="esta" src="https://img.icons8.com/nolan/64/hospital-3.png"/></li></a><hr color="#4A8ACC" width="90%">
				<a title="Gestiona tus datos de usuario" id="letrasMenu" href="#" onclick="mostrarDatosUsuario(codigo,'mostrarMenu');"><li id="liadmin">&nbsp;Actualiza tus datos&nbsp;&nbsp;<img class="user" src="icon/usuarios.svg" alt="icono">&nbsp;</li></a><hr color="#4A8ACC" width="90%">
				<a title="Cerra la sesion" id="letrasMenu" href="#" onclick="cerrarSesion();" ><li id="liadmin">&nbsp;Cerrar Session&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img class="icon-cerrarSesion" src="icon/cerrarSesion.png" alt="icono"></li></a><hr color="#4A8ACC" width="90%">
			</ul>
		</nav>	
		</aside>
		</div>
		<section>
			<div id="mostrarMenu">
				<?php
                   if ($resuestablecimiento) { 
	                 $_SESSION["idEstablecimiento"]=$resuestablecimiento['codigoEstablecimiento']; ?>
                     <script>
	                    	//entro('menuOpciones.php','mostrarMenu',codigo);
	                   //window.onload=function entroUsuario(){
	                   //window.location.href="adminEstablecimientoSalud.php";}   
	                    </script>	                    	
	                <table cellpadding="0" cellspacing="5" class="tablePrincipal table2" border="0">
		              <caption> </caption>
		              <!--<thead>
			            <td align="center" colspan="5" class="detalle">&nbsp;MENU DE OPCIONES PARA GESTIONAR TU INFORMACION&nbsp;</td>
		              </thead>-->
		              <tbody id="tbody">
			            <td align="center" id="td1">
				        <button class="enlace" id="afecta1" onclick="cagarOpcionUrl('mostrarDatosEstablecimiento.php','detallemenu',codigo);">&nbsp; Establecimiento de salud&nbsp;</button>
			            </td>
			            <td align="center" id="td2">
				        <button href="#"class="enlace" id="afecta2" onclick="cagarOpcionUrl('mostrarDatosEspecialidades.php','detallemenu',codigo);">&nbsp;Especialidades&nbsp;</button>
			            </td>
			            <td align="center" id="td3">
				        <button class="enlace" id="afecta3" onclick="cagarOpcionUrl('mostrarDatosDoctor.php','detallemenu',codigo);">&nbsp;Médicos&nbsp;</button>
			            </td>
		              </tbody>
	                </table>
		              	
	                <!--<div id="clear"></div>-->
	                <div id="detallemenu" align="center">
	                	
	                </div>
                     <?php } else{ 
	                    ?>
	                    <div class="contenedorRegistroDatosPrimeraVez">
	                    <form method="post" id="registrar" enctype="multipart/form-data">
			<input type="text" id="nombre" placeholder="nombre de establecimiento" title="nombre establecimiento" class="input" required="true" onKeyPress="return soloLetras(event)" maxlength="60">
			<!--<input type="text" id="tipo" placeholder="tipo (publico o privado)" class="input" required="true"><br>-->
			<select id='tipo' name='tipo'><!--form="registrar" (se coloca dentro del select, si es que estuviera fuera del form)-->
                    <option value="">seleccione tipo de establecimiento</option>
                    <option value="publico">Publico</option>
                    <option value="privado">Privado</option>
            </select>
			<input type="text" id="direccion" placeholder="direccion" title="dirección" class="input" required="true" maxlength="100">
			<input type="text" id="longitud" placeholder="longitud" title="longitud" class="input"  maxlength="20" onKeyPress="return longitudLatitud(event)">
			<input type="text" id="latitud" placeholder="latitud" title="latitud" class="input" maxlength="20" onKeyPress="return longitudLatitud(event)">
			<input type="url" id="direccionWeb" placeholder="pagina web" title="dirección web" class="input" maxlength="100">
			<input type="text" id="fb" placeholder="facebook" title="dirección facebook" class="input" maxlength="100">
			<input type="text" id="numeroAtencion" placeholder="numero de atencion" title="número de atención" class="input" maxlength="13" minlength="6" onKeyPress="return soloNumerosEmergAtencio(event)">
			<input type="text" id="whatssap" placeholder="whatssap" title="whatssap" class="input" maxlength="13" minlength="9" onKeyPress="return soloNumeros(event)">
			<input type="email" id="correoInstitucional" placeholder="correo institucional" class="input" maxlength="49">
			<input type="text" id="numeroEmergencia" placeholder="numero de emergencia" title="número de emergencia" class="input" onKeyPress="return soloNumerosEmergAtencio(event)" maxlength="13" minlength="6">
			<input type="text" id="licenciaFuncionamiento" placeholder="licencia de funcionamiento" title="licencia de funcionamiento" class="input"maxlength="20">
			<textarea type="text" id="descripcionServicios" placeholder="descripcion de servicios" title="descripcion de servicios que brinda el establecimiento" class="input" required="true" maxlength="2700"></textarea> 
			<input onchange="displayPreview(this.files);" type="file" id="imagene" name="imagen" class="input" accept=".jpg,.jpeg,.png">
			<input type="button" class="input" id="botonHijo" value="seleccionar imagen referencial del establecimiento" onclick="document.getElementById('imagene').click()" >
			<div id="imagenPrevia" class="modal-containerImagen">
				<img id="img1" alt="imagen" />
			</div>
			<input type="button" value="Guardar y seguir"class="inputt" id="inputt" onclick="validarIngreso(registrar,codigo);">
		    </form>
		    </div>
                 <?php } ?>  
                 <footer>Rodriguez Cortez Proyecto de Tesis &copy: 2021</footer>            
			</div>			
		</section>
    </div>
    <div id="mostrar"></div>
    <!--<script type="text/javascript" src="js/administrarEstablecimientosDeSalud.js"></script>-->
    <script type="text/javascript" src="js/administrarEstablecimientoDeSaludUser.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
    <script type="text/javascript" src="js/provarImg.js"></script>
    <script type="text/javascript">
    		/*cargar vista previa de imagen
    		(function(){
    			function filePrevia(input){
    				if(input.files && input.files[0]){
    					var reader = new FileReader();
    					reader.onload=function(e){//nos permite acceder a la ruta de la imagen
    						$('#imagenPrevia').html("<img src='"+e.target.result+"'/>");   						
    					}
    					reader.readAsDataURL(input.files[0]);
    				}
    			}
    			$('#imagen').change(function(){
    				filePrevia(this);
    			});

    		})();*/
    		/*
    		var imu=document.getElementById('imagene');
    		
	//alert("datoImagen : "+imu);
	imu.addEventListener('change',(e) => {
		alert("datoImagen : "+imu);
		console.log(e); 
	});*/
    </script>
  </body>
</html>