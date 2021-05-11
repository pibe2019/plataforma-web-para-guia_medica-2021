<?php 
	include('conexion.php');
    $cn= Conectarse();
    $codigoEstablecimiento = $_POST["codigoEstablecimiento"];
   /* $sqle="SELECT e.codigoEspecialidad, e.nombreEspecialidad, e.estadoEspecialidad from especialidades as e where e. codigoEspecialidad not in (select b.codigoEspecialidad from establecimientodesalud a inner join establecimientodesaludespecialidades b on a.codigoestablecimiento= b.codigoestablecimiento where a.codigoestablecimiento='$codigoEstablecimiento' ) and e.estadoEspecialidad='a'";
    $resulte=mysqli_query($cn,$sqle);*/
if (isset($_POST["codigoEstablecimiento"])) $resulte=mysqli_query($cn,"call selectEspecialidadSinCheck('$_POST[codigoEstablecimiento]')");
    //$nf=$resulte->num_rows;//cuenta el numero de filas
    /*$sqle2="select e.codigoEspecialidad, e.nombreEspecialidad, e.estadoEspecialidad from establecimientodesaludespecialidades as ese 
    RIGHT JOIN especialidades   as e on e.codigoEspecialidad = ese.codigoEspecialidad where ese.codigoEstablecimiento is  null and e.estadoEspecialidad='a' ";
    $resulEspecialidadesSeleccionadas=mysqli_query($cn,$sqle2);*/
   // $rslistarEspecialidadesSeleccionadas=mysqli_fetch_array($resulEspecialidadesSeleccionadas);
   // var_dump($no_seleccionados);
    ?>
    <br>
    <label id="subtituloEspecialidadesNoRegistradas">Especilaidades no resgistradas</label>
 <?php 
    while ($rslistar=mysqli_fetch_array($resulte)) {/*lista las especialidades q no estan registradas en el establecimiento de salud*/ 
    ?>
    <form id="agregar" name="registrarfor" class="especialidadesNoRegistradas"> 
    <!--<div id="listarNE">-->            
        <label><input type="checkbox" name="checkboxx[]" value="<?php echo $rslistar["codigoEspecialidad"]; ?>" class="agregarEspecialidadInput">&nbsp;<?php echo $rslistar["nombreEspecialidad"]; ?></label>
        <!--</div>-->
    <?php   }?>
        <input type="hidden" id="codigo" value="<?php echo $codigoEstablecimiento; ?>"><br>
        <button title="Agregar nuevas especialidades seleccionadas" onclick="validarIngresoNuevaEspecialidad(agregar);">
            <img style="width: 35px;" src="icon/boton-agregar.png"/>
        </button>
    <!--<input href="#" type="submit" value="Guardar y seguir">-->
        </form>


         <!--<button title="eliminar especialidades desmarcadas" type="" onclick="registrarCambiosEspecialidad(actualizar);"><img style="width: 30px;" class="add" src="https://img.icons8.com/nolan/64/delete-forever.png"/></button>-->