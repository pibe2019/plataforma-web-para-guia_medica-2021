<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
</head>

<?php
//SESSION_START();
include('conexion.php');
$cn= conectarse();
    //$codigoUsuarioRepresentante = $_POST["codigo"];
    //$sql="select * from establecimientodesalud where codigoEstablecimiento='$codEstablecimiento' and estadoEstablecimiento='a' ";
    //$result=mysqli_query($cn,$sql);
$result=mysqli_query($cn,"call selectEstablecimiento('$_POST[codEstablecimiento]')");
//$nf=$respuesta->num_rows;//numero de filas devuetas
//$cn->next_result();//para q no aya problemas en la ejecucion de 2 o mas procedimientos almacenados
//$fa=$cn->affected_rows;//filas afectadas
//if ($nf==1)	echo 1;
  // else echo 0;
$cn->close();//ciera la coneccion
?>

<body>
<div id="adminModalMenuEstablecimiento">

	<?php 

	?>
	<script type="text/javascript">
		/*var codigo2 =  <?php echo $codigoUsuarioRepresentante ?>;no es necesario x q el dato esta en la pagina de inicio "administrarEstablecimientoSalud"*/
	 	function soloNumeros(e){
	    var key = window.Event ? e.which : e.keyCode
	    return (key >= 48 && key <= 57) || (key==43)}
	             function soloLetras(e){
        var key = window.Event ? e.which : e.keyCode
        return ((key < 48 || key > 57) && (key < 91 || key > 95) && (key < 123 || key > 126) && (key < 33 || key > 45))}
	   /* function soloLetras(e){
	    var key = window.Event ? e.which : e.keyCode
	    return ((key >= 65 && key <= 90) || (key >= 97 && key <= 122) || (key == 32 || key == 164) )}*/
	    function unaLetraEstado(e){
	    var key = window.Event ? e.which : e.keyCode
	    return (key == 97 || key == 100)}
	    function unaLetraMostrarEst(e){
	    var key = window.Event ? e.which : e.keyCode
	    return (key == 115 || key == 110)}
	 </script>

	  <TABLE BORDER=1 CELLSPACING=1 CELLPADDING=1 WIDTH="60%"> 
<?php
	while ($datos=mysqli_fetch_array($result)) {
?>
<meta charset="utf-8">
     <form method="post" id="actualizar" enctype="multipart/form-data">
     	<TR><TH colspan="3">Datos Generales del Establecimeinto de salud</TH></TR>
     <TR>
     	<TH>Codigo Establecimiento</TH>
		<td colspan="2"><input disabled type="" id="codEstablecimient" value="<?php echo $datos['codigoEstablecimiento']?>"></td>
	</TR>
	<TR>
     	<TH>Codigo del Representante</TH>
		<td colspan="2"><input disabled type="" id="codRepresentent" value="<?php echo $datos['codigoRe']?>"></td>
	</TR>
	<TR>
		<TH WIDTH="29%">&nbsp;Nombre Establecimiento&nbsp;</TH>
		<TD class="datos"><input disabled type="text" id="nombre" required="true" onKeyPress="return soloLetras(event)" value="<?php echo $datos["nombreEstablecimiento"] ?>" maxlength="60" class="nombreInput" style="width:80%"></TD>
		<td WIDTH="7%" align="center"><input type="button" value="Editar" onclick="habilitarInputsEditarEstablecimiento('nombreInput');"></td>
	</TR>
	<TR>
		<TH>&nbsp;Tipo de establecimiento&nbsp;</TH>
		<TD class="datos1">
			<?php
				if ($datos["tipoEstablecimiento"] == 'publico') {
			?>
		    <select id='tipo' name='tipo' disabled class="tipoInput"><!--form="registrar" (se coloca dentro del select, si es que estuviera fuera del form)-->
                    <option value="publico">Publico</option>
                    <option value="privado">Privado</option>
            </select>
            <?php } else {?>
            <select id='tipo' name='tipo' disabled><!--form="registrar" (se coloca dentro del select, si es que estuviera fuera del form)-->
            	    <option value="privado">Privado</option>
                    <option value="publico">Publico</option>  
            </select>
        <?php } ?>
		</TD>
		<td><input type="button" value="Editar" onclick="habilitarInputsEditarEstablecimiento('tipoInput');"></td>
	</TR>
	<TR>
		<TH>&nbsp;Direccion&nbsp;</TH>
		<TD class="datos1"><input disabled type="text" id="direccion" required="true" value="<?php echo $datos["direccionEstablecimiento"] ?>" maxlength="100" class="direccionInput"></TD>
		<td><input type="button" value="Editar" onclick="habilitarInputsEditarEstablecimiento('direccionInput');"></td>
    </TR>
    <TR>
    	<TH>&nbsp;Longitud&nbsp;</TH>
		<TD class="datos"><input disabled type="text" id="longitud" class="longitudInput" required="true" value="<?php echo $datos["longitudEstablecimiento"] ?>" maxlength="20"></TD>
		<td><input type="button" value="Editar" onclick="habilitarInputsEditarEstablecimiento('longitudInput');"></td>
	</TR>
	<TR>
		<TH>&nbsp;Latitud&nbsp;</TH>
		<TD class="datos1"><input disabled type="text" id="latitud" class="latitudInput" required="true" value="<?php echo $datos["latitudEstablecimiento"] ?>" maxlength="20"></TD>
		<td><input type="button" value="Editar" onclick="habilitarInputsEditarEstablecimiento('latitudInput');"></td>
    </TR>
    <TR>
    	<TH>&nbsp;Direccion de pagina web&nbsp;</TH>
		<TD class="datos1"><input disabled type="url" id="direccionWeb" class="direccionWebInput" value="<?php echo $datos["paginawebEstablecimiento"] ?>" maxlength="100"></TD>
		<td><input type="button" value="Editar" onclick="habilitarInputsEditarEstablecimiento('direccionWebInput');"></td>
		
    </TR>
    <TR>
    	<TH>&nbsp;Direccion de facebook&nbsp;</TH>
		<TD class="datos"><input disabled type="text" id="fb" class="facebookInput" maxlength="100" value="<?php echo $datos["facebookEstablecimiento"] ?>"></TD>
		<td><input type="button" value="Editar" onclick="habilitarInputsEditarEstablecimiento('facebookInput');"></td>			
	</TR>
	<TR>
	    <TH>&nbsp;Numero de atencion al cliente&nbsp;</TH>	
		<TD class="datos1"><input disabled type="text" id="numeroAtencion" class="numeroAtencioInput" maxlength="13" minlength="6" onKeyPress="return soloNumeros(event)" value="<?php echo $datos["numeroDeAtencionEstablecimiento"] ?>"></TD>
		<td><input type="button" value="Editar" onclick="habilitarInputsEditarEstablecimiento('numeroAtencioInput');"></td>
	</TR>
	<TR>	
		<TH>&nbsp;Whatssap&nbsp;</TH>
		<TD class="datos1"><input disabled type="text" id="whatssap" class="whatssapInput" maxlength="13" minlength="9" onKeyPress="return soloNumeros(event)" value="<?php echo $datos["whatssapEstablecimiento"] ?>"></TD>
		<td><input type="button" value="Editar" onclick="habilitarInputsEditarEstablecimiento('whatssapInput');"></td>
	</TR>
	<TR>
	    <TH>&nbsp;Correo institucional&nbsp;</TH>	
		<TD class="datos"><input disabled type="email" id="correoInstitucional" class="correoInput" maxlength="45" value="<?php echo $datos["correoInstitucionalEstablecimiento"] ?>"></TD>
		<td><input type="button" value="Editar" onclick="habilitarInputsEditarEstablecimiento('correoInput');"></td>
	</TR>
	<TR>	
		<TH>&nbsp;Numero de emergencia&nbsp;</TH>
		<TD class="datos1"><input disabled type="text" id="numeroEmergencia" class="numeroEmergenciaInput" onKeyPress="return soloNumeros(event)" maxlength="13" value="<?php echo $datos["numeroDeEmergenciaEstablecimiento"] ?>"></TD>
		<td><input type="button" value="Editar" onclick="habilitarInputsEditarEstablecimiento('numeroEmergenciaInput');"></td>
	</TR>
	<TR>	
		<TH>&nbsp;Licencia de funcionamiento&nbsp;</TH>
		<TD class="datos"><input disabled type="text" id="licenciaFuncionamiento" class="licenciaFuncionamientoInput"maxlength="20" value="<?php echo $datos["licenciaDeFuncionamientoEstablecimiento"] ?>"></TD>
		<td><input type="button" value="Editar" onclick="habilitarInputsEditarEstablecimiento('licenciaFuncionamientoInput');"></td>
	</TR>
	<TR>	
		<TH>&nbsp;Descripcion de servicios<br> del establecimiento&nbsp;</TH>
		<TD  class="datos1"><textarea disabled type="text" id="descripcionServicios" class="descripcionServiciosInput" required maxlength="2700"><?php echo $datos["descripcionServicioEstablecimiento"] ?></textarea></TD>
		<td><input type="button" value="Editar" onclick="habilitarInputsEditarEstablecimiento('descripcionServiciosInput');"></td>
	</TR>
	<TR>
		<TH>&nbsp;Imagen referencial&nbsp;</TH>
		<TD class="datos">
			<input type="file" id="imagene" name="imagen" accept=".jpg,.jpeg,.png" onchange="displayPreview(this.files);">
			<input disabled type="button" class="imagenInput" id="botonHijo" value="Cambiar Imagen" onclick="document.getElementById('imagene').click()">
			<div id="imagenPrevia2" class="modal-containerImagen">
				<img id="img1" />
			</div>
			<div id="imagenDeBd" class="modal-containerImagen">
				<img id="fotoid" class="fotoclass" src="data:<?php echo $datos["tipoImagenEstablecimiento"]?>;base64,<?php echo base64_encode($datos["imagenEstablecimiento"])?>">
			</div>
		</TD>
		<td><input type="button" value="Editar" onclick="habilitarInputsEditarEstablecimiento('imagenInput');"></td>
	</TR>
	<TR>	
		<TH>&nbsp;Estado del Establecimiento<br>'a','d'&nbsp;</TH>
		<TD  class="datos1"><input disabled type="text" id="estado" class="estadoInput" required maxlength="1" onKeyPress="return unaLetraEstado(event)" value="<?php echo $datos['estadoEstablecimiento']?>"></input></TD>
		<td><input type="button" value="Editar" onclick="habilitarInputsEditarEstablecimiento('estadoInput');"></td>
	</TR>
	<TR>	
		<TH>&nbsp;Mostrar Establecimiento<br>'s'si, 'n'no&nbsp;</TH>
		<TD  class="datos1"><input disabled type="text" id="mostrarEstable" class="mostrarEstablecimientoInput" required maxlength="1" onKeyPress="return unaLetraMostrarEst(event)" value="<?php echo $datos['mostrarEstablecimiento']?>"></input></TD>
		<td><input type="button" value="Editar" onclick="habilitarInputsEditarEstablecimiento('mostrarEstablecimientoInput');"></td>
	</TR>
	<TR>
		<td  HEIGHT="30" colspan="3" align="center"><input disabled class="botonActualizar" type="button" value="Actualizar" onclick="modalAdminActualizarEstablecimiento();">&nbsp;<input type="button" onclick="cerrarModalEstablecimiento();" value="Cerrar">&nbsp;&nbsp;&nbsp;&nbsp;<input class="habilitarEliminar" disabled type="button" onclick="modalAdminEliminarEstablecimiento();" value="Eliminar">&nbsp;<input type="button" value="habilitar Eliminar" onclick="habilitarInputsEditarEstablecimiento('habilitarEliminar');">
		</td>
	</TR>
</form>
<?php } ?>
</table>
</div>

<script type="text/javascript" src="js/provarImg2.js"></script>
</body>
</html>