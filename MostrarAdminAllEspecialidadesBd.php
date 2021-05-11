<?php 
	include('conexion.php');
    $cn= Conectarse();
    $resultEspecialidades=mysqli_query($cn,"call selectEspecialidades()");
    $cn->close();//ciera la coneccion
?>
    <script type="text/javascript">
    function soloLetras(e){
    var key = window.Event ? e.which : e.keyCode
    return ((key < 48 || key > 57) && (key < 91 || key > 95) && (key < 123 || key > 126) && (key < 33 || key > 47))}
    function unaLetra(e){
    var key = window.Event ? e.which : e.keyCode
    return (key == 97 || key == 100)}
	</script>

	<table BORDER=1 CELLSPACING=1 CELLPADDING=1 WIDTH="30%">
	<tr>
	<th WIDTH="50px">Codigo</th>
	<th WIDTH="5%">Nombre</th>
	<th>Estado</th>
	<td><button onclick="gestionarAdminEspecialidad(0,0,0,'ag');">Add+</button></td>
	<td><button onclick="gestionarAdminEspecialidad(0,0,0,'c');">Cerrar</button></td>
	</tr>
</table>
<div id="mostraEspecialidades"><!--class="bodyModalGestionarDoctor" referencia, pero tiene  q ser un name diferente  -->
<table BORDER=1 CELLSPACING=1 CELLPADDING=1 WIDTH="30%">
	
	<?php while ($especialidades=mysqli_fetch_array($resultEspecialidades))  {  ?>
	<tr>
		<td><input disabled value="<?php echo $especialidades['codigoEspecialidad'] ?>"></td>
		<td><input disabled type="text" value="<?php echo $especialidades['nombreEspecialidad'] ?>"></td>
		<td><input disabled type="text" value="<?php echo $especialidades['estadoEspecialidad'] ?>"></td>
		<td><input type="button" onclick="gestionarAdminEspecialidad(<?php echo $especialidades['codigoEspecialidad'] ?>,0,0,'m');" value="Modificar">
		    <input type="button" onclick="gestionarAdminEspecialidad(<?php echo $especialidades['codigoEspecialidad'] ?>,0,0,'e');" value="Eliminar"></td>
	</tr>
<?php } ?>
</table>
</div>
