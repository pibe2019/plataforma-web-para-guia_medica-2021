<?php
SESSION_START();
include('conexion.php');
    $cn= Conectarse();
    $accion  = $_POST["accion"]; //3 posibilidades: ag,ed,el- agregar,editar, eliminr
    $codDoctor  = $_POST["codDoctor"]; 
       if (isset($_SESSION["codEstablecimientoAdmin"])) {
      $especialiddDeEstablecimient=mysqli_query($cn,"call selectEspecialidadEstablecimiento('$_SESSION[codEstablecimientoAdmin]')");
      $cn->next_result();
      }
      if ($accion=='ed') {
      $resultDoc=mysqli_query($cn,"call selectDocPorCodigo('$_POST[codDoctor]')");
      $cn->next_result();
    }
    if ($accion=='el') {
      $resultDoc=mysqli_query($cn,"call deletDoc('$_POST[codDoctor]')");
      $fa=$cn->affected_rows;//filas afectadas
      if ($fa==1) {echo 1;}
          else {echo 0;}
    }
    $cn->close();//ciera la coneccion
?>
<?php if ($accion=='ag') { ?>
<div class="bodyModalGestionarDoctor">
		<form id="agregarNuevoDoctor">
		 <H1>Agregar Doctor</H1><br>
     <input type="hidden" disabled id="codEstablecimiento" value="<?php print_r($_SESSION['codEstablecimientoAdmin'])?>">
		  <label>Nombre</label>
      <input type="hidden" id="condicion" value="agregar">
		  <input type="text" required maxlength="50" id="nombreAdminDocGestion" onKeyPress="return soloLetras(event)"><br>
		  <label>Apellido</label>
		  <input type="text" required maxlength="50" id="apellido" onKeyPress="return soloLetras(event)"><br>
		  <label>Especialidad</label>
		  <select class="selectEspecialidadDoc" id="especialidad">
		  	<?php while ($rsespecialidad=mysqli_fetch_array($especialiddDeEstablecimient)) {?>
            <option value="<?php echo $rsespecialidad['codigoEspecialidad'] ?>">
                <?php echo $rsespecialidad['nombreEspecialidad'] ?>
            </option>
            <?php } ?>
		  </select><br>
          <label>RNE</label>
          <input type="text" class="edadInput" required="true" maxlength="5" onKeyPress="return soloNumeros(event)" id="edad"><br>
          <label>Nº Colegiatura</label>
          <input type="text" class="colegiaturaInput" required="true" maxlength="5" onKeyPress="return soloNumeros(event)" id="numColegiatura"><br>
          <label>Descripcion tipo de atencion</label>
          <textarea type="text" id="descripcionAtencion" class="descripcionAtencionInput" required="true" maxlength="2200"></textarea><br>
          <label>Precio consulta</label>
          <input type="text" step="0.10" placeholder="0.0" class="precioInput" onKeyPress="return soloPrecio(event)" id="precio"><br>
          <label>Dir.Facebook</label>
          <input type="text" class="horarioInput" maxlength="99" id="horario"><br>
          <label>Dir.Instagram</label>
          <input type="text" class="horarioInput" maxlength="99" id="instagram"><br>
          <label>Telefono Movil/jifo</label>
          <input type="text" class="horarioInput" maxlength="13" id="telefonContacto"><br>
          <!--<textarea type="text" class="horarioInput" maxlength="300" id="horario"></textarea><br>-->
          <input type="button" value="Guardar"class="inputt" onclick="registraAdminCambioONuevoDoctor();">
          <input type="button" value="Cerrar"class="inputt" onclick="cerrarAdminEditarDoctor();">
		</form>
	</div>
  <?php } ?>
  <?php if ($accion=='ed') { 
    while ($infoDoc=mysqli_fetch_array($resultDoc)){
      ?>
  <div class="bodyModalGestionarDoctor">
    <form id="registrarCambiosDoctor">
     <H1>Editar Doctor</H1><br>
     <input type="hidden" id="condicion" value="editar">
      <label>Codigo Doctor</label>
      <input type="number" disabled value="<?php echo $infoDoc['codigoDoctor']?>" id="codDoc" ><br>
      <label>Nombre</label>
      <input type="text" id="nombreAdminDocGestion" value="<?php echo $infoDoc['nombreDoctor']?>" required  maxlength="50" onKeyPress="return soloLetras(event)"><br>
      <label>Apellido</label>
      <input type="text" value="<?php echo $infoDoc['apellidoDoctor']?>" required maxlength="50" id="apellido" onKeyPress="return soloLetras(event)"><br>
      <label>Especialidad</label><br>
      <input disabled type="text" value="<?php echo $infoDoc['nombreEspecialidad']?>" id="especialidad">
      <button type="button"  onclick="habilitarAdminEspecialidadDoctor();">habilitar cambio</button>
      <select class="selectEspecialidadDoc" disabled id="nuevaEspecialidad" name="nombreEspecialidad">
            <option value=""></option>
        <?php while ($rsespecialidad=mysqli_fetch_array($especialiddDeEstablecimient)) {?>
            <option value="<?php echo $rsespecialidad['codigoEspecialidad'] ?>">
                <?php echo $rsespecialidad['nombreEspecialidad'] ?>
            </option>
            <?php } ?>
      </select>
      <button type="button" id="select" disabled onclick="selecAdminEspecialidadDoctor();" class="select">seleccionar</button><br>
          <label>RNE</label>
          <input type="text" value="<?php echo $infoDoc['rneDoctor']?>" required maxlength="5" onKeyPress="return soloNumeros(event)" id="edad"><br>
          <label>Nº Colegiatura</label>
          <input type="text" value="<?php echo $infoDoc['numColegiaturaDoctor']?>" required maxlength="5" onKeyPress="return soloNumeros(event)" id="numColegiatura"><br>
          <label>Descripcion tipo de atencion</label>
          <textarea type="text" id="descripcionAtencion" required maxlength="2200"><?php echo $infoDoc['descripcionTipoAtencionDoctor']?></textarea><br>
          <label>Precio consulta</label>
          <input type="text" step="0.10" placeholder="0.0" onKeyPress="return soloPrecio(event)" id="precio" value="<?php echo $infoDoc['precioAtencionDoctor']?>"><br>

          <label>Dir.Facebook</label>
          <input type="text" maxlength="99" id="horario" value="<?php echo $infoDoc['facebookDoctor']?>"><br>
          <!--<textarea type="text" maxlength="300" id="horario"><?php echo $infoDoc['facebookDoctor']?></textarea><br>-->
          <label>Dir.Instagram</label>
          <input type="text" maxlength="99" id="instagram" value="<?php echo $infoDoc['instagramDoctor']?>"><br>
          <label>Telefono Movil/jifo</label>
          <input type="text" maxlength="13" id="telefonContacto" value="<?php echo $infoDoc['telefonoDoctor']?>"><br>
          <label>Estado Doctor</label>
          <input type="text" onKeyPress="return unaLetraEstado(event)" id="estadoDoc" value="<?php echo $infoDoc['estadoDoctor']?>" maxlength="1"><br>
          <label>Mostrar Doctor a los usuarios</label>
          <input type="text" onKeyPress="return unaLetraMostrarEst(event)" id="mostraDoc" value="<?php echo $infoDoc['mostrarDoctor']?>" maxlength="1"><br>
          <label>Codigo Especialidad</label>
          <input type="text" disabled value="<?php echo $infoDoc['codigoEspecialidad']?>"><br>
          <label>Codigo Establecimiento</label>
          <input type="text" disabled value="<?php echo $infoDoc['codigoEstablecimiento']?>"><br>
          <?php } ?>
          <input type="button" value="Guardar"class="inputt" onclick="registraAdminCambioONuevoDoctor();">
          <input type="button" value="Cerrar"class="inputt" onclick="cerrarAdminEditarDoctor();">

    </form>
  </div>

  <?php } ?>