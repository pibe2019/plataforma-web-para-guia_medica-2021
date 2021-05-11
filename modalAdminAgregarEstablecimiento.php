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
	<form>
	<h1>Registrar Nuevo Establecimiento de Salud</h1><br>
	<input type="text" id="nombre" placeholder="nombre de establecimiento" class="input" onKeyPress="return soloLetras(event)" maxlength="60"><br>
	<select id='tipo' name='tipo'><!--form="registrar" (se coloca dentro del select, si es que estuviera fuera del form)-->
            <option value="">seleccione tipo de establecimiento</option>
            <option value="publico">Publico</option>
             <option value="privado">Privado</option>
    </select></br>
	<input type="text" id="direccion" placeholder="direccion" class="input" required maxlength="100"><br>
	<input type="text" id="longitud" placeholder="longitud" class="input" required maxlength="20"><br>
	<input type="text" id="latitud" placeholder="latitud" class="input" required maxlength="20"><br>
	<input type="url" id="direccionWeb" placeholder="pagina web" class="input" maxlength="100"><br>
	<input type="text" id="fb" placeholder="facebook" class="input" maxlength="100"><br>
	<input type="text" id="numeroAtencion" placeholder="numero de atencion" class="input" maxlength="15" minlength="9" onKeyPress="return soloNumeros(event)"><br>
	<input type="text" id="whatssap" placeholder="whatssap" class="input" maxlength="9" minlength="9" onKeyPress="return soloNumeros(event)"><br>
	<input type="email" id="correoInstitucional" placeholder="correo institucional" class="input" maxlength="45"><br>
	<input type="text" id="numeroEmergencia" placeholder="numero de emergencia" class="input" onKeyPress="return soloNumeros(event)" maxlength="15"><br>
	<input type="text" id="licenciaFuncionamiento" placeholder="licencia de funcionamiento" class="input"maxlength="20"><br>
	<textarea type="text" id="descripcionServicios" placeholder="descripcion de servicios" class="input" required maxlength="300"></textarea> <br>
	<input type="button" value="Registrar" onclick="adminRegistraEstablecimientoSalud('<?php echo $codRepresentante?>');">
	<input type="button" value="Cerrar" onclick="adminUpdateRepresentante('c');">
</form>
</div>

