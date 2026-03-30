<?php 
SESSION_START();
	include('conexion.php');
    $cn= Conectarse();
    //include("sesiones.php");
   // $codigoUsuarioRepresentante = $_SESSION["idRepresentante"];
    $codigoEstablecimiento = $_SESSION["idEstablecimiento"];
    //$codigoUsuarioRepresentante = $_POST["codigo"];
    $sql="select * from establecimientodesalud where codigoEstablecimiento='$codigoEstablecimiento' and estadoEstablecimiento='a' ";
    $result=mysqli_query($cn,$sql);
	?>
	<script type="text/javascript">
		function longitudLatitud(e){
			var key = window.Event ? e.which : e.keyCode
			return ((key >=48 && key<=57) || key==46 || key==45)
		}
		/*var codigo2 =  <?php echo $codigoUsuarioRepresentante ?>;no es necesario x q el dato esta en la pagina de inicio "administrarEstablecimientoSalud"*/
	 	function soloNumeros(e){
	    var key = window.Event ? e.which : e.keyCode
	    return ((key >= 48 && key <= 57) || key==43)}

	    function soloNumerosEmergAtencio(e){
	    var key = window.Event ? e.which : e.keyCode
	    return ((key >= 48 && key <= 57) || key==43)}

	    function soloLetras(e){
	    var key = window.Event ? e.which : e.keyCode
	    return ((key < 48 || key > 57) && (key < 91 || key > 95) && (key < 123 || key > 126) && (key < 33 || key > 45))}
	 </script>
	 <div id="help">
	    <details class="details">
            <summary>Leyenda</summary>
            <div>habilita la edición <img class="edit" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></div>
		</details>
	</div>
	<div id="contenerodrTableDatosDoctor"><!--se utilizara tambien para especialidades y stablecimeinto salud-->
	  <TABLE CELLSPACING=2 CELLPADDING=1 WIDTH="" class="tableEstablecimientoSalud"> 
<?php
	while ($datos=mysqli_fetch_array($result)) {
?>
     <form id="actualizar" enctype="multipart/form-data">
		<input type="hidden" id="codEstablecimient" value="<?php echo $datos["codigoEstablecimiento"] ?>">
	<TR>
		<TH id="subtitulo">&nbsp;Nombre Establecimiento&nbsp;</TH>
		<TD id="inputEstablecimiento"><input disabled="false" type="text" id="nombre" required="true" onKeyPress="return soloLetras(event)" value="<?php echo $datos["nombreEstablecimiento"] ?>" maxlength="60" class="nombreInput"></TD>
		<td>
			<button title="editar" type="" onclick="habilitarNombre(actualizar);"><img alt="boton" class="edit" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></button>
			<!--<input type="button" value="Editar" onclick="habilitarNombre(actualizar);">-->	
		</td>
	</TR>
	<TR>
		<TH id="subtitulo">&nbsp;Tipo de establecimiento&nbsp;</TH>
		<TD>
			<?php
				if ($datos["tipoEstablecimiento"] == 'publico') {
			?>
		    <select id='tipo' name='tipo' disabled="false" class="tipoInput"><!--form="registrar" (se coloca dentro del select, si es que estuviera fuera del form)-->
                    <option value="publico">Publico</option>
                    <option value="privado">Privado</option>
            </select>
            <?php } else {?>
            <select id='tipo' name='tipo'><!--form="registrar" (se coloca dentro del select, si es que estuviera fuera del form)-->
            	    <option value="privado">Privado</option>
                    <option value="publico">Publico</option>  
            </select>
        <?php } ?>
		</TD>
		<td id="icono">
			<button title="editar" type="" onclick="habilitarTipo(actualizar);"><img class="edit" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></button>
			<!--<input type="button" value="Editar" onclick="habilitarTipo(actualizar);">-->
		</td>
	</TR>
	<TR>
		<TH id="subtitulo">&nbsp;Direccion&nbsp;</TH>
		<TD><input disabled="false" type="text" id="direccion" required="true" value="<?php echo $datos["direccionEstablecimiento"] ?>" maxlength="100" class="direccionInput"></TD>
		<td id="icono">
			<button title="editar" type="" onclick="habilitarDireccion(actualizar);"><img alt="boton" class="edit" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></button>
			<!--<input type="button" value="Editar" onclick="habilitarDireccion(actualizar);">-->
		</td>
    </TR>
    <TR>
    	<TH id="subtitulo">&nbsp;Longitud&nbsp;</TH>
		<TD><input disabled="false" type="text" id="longitud" class="longitudInput" required="true" onKeyPress="return longitudLatitud(event)" value="<?php echo $datos["longitudEstablecimiento"] ?>" maxlength="20"></TD>
		<td id="icono">
			<button title="editar" type="" onclick="habilitarLongitud(actualizar);"><img alt="boton" class="edit" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></button>
			<!--<input type="button" value="Editar" onclick="habilitarLongitud(actualizar);">-->
		</td>
	</TR>
	<TR>
		<TH id="subtitulo">&nbsp;Latitud&nbsp;</TH>
		<TD><input disabled="false" type="text" id="latitud" class="latitudInput" required="true" onKeyPress="return longitudLatitud(event)" value="<?php echo $datos["latitudEstablecimiento"] ?>" maxlength="20"></TD>
		<td id="icono">
			<button title="editar" type="" onclick="habilitarLatitud(actualizar);"><img alt="boton" class="edit" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></button>
			<!--<input type="button" value="Editar" onclick="habilitarLatitud(actualizar);">-->
		</td>
    </TR>
    <TR>
    	<TH id="subtitulo">&nbsp;Direccion de pagina web&nbsp;</TH>
		<TD><input disabled="false" type="url" id="direccionWeb" class="direccionWebInput" value="<?php echo $datos["paginawebEstablecimiento"] ?>" maxlength="100"></TD>
		<td id="icono">
			<button title="editar" type="" onclick="habilitarDireccionWeb(actualizar);"><img class="edit" alt="boton" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></button>
			<!--<input type="button" value="Editar" onclick="habilitarDireccionWeb(actualizar);">-->
		</td>		
    </TR>
    <TR>
    	<TH id="subtitulo">&nbsp;Direccion de facebook&nbsp;</TH>
		<TD class=""><input disabled="false" type="text" id="fb" class="facebookInput" maxlength="100" value="<?php echo $datos["facebookEstablecimiento"] ?>"></TD>
		<td>
			<button title="editar" type="" onclick="habilitarFacebook(actualizar);"><img alt="boton" class="edit" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></button>
			<!--<input type="button" value="Editar" onclick="habilitarFacebook(actualizar);">-->
		</td>			
	</TR>
	<TR>
	    <TH id="subtitulo">&nbsp;Numero de atencion al cliente&nbsp;</TH>	
		<TD><input disabled="false" type="text" id="numeroAtencion" class="numeroAtencioInput" maxlength="13" minlength="6" onKeyPress="return soloNumerosEmergAtencio(event)" value="<?php echo $datos["numeroDeAtencionEstablecimiento"] ?>"></TD>
		<td>
			<button title="editar" type="" onclick="habilitarNumeroAtencion(actualizar);"><img class="edit" alt="boton" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></button>
			<!--<input type="button" value="Editar" onclick="habilitarNumeroAtencion(actualizar);">-->
		</td>
	</TR>
	<TR>	
		<TH id="subtitulo">&nbsp;Whatssap&nbsp;</TH>
		<TD><input disabled="false" type="text" id="whatssap" class="whatssapInput" maxlength="13" minlength="9" onKeyPress="return soloNumeros(event)" value="<?php echo $datos["whatssapEstablecimiento"] ?>"></TD>
		<td>
			<button title="editar" type="" onclick="habilitarWhatssap(actualizar);"><img class="edit" alt="boton" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></button>
			<!--<input type="button" value="Editar" onclick="habilitarWhatssap(actualizar);">-->
		</td>
	</TR>
	<TR>
	    <TH id="subtitulo">&nbsp;Correo institucional&nbsp;</TH>	
		<TD><input disabled="false" type="email" id="correoInstitucional" class="correoInput" maxlength="49" value="<?php echo $datos["correoInstitucionalEstablecimiento"] ?>"></TD>
		<td>
			<button title="editar" type="" onclick="habilitarCorreo(actualizar);"><img alt="boton" class="edit" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></button>
			<!--<input type="button" value="Editar" onclick="habilitarCorreo(actualizar);">-->
		</td>
	</TR>
	<TR>	
		<TH id="subtitulo">&nbsp;Numero de emergencia&nbsp;</TH>
		<TD><input disabled="false" type="text" id="numeroEmergencia" class="numeroEmergenciaInput" onKeyPress="return soloNumerosEmergAtencio(event)" maxlength="13" minlength="6" value="<?php echo $datos["numeroDeEmergenciaEstablecimiento"] ?>"></TD>
		<td>
			<button title="editar" type="" onclick="habilitarNumeroEmergencia(actualizar);"><img class="edit" alt="boton" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></button>
			<!--<input type="button" value="Editar" onclick="habilitarNumeroEmergencia(actualizar);">-->
		</td>
	</TR>
	<TR>	
		<TH id="subtitulo">&nbsp;Licencia de funcionamiento&nbsp;</TH>
		<TD><input disabled="false" type="text" id="licenciaFuncionamiento" class="licenciaFuncionamientoInput"maxlength="20" value="<?php echo $datos["licenciaDeFuncionamientoEstablecimiento"] ?>"></TD>
		<td>
			<button title="editar" type="" onclick="habilitarLicenciaFuncionamiento(actualizar);"><img alt="boton" class="edit" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></button>
			<!--<input type="button" value="Editar" onclick="habilitarLicenciaFuncionamiento(actualizar);">-->
		</td>
	</TR>
	<TR>	
		<TH id="subtitulo">&nbsp;Descripcion de servicios del establecimiento&nbsp;</TH>
		<TD><textarea disabled="false" type="text" id="descripcionServicios" class="descripcionServiciosInput" required maxlength="2700"><?php echo $datos["descripcionServicioEstablecimiento"] ?></textarea></TD>
		<td>
			<button title="editar" type="" onclick="habilitarDescripcionDeServicios(actualizar);"><img alt="icono" class="edit" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></button>
			<!--<input type="button" value="Editar" onclick="habilitarDescripcionDeServicios(actualizar);">-->
		</td>
	</TR>
	<TR>
		<TH id="subtitulo">&nbsp;Imagen referencial&nbsp;</TH>
		<TD>
			<input type="file" id="imagene" name="imagen" class="input" accept=".jpg,.jpeg,.png" onchange="displayPreview(this.files);">
			<input disabled="false" type="button" class="imagenInput" id="botonHijo" value="Cambiar Imagen" onclick="document.getElementById('imagene').click()">
			<div id="imagenPrevia2" class="modal-containerImagen">
				<img id="img1" alt="icono" />
			</div>
			<div id="imagenDeBd" class="modal-containerImagen">
				<img alt="boton" id="fotoid" class="foto" src="data:<?php echo $datos["tipoImagenEstablecimiento"]?>;base64,<?php echo base64_encode($datos["imagenEstablecimiento"])?>">
			</div>
		</TD>
		<td>
			<button title="editar" type="" onclick="habilitarSeleccionImagen(actualizar);"><img class="edit" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></button>
		</td>
	</TR>
	<TR>
		<td id="botonEstablecimiento"  colspan="3" align="center"><input disabled="false" class="botonActualizar" type="button" value="ACTUALIZAR" onclick="actualizarEstablecimiento(actualizar,codigo,<?php ($datos["imagenEstablecimiento"]) ?>);"></td>
	</TR>
</form>
<?php } ?>
</table>
</div>
<script type="text/javascript" src="js/provarImg.js"></script>