<?php
SESSION_START();
    include('conexion.php');
    $cn= Conectarse();
    $codigoEstablecimiento = $_SESSION["idEstablecimiento"];
    $sql="SELECT d.codigoDoctor, d.nombreDoctor, d.apellidoDoctor, d.rneDoctor, d.numColegiaturaDoctor, d.descripcionTipoAtencionDoctor, d.precioAtencionDoctor, d.facebookDoctor, d.estadoDoctor, d.codigoEspecialidad, d.codigoEstablecimiento, d.mostrarDoctor, e.nombreEspecialidad from doctor as d INNER JOIN especialidades as e on d.codigoEspecialidad=e.codigoEspecialidad where d.codigoEstablecimiento='$codigoEstablecimiento' and d.estadoDoctor='a' order by e.nombreEspecialidad ASC ";
if(isset($_POST["nombreDoc"])){
      $valr=$_POST["nombreDoc"];
      $sql="SELECT d.codigoDoctor, d.nombreDoctor, d.apellidoDoctor, d.rneDoctor, d.numColegiaturaDoctor, d.descripcionTipoAtencionDoctor, d.precioAtencionDoctor, d.facebookDoctor, d.estadoDoctor, d.codigoEspecialidad, d.codigoEstablecimiento, d.mostrarDoctor, e.nombreEspecialidad from doctor as d INNER JOIN especialidades as e on d.codigoEspecialidad=e.codigoEspecialidad where d.codigoEstablecimiento='$codigoEstablecimiento' AND d.estadoDoctor='a' and (d.apellidoDoctor LIKE '%".$valr."%' OR  d.nombreDoctor LIKE '%".$valr."%') ";
    }
    $result=mysqli_query($cn,$sql);
    $cn->next_result();
?>
<TABLE BORDER=0 CELLSPACING=2 CELLPADDING=1 class=tablaDoctores>
  <caption>  </caption>
	<tr id="subtituloTablaDoctores">
		<th scope="col" colspan="2">Aciones</th>
		<th scope="col">Especialidad</th>
		<th scope="col">Nombre</th>
		<th scope="col">Apellido</th>
		<!--<td>Edad</td>-->
		<th id="sacar">Colegiatura</th>
		<!--<td>descripcion de la atencion</td>-->
		<!--<td>Precio Consulta</td>-->
		<!--<td>Horario Atencion</td>-->
		<TD><button id="buttonAgregarDoc" title="agregar nuevo doctor" onclick="agregarDoctor('mostraAgregarDoctor');"><img alt="icono" src="icon/agregardoc.png"/></button></TD>
	</tr>
  <div id="contenedorFiltroDoc">
<?php
while ($listardoctores=mysqli_fetch_array($result)) {
?>	
	<TR>
		<input type="hidden" name="codEstablecimiento[]" class="codEstablecimientoInput" required>
		<input type="hidden" name="codEspecialidad[]" class="codEstablecimientoInput" required>
		<input type="hidden" name="codestadoDoctor[]" class="codEstablecimientoInput" required>
		<input type="hidden" name="codDoctor[]" class="codEstablecimientoInput" required>
        <TD>
          <button id="buttonModificar" title="modificar doctor" type="" onclick="editarDoctor('<?php echo $listardoctores['codigoDoctor'] ?>');"><img alt="icono" src="https://img.icons8.com/dusk/50/000000/edit--v2.png"/></button>
          <!--<input type="button" value="modificar"class="inputt" onclick="editarDoctor('<?php echo $listardoctores['codigoDoctor'] ?>');">-->
        </TD>
        <TD>
          <button id="buttoneliminar" title="eliminar doctor" type="" onclick="return ConfirmDelete('<?php echo $listardoctores['codigoDoctor'] ?>')"><img alt="icono" src="https://img.icons8.com/nolan/64/delete-forever.png"/></button>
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
                <button id="buttonEstado" title="desabilitar doctor?" type="" onclick="cambiarMostrarDoctor('<?php echo $listardoctores['codigoDoctor'] ?>','n');"><img alt="icono" src="https://img.icons8.com/color/48/4a90e2/blind.png"/></button>
                <!--<input type="button" value="Desabilitar" onclick="cambiarMostrarDoctor('<?php echo $listardoctores['codigoDoctor'] ?>','n');">-->
              </td>
        <?php } else{ ?>
              <td id="tdOjoAbilitarDesabilitar" class=" <?php echo ($listardoctores["mostrarDoctor"]=='s')?'color-azul':'color-rojo' ?>">
                <button id="buttonEstado" title="habilitar doctor?" type="" onclick="cambiarMostrarDoctor('<?php echo $listardoctores['codigoDoctor'] ?>','s');"><img  alt="icono" src="https://img.icons8.com/color/48/000000/visible--v2.png"/></button>
                <!--<input type="button" value="Habilitar" onclick="cambiarMostrarDoctor('<?php echo $listardoctores['codigoDoctor'] ?>','s');">-->
              </td>
        <?php } ?>	
	</TR>
<?php } ?>
</div>
<link rel="stylesheet" type="text/css" href="css/gestionDatosEstablecimeintoSalud.css">
</TABLE>