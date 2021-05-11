<?php
include('conexion.php');
$cn= Conectarse();
$codUsuarioRepresentante = $_POST["codUsuario"];
$sql="SELECT r.nombreRe, r.apellidoRe, r.dniRe, r.correoRe, r.passwordRe, r.idrepresentante, e.mostrarEstablecimiento FROM representante as r JOIN establecimientodesalud as e ON e.codigoUsuarioRepresentante=r.idrepresentante WHERE r.idrepresentante=$codUsuarioRepresentante and r.estadoRe='a' GROUP BY r.nombreRe, e.nombreEstablecimiento, e.mostrarEstablecimiento ";
$result=mysqli_query($cn,$sql);

//$nf=$result->num_rows;//cuenta el numero de filas
if ($result) {
	$respuesta='si';
}else $respuesta='no';
?>
<script type="text/javascript">
	$(document).ready(function () {
  $('#mostrar_contrasena').click(function () {
    if ($('#mostrar_contrasena').is(':checked')) {
      $('#passwordRe').attr('type', 'text');
    } else {
      $('#passwordRe').attr('type', 'password');
    }
  });
});
	 	function soloNumeros(e){
	    var key = window.Event ? e.which : e.keyCode
	    return (key >= 48 && key <= 57)}
	    function soloLetras(e){
	    var key = window.Event ? e.which : e.keyCode
	    return ((key >= 65 && key <= 90) || (key >= 97 && key <= 122) || key == 32 )}
	 </script>
<?php  
    while ($rslistar=mysqli_fetch_array($result)) {
?>
<div id="formularioEditarUsuarioCentrar">
	

<form class="formularioEditarUsuario"  accept-charset="utf-8">
<a>Edita tu información de usuario</a>
<div class="label1">
<label id="labelnombre">Nombre</label>
<input type="text" id="nombreRe" value="<?php echo $rslistar["nombreRe"]?>" onKeyPress="return soloLetras(event)" maxlength="30">
</div>
<div class="label2">
<label id="labelnombre">Apellido</label>
<input type="text" id="apellidoRe" value="<?php echo $rslistar["apellidoRe"]?>" onKeyPress="return soloLetras(event)" maxlength="30">
</div>
<div class="label3">
<label id="labeldni">DNI</label>
<input type="text" id="dniRe" value="<?php echo $rslistar["dniRe"]?>" onKeyPress="return soloNumeros(event)" maxlength="8">
</div>
<div class="label4">
<label id="labelcorreo">Correo</label>
<input type="email" id="correoRe" value="<?php echo $rslistar["correoRe"]?>" maxlength="50">
</div>
<div class="label5">
<label id="labelCambiarLetra">Contraseña</label>
<input type="password" id="passwordRe" value="<?php echo $rslistar["passwordRe"]?>" maxlength="50">&nbsp;&nbsp;
<label id="labelcheckbox">
<input style="cursor: pointer;" type="checkbox" id="mostrar_contrasena" title="clic para mostrar contraseña">&nbsp;Mostrar Contraseña</label>
</div>
<div class="label6">
<label id="labelCambiarLetra">Habilitar que el establecimiento se muestre al publico&nbsp;&nbsp;</label>
<?php
$mostrar=$rslistar["mostrarEstablecimiento"];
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
<?php }?>
</div>
<input type="hidden" id="idrepresentante" value="<?php echo $rslistar["idrepresentante"]?>">
<div class="label7">
<input align="center" type="button" onclick="actualizarDatosUsuario();" value="Actualizar Informacion">
<?php } ?>
</div>
</form>
</div>