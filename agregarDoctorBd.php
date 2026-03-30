<?php
SESSION_START();
include('conexion.php');
    $cn= Conectarse();
    $codigoEstablecimiento = $_SESSION["idEstablecimiento"];
    $resultEspecialidades=mysqli_query($cn,"call selectEspecialidadEstablecimiento('$_SESSION[idEstablecimiento]')");
    /*$sqlEspecialidad="SELECT e.codigoEspecialidad,e.nombreEspecialidad from especialidades as e JOIN establecimientodesaludespecialidades as est ON e.codigoEspecialidad=est.codigoEspecialidad 
    where est.estadoESEspecialidad='a' and est.codigoEstablecimiento='$codigoEstablecimiento' ";*/
    //$resultEspecialidades=mysqli_query($cn,$sqlEspecialidad);
    $cn->close();//ciera la coneccion
?>
<div class="bodyModalAgregarDoctor">
		<form id="agregarNuevoDoctor">
		 <H1 style="margin-bottom: 5px;">Agregar Doctor</H1>
     <label id="labelRNE">Registro Nacional de Especialista (RNE)</label> 
     <div id="nomApellidoModalAddDoc">
		  <label id="labelNombre">Nombre
      <input type="hidden" id="codEstablecimientoDoctor" value="<?php echo $codigoEstablecimiento; ?>">
      <!--<input type="hidden" id="condicionn" value="agregar">-->
		  <input type="text" class="nombreInput" required="true" onKeyPress="return soloLetras(event)" maxlength="50" id="nombreDoctorE">
      </label>
		  <label id="labelApellido">Apellido
		  <input type="text" class="apellidoInput" required="true" maxlength="50" onKeyPress="return soloLetras(event)" id="apellidoDoctorE">
      </label>
      </div>
       <label id="labelEspecialidad">Especialidad
		  <select class="selectEspecialidadDoc" id="especialidadDoctorE">
		  	<?php while ($rsespecialidad=mysqli_fetch_array($resultEspecialidades)) {?>
            <option value="<?php echo $rsespecialidad['codigoEspecialidad'] ?>">
                <?php echo $rsespecialidad['nombreEspecialidad'] ?>
            </option>
            <?php } ?>
		  </select></label>
      <div id="edadColegioaturaPrecioAddDoc">
          <label id="labelEdadAddDoc">RNE&nbsp;
          <input type="text" class="edadInput" required="true" maxlength="5" onKeyPress="return soloNumeros(event)" id="edadDoctorE">
          </label>
          <label id="labelColegiaturaAddDoctor">Nº Colegiatura&nbsp;
          <input type="text" class="colegiaturaInput" required="true" onKeyPress="return soloNumeros(event)" id="numColegiaturaDoctorE" maxlength="5"></label>
          <label id="labelPrecioConsultaAddDoctor">Precio consulta&nbsp;
          <input type="text" step="0.10" placeholder="0.0" class="precioInput" onKeyPress="return soloPrecio(event)" id="precioDoctorE"></label>
      </div>
          <label id="labelDescripcionTipoAtencion">Descripcion tipo de atencion</label>
          <textarea type="text" id="descripcionAtencionDoctorE" class="descripcionAtencionInput" required="true" maxlength="2200"></textarea>

          <label id="labelHorarioDeAtencion">Nº de contacto&nbsp;
          <input type="text" class="telefonoDocInput" id="telefonoDocE" maxlength="13" onKeyPress="return soloNumeros(event)" style="width: 100px;"></label>
          <label id="labelHorarioDeAtencion">Dir.Instagram&nbsp;
          <input type="text" class="instagramDocInput" id="instagramDocE" style="width: 280px;"></label>          
          <label id="labelHorarioDeAtencion">Dir.Facebook&nbsp;
            <input type="text" class="horarioInput" id="horarioDoctorE" style="width: 280px;"></label>
          <!--<textarea type="text" class="horarioInput" maxlength="300" id="horarioDoctorE"></textarea>-->
      <div id="addDocButton">
          <input type="button" value="Guardar"class="inputt" onclick="registraCambioONuevoDoctor(agregarNuevoDoctor,'agregar');">&nbsp;&nbsp;&nbsp;
          <input type="button" value="Cerrar"class="inputt" onclick="cerrarEditarDoctor();">
      </div>
		</form>
	</div>