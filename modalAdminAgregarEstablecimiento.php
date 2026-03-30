<?php
include('conexion.php');
$cn= conectarse();
$codRepresentante=$_POST["codRepresentante"];
?>
<script type="text/javascript">
	 	function soloNumeros(e){
	    var key = window.Event ? e.which : e.keyCode
	    return (key >= 48 && key <= 57)}
	    function soloLetras(e){
        var key = window.Event ? e.which : e.keyCode
        return ((key < 48 || key > 57) && (key < 91 || key > 95) && (key < 123 || key > 126) && (key < 33 || key > 47))}
	    /*function soloLetras(e){
	    var key = window.Event ? e.which : e.keyCode
	    return ((key >= 65 && key <= 90) || (key >= 97 && key <= 122) || (key >= 164 && key <= 165)|| key == 32)}*/
	 </script>
<div class="editarRepresentanteModal">
	<form method="post" id="formularioNuevoEstablecimientoDeSalud" enctype="multipart/form-data">
	<h1>Registrar Nuevo Establecimiento de Salud</h1><br>
	<div id="aasaaa">
	<input type="text" id="nombre" placeholder="nombre de establecimiento" class="" onKeyPress="return soloLetras(event)" maxlength="60"><br>
	<select id='tipo' name='tipo'><!--form="registrar" (se coloca dentro del select, si es que estuviera fuera del form)-->
            <option value="">seleccione tipo de establecimiento</option>
            <option value="publico">Publico</option>
             <option value="privado">Privado</option>
    </select></br>
	<input type="text" id="direccion" placeholder="direccion" class="" required maxlength="100"><br>
	<input type="text" id="longitud" placeholder="longitud" class="" required maxlength="20"><br>
	<input type="text" id="latitud" placeholder="latitud" class="" required maxlength="20"><br>
	<input type="url" id="direccionWeb" placeholder="pagina web" class="" maxlength="100"><br>
	<input type="text" id="fb" placeholder="facebook" class="" maxlength="100"><br>
	<input type="text" id="numeroAtencion" placeholder="numero de atencion" class="" maxlength="13" minlength="6" onKeyPress="return soloNumeros(event)"><br>
	<input type="text" id="whatssap" placeholder="whatssap" class="" maxlength="13" minlength="9" onKeyPress="return soloNumeros(event)"><br>
	<input type="email" id="correoInstitucional" placeholder="correo institucional" class="" maxlength="45"><br>
	<input type="text" id="numeroEmergencia" placeholder="numero de emergencia" class="" onKeyPress="return soloNumeros(event)" maxlength="13"><br>
	<input type="text" id="licenciaFuncionamiento" placeholder="licencia de funcionamiento" class=""maxlength="20"><br>
	<textarea type="text" id="descripcionServicios" placeholder="descripcion de servicios" class="" required maxlength="2700"></textarea> <br>
	<input onchange="displayPreview(this.files);" type="file" id="imagener" name="imagen" class="" accept=".jpg,.jpeg,.png">
	<input type="button" class="" id="botonHijo" value="seleccionar imagen" onclick="document.getElementById('imagener').click()" ><br>
	<div id="imagenPrevia2" class="modal-containerImagen">
				<img id="img1" />
	</div>
	<input type="button" value="Registrar" onclick="adminRegistraEstablecimientoSalud('<?php echo $codRepresentante?>');">
	<input type="button" value="Cerrar" onclick="adminUpdateRepresentante('c');">
	</div>
</form>
</div>
<script type="text/javascript" src="js/provarImg2.js"></script>

