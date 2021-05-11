<?php 
SESSION_START();
	include('conexion.php');
    $cn= Conectarse();
if (isset($_SESSION["codEstablecimientoAdmin"])) $especialidad=mysqli_query($cn,"call selectEspecialidadSinCheck('$_SESSION[codEstablecimientoAdmin]')");
/* $sqle="SELECT e.codigoEspecialidad, e.nombreEspecialidad, e.estadoEspecialidad from especialidades as e where e. codigoEspecialidad not in (select b.codigoEspecialidad from establecimientodesalud a inner join establecimientodesaludespecialidades b on a.codigoestablecimiento= b.codigoestablecimiento where a.codigoestablecimiento='$codigoEstablecimiento' ) and e.estadoEspecialidad='a'";*/
    //$resulte=mysqli_query($cn,$sqle);
    //$nf=$resulte->num_rows;//cuenta el numero de filas
    /*$sqle2="select e.codigoEspecialidad, e.nombreEspecialidad, e.estadoEspecialidad from establecimientodesaludespecialidades as ese 
    RIGHT JOIN especialidades   as e on e.codigoEspecialidad = ese.codigoEspecialidad where ese.codigoEstablecimiento is  null and e.estadoEspecialidad='a' ";
    $resulEspecialidadesSeleccionadas=mysqli_query($cn,$sqle2);*/
   // $rslistarEspecialidadesSeleccionadas=mysqli_fetch_array($resulEspecialidadesSeleccionadas);
   // var_dump($no_seleccionados);
    ?>
    <br>
 <?php 
    while ($rslistar=mysqli_fetch_array($especialidad)) {/*lista las especialidades q no estan registradas en el establecimiento de salud*/ 
    ?>
    <form id="agregar" name="registrarfor">             
        <label><input type="checkbox" name="checkboxx[]" value="<?php echo $rslistar["codigoEspecialidad"]; ?>" class="agregarEspecialidadInput"><?php echo $rslistar["nombreEspecialidad"]; ?></label><br>
    <?php   }?>
        <input type="hidden" id="codigo" value="<?php echo $codigoEstablecimiento; ?>"><br>
        <input type="button" value="Agregar seleccionadas" onclick="validarIngresoNuevaEspecialidad();">
    <!--<input href="#" type="submit" value="Guardar y seguir">-->
        </form>