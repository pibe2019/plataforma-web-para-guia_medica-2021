<?php
session_start();
include('conexion.php');
$cn= conectarse();
$virgen = $_POST["virgen"];

if ($virgen == 'si') {
	$correo   = $_POST["correo"];
    $password = $_POST["password"];
    $dni      = $_POST["dni"];
$sql="SELECT * from representante where correoRe='$correo' and  passwordRe='$password' and dniRe='$dni' and tipoRe='a' and estadoRe='a' ";
$result=mysqli_query($cn,$sql);////($cn,"call listado") para llamar a un procedimiento almacenado y si es con parametros "call agregar('$_post[dni]','$_post[nombres]')"
//if(isset($_POST["dni"])) tambien se puede mas rapido
$nf=$result->num_rows;
$reAdmin=mysqli_fetch_array($result);
if ($nf==1) {
	$validado=1;
	$_SESSION["nombreAdmin"]=$reAdmin["nombreRe"];
}else {
	$validado=0;
	echo $validado;
}
}
if ($virgen == 'no') {
	$validado =1;
}

?>
<?php if ($validado == 1) {
include('sesionesAdmin.php'); 	
$sqlEstablecimiento="SELECT e.codigoEstablecimiento, e.nombreEstablecimiento, e.codigoRe, e.mostrarEstablecimiento, r.nombreRe, r.apellidoRe, r.estadoRe from establecimientodesalud as e join representante as r on r.codigoRe= e.codigoRe";
$resultEsta=mysqli_query($cn,$sqlEstablecimiento);
?>
<!--<div id="mostraModelDoctor" class="modalDoc"></div>--><!--antes agregarDoc-->
<head>
<script type="text/javascript" src="js/barra.js"></script>
</head>
<div id="bodyAdmin">
<div id="mostraEditarRepresentante"></div><!--modal de representantes-->
<div id="mostraModalEspecialidad"></div><!--modal de especialidades-->	
	<ASIDE id="sidebarA"><!--BARRA LATERAL-->
		<div class="toggle-btnA">
				<span >&#9776;</span>
			</div>
	<nav><!--DEFINE UNA BARRA DE MAVEGACION , UN MENU-->
			<ul>
				<li id="liimagen">
					<img id="foto" src="imagenes/admin.jpg" alt="doctor" class="imagen">
				</li><br>
				<a title="Lista de establecimiento de salud" id="letrasMenu" href="#" onclick="mostraVistaPrincipal();"><li id="liadmin">&nbsp;Establecimientos&nbsp;&nbsp;<img class="icon-establecimientos" src="icon/hospital.png" alt="icono">&nbsp;</li></a><hr style="margin-left: 5px;" color="#071A7C" width="90%"><br>
				<a title="Especialidades de la BD" id="letrasMenu" href="#" onclick="gestionaEspecialidades();"><li id="liadmin">&nbsp;Especialidades&nbsp;&nbsp;&nbsp;&nbsp;<img class="icon-especialidades" src="https://img.icons8.com/emoji/48/000000/medical-symbol-emoji.png" alt="icono">&nbsp;</li></a><hr style="margin-left: 5px;" color="#071A7C" width="90%"><br>
				<a title="Cerrar Sesion" id="letrasMenu" href="#" onclick="cerrarSesionAdmin();" ><li id="liadmin">&nbsp;Cerrar Session&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img class="icon-cerrarSesion" src="icon/cerrarSesion.png" alt="icono">&nbsp;</li></a><hr style="margin-left: 5px;"  color="#071A7C" width="90%"><!--<img src="https://img.icons8.com/dusk/64/000000/close-sign.png"/>-->
			</ul>	
		</nav>
		</ASIDE>
<div id="cuadrar">
<H3 align="center" >Hola Administrador: <?php echo $_SESSION["nombreAdmin"]; ?></H3>
<div id="verEspecialidades">

<select  id="seleccion" onchange="filtroRepresentante();">
	<option>seleccione filtro</option>
	<option value="representante">mostrar Representante sin registro de establecimiento</option>
    <option value="establecimientoRepresentante">mostrar Establecimientos con su Representante</option>
</select>
<div id="busqueda">
<table border="0" cellspacing="5">
    <tr>
    	<th></th>
		<th>Nombre Establecimientos</th>
		<th>Nombre Representante</th>
	</tr>
<?php while($reEstablecimientos=mysqli_fetch_array($resultEsta)){?>
	
	<tr>
		<td>
			<button  title="clic para editar, eliminar o agregar doctores y especialidades al establecimiento.." onclick="menuEstablecimiento( <?php echo $reEstablecimientos['codigoEstablecimiento']?>,'<?php echo $reEstablecimientos['nombreEstablecimiento']?>');">Administrar&nbsp;</button>
		</td>
        <td>
        	<?php if($reEstablecimientos['mostrarEstablecimiento']=='s'){?>
        	<button style="color: #00AAFF;"  title="clic para entrar.." onclick="gestionarEstablecimiento(<?php echo $reEstablecimientos['codigoEstablecimiento']?>);"><?php echo $reEstablecimientos['nombreEstablecimiento']?>&nbsp;</button>
        <?php }else{?>
        	<button style="color: #FE8A71;"  title="clic para entrar.." onclick="gestionarEstablecimiento(<?php echo $reEstablecimientos['codigoEstablecimiento']?>);"><?php echo $reEstablecimientos['nombreEstablecimiento']?>&nbsp;</button>
        <?php }?>
        </td>
        <td>
        	<?php if($reEstablecimientos['estadoRe']=='a'){?>
        	<button style="color: #00AAFF;" title="clic para entrar.." onclick="gestionarRepresentante(<?php echo $reEstablecimientos['codigoRe']?>,'mostraEditarRepresentante','rce');"><?php echo $reEstablecimientos['apellidoRe']?>&nbsp<?php echo $reEstablecimientos['nombreRe']?></button>
        	<?php }else{?>
        		<button style="color:#FE8A71;" title="clic para entrar.." onclick="gestionarRepresentante(<?php echo $reEstablecimientos['codigoRe']?>,'mostraEditarRepresentante','rce');"><?php echo $reEstablecimientos['apellidoRe']?>&nbsp<?php echo $reEstablecimientos['nombreRe']?></button>
        <?php }?>
        </td>
	</tr>
<?php } ?>
</table>
</div>
</div>
</div>
<div id=mostrarDatosEstablecimientos></div>

</div>
<script>
    //BARRA LATERAL
   	/*var btnTogglee = document.querySelector('.toggle-btnA');
    btnTogglee.addEventListener('click',function(){
    document.getElementById("sidebarA").classList.toggle('active');
    document.querySelector('#bodyAdmin').classList.toggle('mostrarBody-expande');
    document.querySelector('#foto').classList.toggle('foto-expande');
}) */
</script>

<?php }
//print_r ($_SESSION);
?>
