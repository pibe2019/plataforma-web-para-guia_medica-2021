<?php 
    SESSION_START();
	include('conexion.php');
    $cn= Conectarse();
    //include("sesiones.php");
   $codigoEstablecimiento = $_SESSION["idEstablecimiento"];
    //$codigoUsuarioRepresentante = $_POST["codigo"];
    $sql="select nombreEspecialidad, est.codigoEstablecimiento, est.codigoEspecialidad, est.tipoServicioESEspecialidad, est.codigoESEspecialidad from especialidades as esp inner join establecimientodesaludespecialidades as est on esp.codigoEspecialidad=est.codigoEspecialidad where est.codigoEstablecimiento='$codigoEstablecimiento' and estadoESEspecialidad='a' ";
    $especialidad= mysqli_query($cn, $sql);
	?>
    <script type="text/javascript">
         function ConfirmDelete(form,contenedor){/*recive el codigo del doctor*/
            swal({
          title: "Estas seguro...?",
          text: "Una vez eliminada esta especialidad, ¡podrá volver agrtegarla!",
          icon: "warning",
          buttons: true,
          dangerMode: true,
         })
         .then((willDelete) => {
           if (willDelete) {
            var res=registrarCambiosEspecialidad(form,contenedor);/*funcion para eliminar al doctor x su codigo*/
              return res;            
           } else {
             swal("la especialidad esta seguro!");
             return false;
           }
         });

          /*var respuesta=confirm("Seguro que deseas eliminar estas 'Especialidades'..?");
          if (respuesta) 
            {
              var res=registrarCambiosEspecialidad(form,contenedor);/*funcion para eliminar al doctor x su codigo
              return res;
            }
          else return false;*/
        }
    </script>
    <!--MODAL editar servicio especialidad-->
    <div id="mostraEditarTipoServicioEspecialidd" class="agregarDoc">
        <div class="bodyModal">
            <form>
                <H1 style="margin-bottom:5px;">Tipo de Atención</H1>
                <input  type="hidden" id="codigoESE">
                <br><label>Tipo de atención
                    <input type="text" id="tipoServiceEspecialidadMedica">
                </label>
                <div></br>
                    <input type="button" id="gtse" value="Guardar" onclick="guardarTipoServiceEspecialidad();">   
                    <input type="button" id="gtse" value="Cancelar" onclick="cancelarTipoServiceEspecialidad();">                 
                </div>               
            </form>
                
        </div>
    </div>
    <div id="help">
        <details class="details">
            <summary>Leyenda</summary>
                <div>agregar <img class="add" src="icon/boton-agregar.png"/></div>
                <div>especialidades no registradas <img src="icon/listarEspecialidades.png"/></div>
                <div>eliminar especialidades desmarcadas <img src="https://img.icons8.com/nolan/64/delete-forever.png"/></div>
        </details>
    </div>
    <div id="contenerodrTableDatosDoctor"><!--se utilizara tambien para especialidades y stablecimeinto salud-->
	<table BORDER=0 CELLSPACING=2 CELLPADDING=1 class="tableEspecialidades">
    <form id="actualizar" name="registrarfor">
        <tr id="subtituloEspecialidades"><td colspan="4">Especialidades registradas</td></tr>
	<?php  
    while ($rslistar=mysqli_fetch_array($especialidad)) {
    ?>
			<!--<input type="text" id="nombre" placeholder="nombre de especialidad" class="input" required="true" onKeyPress="return soloLetras(event)" maxlength="30"><br>	-->		
    <TR>
        <td id="checkNombreEspecialidades" colspan="1"><label id="labelEspecialidadesContenedor"><input disabled checked type="checkbox" name="checkboxx[]" id="ve" value="<?php echo $rslistar["codigoEspecialidad"]; ?>" class="especialidadInput">&nbsp;<?php echo $rslistar["nombreEspecialidad"]; ?></label></td>
        <td id="tipoServiceEsecialidad" colspan="2">
            <input disabled type="text" id="codigoESEspecialidad" value="<?php echo $rslistar["tipoServicioESEspecialidad"]; ?>">
        </td>
        <td><input type="button" value="editar" onclick="editarServiceEspecialidd('<?php echo $rslistar["codigoESEspecialidad"]; ?>','<?php echo $rslistar["tipoServicioESEspecialidad"]; ?>')"></td>
    </TR>
     <?php } ?>
    <!--
    <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
    <label for="vehicle2"> I have a car</label><br>-->
        <input type="hidden" id="codigo" value="<?php echo $codigoEstablecimiento; ?>">
    <TR border="1">
    	<td><input type="button" value="Habilitar Eliminacion" onclick="habilitarEspecialidad(actualizar);"></td>
    	<td>
            <!--          onclick="registrarCambiosEspecialidad(actualizar);"-->
            
            <button title="mostrar nuevas especialidades" type="" onclick="añadirEspecialidad(actualizar,'mostrarEspecialidades');"><img style="width: 30px;" class="add" src="icon/listarEspecialidades.png"/></button>
            <!--<input type="button" value="Añadir" onclick="añadirEspecialidad(actualizar,'mostrarEspecialidades');">-->
        </td>
        <TD>
            <button title="eliminar especialidades desmarcadas" type="" onclick="return ConfirmDelete(actualizar);"><img style="width: 30px;" class="add" src="https://img.icons8.com/nolan/64/delete-forever.png"/></button>
            <!--<input disabled="false" class="botonActualizar" type="button" value="Eliminar" onclick="registrarCambiosEspecialidad(actualizar);">-->
        </TD>
        <!--<td><input type="button" value="Guardar" onclick="guardarTipoAtenciEspecialidd(actualizar);"></td>-->
    </TR>
    <!--<input href="#" type="submit" value="Guardar y seguir">-->
    </form>
    </table>
    <div id="mostrarEspecialidades"></div>
</div>