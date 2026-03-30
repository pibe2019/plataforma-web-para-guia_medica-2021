<?php
SESSION_START();
include('conexion.php');
$cn= conectarse();
if (isset($_SESSION["codEstablecimientoAdmin"])){
$especialidad=mysqli_query($cn,"call selectEspecialidadEstablecimiento('$_SESSION[codEstablecimientoAdmin]')");
}
$cn->close();//ciera la coneccion
?>
<!--MODAL editar servicio especialidad Admin-->
    <div id="mostraEditarTipoServicioEspecialiddAdmin" class="agregarDocAdmin">
        <div class="bodyModalGestionarDoctor">
            <form>
                <H1 style="margin-bottom:5px;">Tipo de Atención</H1>
                <input  type="hidden" id="codigoESEAdmin">
                <br><label>Tipo de atención
                    <input type="text" id="tipoServiceEspecialidadMedicaAdmin">
                </label>
                <div></br>
                    <input type="button" id="gtseAdmin" value="Guardar" onclick="guardarTipoServiceEspecialidadAdmin();">   
                    <input type="button" id="gtseAdmin" value="Cancelar" onclick="cancelarTipoServiceEspecialidadAdmin();">                  
                </div>               
            </form>
                
        </div>
    </div>
<table BORDER=1 CELLSPACING=1 CELLPADDING=1 WIDTH="40%">
    <form id="actualizar" name="registrarfor">
	<?php  
    while ($rslistar=mysqli_fetch_array($especialidad)) {
    ?>	
    <TR>
        <td><?php echo $rslistar["codigoEspecialidad"];?></td>
        <td WIDTH="60%"><label><input disabled checked type="checkbox" name="checkboxx[]" id="ve" value="<?php echo $rslistar["codigoEspecialidad"]; ?>" class="especialidadInput"><?php echo $rslistar["nombreEspecialidad"]; ?></label></td>
        <td>
            <input disabled type="text" id="codigoESEspecialidad" value="<?php echo $rslistar["tipoServicioESEspecialidad"] ?>">                  
        </td>
        <td><input type="button" value="Editar" onclick="editarTipoAtenciEspecialiddAdmin('<?php echo $rslistar["codigoESEspecialidad"] ?>','<?php echo $rslistar["tipoServicioESEspecialidad"]; ?>');"></td>
    </TR>
     <?php } ?>
    <TR>
    	<td></td>
    	<td>
            <input type="button" value="Habilitar Eliminacion" onclick="habilitarEliminacion();">
            <input type="button" value="Añadir" onclick="añadirAdminEspecialidad();">
        </td>
        <TD><input disabled class="botonEliminar" type="button" value="Eliminar" onclick="eliminarEspecialidades();" title="eliminar especialidades desmarcadas">
            </TD>
    </TR>
    </form>
    </table>
    <div id="mostrarEspecialidades"></div>
