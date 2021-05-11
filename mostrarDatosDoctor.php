<?php
    SESSION_START();
    include('conexion.php');
    $cn= Conectarse();
    $codigoEstablecimiento = $_SESSION["idEstablecimiento"];
   // echo "<script>console.log('Debug Objects: " . $codigoEstablecimiento . "' );</script>";/////////////
    $sql="SELECT d.codigoDoctor, d.nombreDoctor, d.apellidoDoctor, d.edadDoctor, d.numColegiaturaDoctor, d.descripcionTipoAtencionDoctor, d.precioAtencionDoctor, d.horarioAtencionDoctor, d.estadoDoctor, d.codigoEspecialidad, d.codigoEstablecimiento, d.mostrarDoctor, e.nombreEspecialidad from doctor as d INNER JOIN especialidades as e on d.codigoEspecialidad=e.codigoEspecialidad where d.codigoEstablecimiento='$codigoEstablecimiento' and d.estadoDoctor='a' order by d.mostrarDoctor DESC ";
    $result=mysqli_query($cn,$sql);
    $cn->next_result();

    $resultEspecialidades=mysqli_query($cn,"call selectEspecialidadEstablecimiento('$_SESSION[idEstablecimiento]')");
    $cn->close();//ciera la coneccion

?>
<script type="text/javascript">
        function soloNumeros(e){
        var key = window.Event ? e.which : e.keyCode
        return (key >= 48 && key <= 57)}
        function soloPrecio(e){
        var key = window.Event ? e.which : e.keyCode
        return ((key >= 48 && key <= 57) || key == 46 || key == 44)}
        function soloLetras(e){
        var key = window.Event ? e.which : e.keyCode
       return ((key < 48 || key > 57) && (key < 91 || key > 95) && (key < 123 || key > 126) && (key < 33 || key > 47))}
        function ConfirmDelete(codigo){/*recive el codigo del doctor*/
          var respuesta=confirm("Seguro que deseas eliminar a este 'Doctor'..?");
          if (respuesta) 
            {
              var res=eliminarDoctor(codigo);/*funcion para eliminar al doctor x su codigo*/
              return res;
            }
          else return false;
        }
</script>
<div id="mostraAgregarDoctor" class="agregarDoc"></div><!--MODAL AGREGAR NUEVO DOCTOR-->
<div class="modal"><!--MODAL EDITAR DOCTOR-->
	<div class="bodyModal">
		<form id="registrarCambiosDoctor">
		 <H1>Editar Doctor</H1>
		  <!--<input type="hidden" id="condicionE" value="editar">-->
      <input type="hidden" id="codEstablecimientoDoctorEE"><!--Implemenmtar Importante-->
		  <input type="hidden" id="codDoctorE">
      <div id="nomApellidoModalEditarDoc">
		  <label id="labelNombre">Nombre
		  <input type="text" class="nombreInput" required="true" onKeyPress="return soloLetras(event)" maxlength="50" id="nombreDoctorEE"></label>
		  <label id="labelApellido">Apellido
		  <input type="text" class="apellidoInput" required="true" maxlength="50" onKeyPress="return soloLetras(event)" id="apellidoDoctorEE"></label>
      </div>
      <div id="especialidadModalEditDoc">
		  <label id="labelEspecialidad">Especialidad
		  <input disabled="FALSE" type="text" class="nombreInput" required="true" onKeyPress="return soloLetras(event)" maxlength="50" id="especialidadDoctorEE"></label>
      <div id="selecEspecialidad">
		  <button type="button"  onclick="habilitarEspecialidadDoctor(registrarCambiosDoctor);">habilitar cambio</button>
      
		  <select class="selectEspecialidadDoc" disabled id="nuevaEspecialidadDoctorE" name="nombreEspecialidad">
            <option value=""></option>
		  	<?php while ($rsespecialidad=mysqli_fetch_array($resultEspecialidades)) {?>
            <option value="<?php echo $rsespecialidad['codigoEspecialidad'] ?>">
                <?php echo $rsespecialidad['nombreEspecialidad'] ?>
            </option>
            <?php } ?>
		  </select>
		  <button type="button" id="select" disabled onclick="selecEspecialidadDoctor(registrarCambiosDoctor);" class="select">seleccionar</button></div>
            </div>
            <div id="edadColegioaturaPrecioEditarDoc">
          <label id="labelEdadEditDoc">Edad&nbsp;
          <input type="number" class="edadInput" required="true" maxlength="2" onKeyPress="return soloNumeros(event)" id="edadDoctorEE"></label>
          <label id="labelColegiaturaEditDoctor">Nº Colegiatura&nbsp;
          <input type="text" class="colegiaturaInput" required="true" maxlength="5" onKeyPress="return soloNumeros(event)" id="numColegiaturaDoctorEE"></label>
          <label id="labelPrecioConsultaEditDoctor">Precio consulta&nbsp;
          <input type="text" class="precioInput" onKeyPress="return soloPrecio(event)" id="precioDoctorEE"></label>
          </div>
          <label id="labelDescripcionTipoAtencionEditDoc">Descripcion tipo de atencion</label>
          <textarea type="text" id="descripcionAtencionDoctorEE" class="descripcionAtencionInput" required="true" maxlength="300"></textarea>
         
          <label id="labelHorarioDeAtencionEditDoc">Horario de atencion</label>
          <textarea type="text" class="horarioInput" maxlength="300" id="horarioDoctorEE"></textarea>
          <div id="editDocButton">
          <input type="button" value="Guardar"class="inputt" onclick="registraCambioONuevoDoctor(registrarCambiosDoctor,'editar');">&nbsp;&nbsp;&nbsp;
          <input type="button" value="Cerrar"class="inputt" onclick="cerrarEditarDoctor();">
        </div>

		</form>
	</div>
</div>
<div id="help">
  <details class="details">
    <summary>Leyenda</summary>
    <div>editar <img class="edit" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></div>
    <div>eliminar <img src="https://img.icons8.com/nolan/64/delete-forever.png"/></div>
    <div>habilitar <img src="https://img.icons8.com/color/48/000000/visible--v2.png"/></div>
    <div>desabilitar <img src="https://img.icons8.com/color/48/4a90e2/blind.png"/></div>
    <div>agragar doctor <img src="icon/agregardoc.png"/></div>
    <div id="azull">habilitado</div>
    <div id="rojoo">deshabilitado</div>
  </details>
</div>
<div id="contenerodrTableDatosDoctor"><!--se utilizara tambien para especialidades y stablecimeinto salud-->
<TABLE BORDER=0 CELLSPACING=2 CELLPADDING=1 class=tablaDoctores>
	<tr id="subtituloTablaDoctores">
		<td colspan="2">Aciones</td>
		<td>Especialidad</td>
		<td>Nombre</td>
		<td>Apellido</td>
		<!--<td>Edad</td>-->
		<td id="sacar">Colegiatura</td>
		<!--<td>descripcion de la atencion</td>-->
		<!--<td>Precio Consulta</td>-->
		<!--<td>Horario Atencion</td>-->
		<TD><button id="buttonAgregarDoc" title="agregar nuevo doctor" onclick="agregarDoctor('mostraAgregarDoctor');"><img style="" src="icon/agregardoc.png"/></button></TD>
	</tr>
<?php
while ($listardoctores=mysqli_fetch_array($result)) {
?>	
	<TR>
		<input type="hidden" name="codEstablecimiento[]" class="codEstablecimientoInput" required>
		<input type="hidden" name="codEspecialidad[]" class="codEstablecimientoInput" required>
		<input type="hidden" name="codestadoDoctor[]" class="codEstablecimientoInput" required>
		<input type="hidden" name="codDoctor[]" class="codEstablecimientoInput" required>
        <TD>
          <button id="buttonModificar" title="modificar doctor" type="" onclick="editarDoctor('<?php echo $listardoctores['codigoDoctor'] ?>');"><img style="" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></button>
          <!--<input type="button" value="modificar"class="inputt" onclick="editarDoctor('<?php echo $listardoctores['codigoDoctor'] ?>');">-->
        </TD>
        <TD>
          <button id="buttoneliminar" title="eliminar doctor" type="" onclick="return ConfirmDelete('<?php echo $listardoctores['codigoDoctor'] ?>')"><img style="" src="https://img.icons8.com/nolan/64/delete-forever.png"/></button>
          <!--<input type="button" value="eliminar"class="inputt" onclick="eliminarDoctor('<?php echo $listardoctores['codigoDoctor'] ?>');">-->
        </TD>
        <TD id="columEspecialidad"><?php echo $listardoctores['nombreEspecialidad'] ?></TD>
		    <TD id="columNombre"><?php echo $listardoctores["nombreDoctor"]; ?></TD>
        <TD id="columApellido"><?php echo $listardoctores["apellidoDoctor"]; ?></TD>
        <!--<TD><?php echo $listardoctores["edadDoctor"]; ?></TD>-->
        <TD id="sacar" style="text-align: center"><?php echo $listardoctores["numColegiaturaDoctor"]; ?></TD>
        <!--<TD><?php echo $listardoctores["descripcionTipoAtencionDoctor"];?></TD>-->
        <!--<TD><?php echo $listardoctores["precioAtencionDoctor"]; ?></TD>-->
        <!--<TD><?php echo $listardoctores["horarioAtencionDoctor"]; ?></TD>-->
        <?php
        if ($listardoctores["mostrarDoctor"]== 's') { ?>
              <td id="tdOjoAbilitarDesabilitar" class=" <?php echo ($listardoctores["mostrarDoctor"]=='s')?'color-azul':'sin-rojo' ?>">
                <button id="buttonEstado" title="desabilitar doctor" type="" onclick="cambiarMostrarDoctor('<?php echo $listardoctores['codigoDoctor'] ?>','n');" style=""><img style="" src="https://img.icons8.com/color/48/4a90e2/blind.png"/></button>
                <!--<input type="button" value="Desabilitar" onclick="cambiarMostrarDoctor('<?php echo $listardoctores['codigoDoctor'] ?>','n');">-->
              </td>
        <?php } else{ ?>
              <td id="tdOjoAbilitarDesabilitar" class=" <?php echo ($listardoctores["mostrarDoctor"]=='s')?'color-azul':'color-rojo' ?>">
                <button id="buttonEstado" title="habilitar doctor" type="" onclick="cambiarMostrarDoctor('<?php echo $listardoctores['codigoDoctor'] ?>','s');"><img style="" src="https://img.icons8.com/color/48/000000/visible--v2.png"/></button>
                <!--<input type="button" value="Habilitar" onclick="cambiarMostrarDoctor('<?php echo $listardoctores['codigoDoctor'] ?>','s');">-->
              </td>
        <?php } ?>	
	</TR>
<?php } ?>
<link rel="stylesheet" type="text/css" href="css/gestionDatosEstablecimeintoSalud.css">
</TABLE>
</div>