<?php
include('conexion.php');
$cn= conectarse();
$mostrar='no';
$q=$_POST["q"];//para la condicion si es representante con o sin establecimiento rce - rse o (nuevo representante 'n')
if ($q != 'n') {
if($q=='rce' &&  isset($_POST["codRepresentante"])) {//con establecimiento
$respuesta=mysqli_query($cn,"call mostrarRepresentante('$_POST[codRepresentante]') ");
$nf=$respuesta->num_rows;//cuenta el numero de filas
$reAdmin=mysqli_fetch_array($respuesta);
if ($nf==1) {
	$mostrar='si';
}
}

if($q=='rse' && isset($_POST["codRepresentante"])) {//sin establecimiento
$respuesta=mysqli_query($cn,"call seleccionarRepresentante('$_POST[codRepresentante]') ");
$nf=$respuesta->num_rows;//cuenta el numero de filas
$reAdmin=mysqli_fetch_array($respuesta);
if ($nf==1) {
	$mostrar='si';
}
}



}
////($cn,"call listado") para llamar a un procedimiento almacenado y si es con parametros "call agregar('$_post[dni]','$_post[nombres]')"
//if(isset($_POST["dni"])) tambien se puede mas rapido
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
	    return ((key >= 65 && key <= 90) || (key >= 97 && key <= 122) || key == 32 )}*/
	    function unaLetra(e){
	    var key = window.Event ? e.which : e.keyCode
	    return (key == 97 || key == 100 || key == 117)}
</script>
<?php if ($mostrar=='si'){ ?>
<div class="editarRepresentanteModal">
	<form>
	<h1>Actualizar Datos del Representante CE</h1><br>
	<label>Codigo</label>
	<input disabled id="cod" value="<?php echo $reAdmin["codigoRe"]?>"><br>
	<label>Nombres</label>
	<input type="text" id="nombre" value="<?php echo $reAdmin["nombreRe"]?>" maxlength="30" onKeyPress="return soloLetras(event)"><br>
	<label>Apellidos</label>
	<input type="text" id="apellido" value="<?php echo $reAdmin["apellidoRe"]?>" maxlength="30" onKeyPress="return soloLetras(event)"><br>
	<label>Dni</label>
	<input type="text" id="dni" value="<?php echo $reAdmin["dniRe"]?>" maxlength="8" onKeyPress="return soloNumeros(event)"><br>
	<label>Correo</label>
	<input type="text" id="correo" value="<?php echo $reAdmin["correoRe"]?>" maxlength="50"><br>
	<label>Contraseña</label>
	<input type="email" id="pass" value="<?php echo $reAdmin["passwordRe"]?>" maxlength="50"><br>

	<?php if(isset($reAdmin["mostrarEstablecimiento"])){ ?>
	<div class="label6">
    <label id="labelCambiarLetra">Habilitar que el establecimiento se muestre al publico&nbsp;&nbsp;</label>
    <?php
    
    $mostrar=$reAdmin["mostrarEstablecimiento"];
    if ($mostrar == 's') { ?>
    <select id='mostrar'style="cursor: pointer">
    	<option value="s">SI</option>
        <option value="n">NO</option>
    </select><br>
    <?php } else{ ?>
    	<select id='mostrar' style="cursor: pointer">
    	<option value="n">NO</option>
    <option value="s">SI</option>
    </select>
    <?php } ?>
    </div>
    <?php } ?>



	<label>Estado 'a' habilitado, 'd' desabilitado</label>
	<input type="text" id="estado" value="<?php echo $reAdmin["estadoRe"]?>" maxlength="1" onKeyPress="return unaLetra(event)"><br>
	<label>Tipo 'a' admin, 'u' usuario representante</label>
	<input type="text" id="tipo" value="<?php echo $reAdmin["tipoRe"]?>" maxlength="1" onKeyPress="return unaLetra(event)"><br><br>
	<input type="button" value="Guardar" onclick="adminUpdateRepresentante('a','<?php echo $q ?>');">
	<input type="button" value="Cerrar" onclick="adminUpdateRepresentante('c','<?php echo $q ?>');">
	<?php if ($q=='rce') {?> 
	<input type="button" disabled value="Eliminar" onclick="adminUpdateRepresentante('e','<?php echo $q ?>');">
<?php	} else {?>
	<input type="button" value="Eliminar" onclick="adminUpdateRepresentante('e','<?php echo $q ?>');">
<?php } ?>
</form>
</div>
<?php } ?>

<?php if ($q == 'n'){ ?>
<div class="editarRepresentanteModal">
	<form>
	<h1>Crear Nuevo Representante</h1><br>
	<label>Nombres</label>
	<input type="text" id="nombreCrear" maxlength="30" onKeyPress="return soloLetras(event)"><br>
	<label>Apellidos</label>
	<input type="text" id="apellidoCrear" maxlength="30" onKeyPress="return soloLetras(event)"><br>
	<label>Dni</label>
	<input type="text" id="dniCrear" maxlength="8" onKeyPress="return soloNumeros(event)"><br>
	<label>Correo</label>
	<input type="text" id="correoCrear" maxlength="50"><br>
	<label>Contraseña</label>
	<input type="email" id="passCrear" maxlength="50"><br>
	<input type="button" value="Registrar" onclick="adminUpdateRepresentante('n','nu');">
	<input type="button" value="Cerrar" onclick="adminUpdateRepresentante('c','nu');">
</form>
</div>

<?php } ?>