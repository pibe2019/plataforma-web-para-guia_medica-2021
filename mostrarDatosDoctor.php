<?php
    SESSION_START();
    include('conexion.php');
    $cn= Conectarse();
    /*$codigoEstablecimiento = $_SESSION["idEstablecimiento"];
      $sql="SELECT d.codigoDoctor, d.nombreDoctor, d.apellidoDoctor, d.rneDoctor, d.numColegiaturaDoctor, d.descripcionTipoAtencionDoctor, d.precioAtencionDoctor, d.facebookDoctor, d.estadoDoctor, d.codigoEspecialidad, d.codigoEstablecimiento, d.mostrarDoctor, e.nombreEspecialidad from doctor as d INNER JOIN especialidades as e on d.codigoEspecialidad=e.codigoEspecialidad where d.codigoEstablecimiento='$codigoEstablecimiento' and d.estadoDoctor='a' order by d.apellidoDoctor ASC ";
   // echo "<script>console.log('Debug Objects: " . $codigoEstablecimiento . "' );</script>";/////////////
    $result=mysqli_query($cn,$sql);
    $cn->next_result();*/

    $resultEspecialidades=mysqli_query($cn,"call selectEspecialidadEstablecimiento('$_SESSION[idEstablecimiento]')");
    $cn->close();//ciera la coneccion

?>
<script type="text/javascript">
  $(buscarDoc());

  function buscarDoc(valor){
  var nombreDoc = valor;  //$('#busquedaDoc').val().trim(); 
  $.post("buscarDatosDoctor.php",{
    nombreDoc : nombreDoc
    },function (data){
      $("#contenerodrTableDatosDoctor").html(data);     
  })
  
}

$(document).on('keyup','#busquedaDoc',function(){
var valor=$(this).val();
if(valor!=""){
  buscarDoc(valor);
}else {buscarDoc();}
});
        function soloNumeros(e){
        var key = window.Event ? e.which : e.keyCode
        return ((key >= 48 && key <= 57) || key == 43)}
        function soloPrecio(e){
        var key = window.Event ? e.which : e.keyCode
        return ((key >= 48 && key <= 57) || key == 46 || key == 44)}
        function soloLetras(e){
        var key = window.Event ? e.which : e.keyCode
       return ((key < 48 || key > 57) && (key < 91 || key > 95) && (key < 123 || key > 126) && (key < 33 || key > 45))}
        function ConfirmDelete(codigo){/*recive el codigo del doctor*/
          swal({
          title: "Estas seguro...?",
          text: "Una vez eliminado este doctor, ¡no podrá recuperarlo!",
          icon: "warning",
          buttons: true,
          dangerMode: true,
         })
         .then((willDelete) => {
           if (willDelete) {
            var res=eliminarDoctor(codigo);/*funcion para eliminar al doctor x su codigo*/
              return res;             
           } else {
             swal("doctor esta seguro!");
             return false;
           }
         });

          //var respuesta=confirm("Seguro que deseas eliminar a este 'Doctor'..?");
          //if (respuesta) 
            //{
              //var res=eliminarDoctor(codigo);/*funcion para eliminar al doctor x su codigo*/
              //return res;
            //}
          //else return false;
        }
</script>
<div id="mostraAgregarDoctor" class="agregarDoc"></div><!--MODAL AGREGAR NUEVO DOCTOR-->
<div class="modal"><!--MODAL EDITAR DOCTOR-->
	<div class="bodyModal">
		<form id="registrarCambiosDoctor">
		 <H1 style="margin-bottom:5px;">Editar Doctor</H1>
		  <!--<input type="hidden" id="condicionE" value="editar">-->
      <input type="hidden" id="codEstablecimientoDoctorEE"><!--Implemenmtar Importante-->
		  <input type="hidden" id="codDoctorE">
      <label id="labelRNEe"><font size="2">Registro Nacional de Especialista (RNE)</font></label>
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
          <label id="labelEdadEditDoc">RNE&nbsp;
          <input type="text" class="edadInput" required="true" maxlength="5" onKeyPress="return soloNumeros(event)" id="edadDoctorEE"></label>
          <label id="labelColegiaturaEditDoctor">Nº Colegiatura&nbsp;
          <input type="text" class="colegiaturaInput" required="true" maxlength="5" onKeyPress="return soloNumeros(event)" id="numColegiaturaDoctorEE"></label>
          <label id="labelPrecioConsultaEditDoctor">Precio consulta&nbsp;
          <input type="text" step="0.10" placeholder="0.0" class="precioInput" onKeyPress="return soloPrecio(event)" id="precioDoctorEE"></label>
          </div>
          <label id="labelDescripcionTipoAtencionEditDoc">Descripcion tipo de atencion</label>
          <textarea type="text" id="descripcionAtencionDoctorEE" class="descripcionAtencionInput" required="true" maxlength="2200"></textarea>

          <label id="labelHorarioDeAtencionEditDoc">Nº de contacto&nbsp;
          <input type="text" class="telefonoInput" id="telefonoDocEE" maxlength="13" onKeyPress="return soloNumeros(event)" style="width: 100px;"></label>
          <label id="labelHorarioDeAtencionEditDoc">Dir.Instagram&nbsp;
          <input type="text" maxlength="100" class="instagramInput" id="instagramDocEE" style="width: 280px;"></label>
         
          <label id="labelHorarioDeAtencionEditDoc">Dir.Facebook&nbsp;
          <input type="text" maxlength="100" class="horarioInput" id="horarioDoctorEE" style="width: 280px;"></label>
          <!--<textarea type="text" class="horarioInput" maxlength="300" id="horarioDoctorEE"></textarea>-->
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
    <div>deshabilitar <img src="https://img.icons8.com/color/48/4a90e2/blind.png"/></div>
    <div>agragar doctor <img src="icon/agregardoc.png"/></div>
    <div id="azull">habilitado</div>
    <div id="rojoo">deshabilitado</div>
  </details>
</div>
<table BORDER=0 CELLSPACING=2 CELLPADDING=1 class=tablaDoctoress>
  <tr id="trbusqueda">
    <td colspan="7" id="tdbusqueda">
      <div id="busqueda">
      <input type="search" id="busquedaDoc" name="busquedaDoc" placeholder="apellido o nombre del médico">
      <img id="iconBusqueda" src="icon/search_black_24dp.svg"/>
      </div> 
    </td>
  </tr>
</table>
<div id="contenerodrTableDatosDoctor"><!--se utilizara tambien para especialidades y stablecimeinto salud-->

</div>


 