<?php
SESSION_START();
include('conexion.php');
$cn= conectarse();
if (isset($_SESSION["codEstablecimientoAdmin"])){
$especialidad=mysqli_query($cn,"call selectEspecialidadEstablecimiento('$_SESSION[codEstablecimientoAdmin]')");
}
$cn->close();//ciera la coneccion
?>
<table BORDER=1 CELLSPACING=1 CELLPADDING=1 WIDTH="60%">
    <form id="actualizar" name="registrarfor">
	<?php  
    while ($rslistar=mysqli_fetch_array($especialidad)) {
    ?>	
    <TR>
        <td><?php echo $rslistar["codigoEspecialidad"];?></td>
        <td><label><input disabled checked type="checkbox" name="checkboxx[]" id="ve" value="<?php echo $rslistar["codigoEspecialidad"]; ?>" class="especialidadInput"><?php echo $rslistar["nombreEspecialidad"]; ?></label></td>
    </TR>
     <?php } ?>
    <TR>
    	<td></td>
    	<td>
            <input type="button" value="Habilitar Eliminacion" onclick="habilitarEliminacion();">
            <input type="button" value="Añadir" onclick="añadirAdminEspecialidad();">
        </td>
        <TD><input disabled class="botonEliminar" type="button" value="Eliminar" onclick="eliminarEspecialidades();" title="eliminar especialidades desmarcadas"></TD>
    </TR>
    </form>
    </table>
    <div id="mostrarEspecialidades"></div>
