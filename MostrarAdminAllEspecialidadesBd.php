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

	<div id="contenedorAdminEspecialidadesStyle">
	<table BORDER=1>
		<caption>tabla de especialidades medicas</caption>
	<tr>
	<th scope="col" >Cod.</th>
	<th scope="col" >Especialidades</th>
	<th scope="col" >Est.</th>
	<td WIDTH="39px"><button onclick="gestionarAdminEspecialidad(0,0,0,'ag');">Add+</button></td>
	<td WIDTH="45px"><button onclick="gestionarAdminEspecialidad(0,0,0,'c');">Cerrar</button></td>
	</tr>
	<?php while ($especialidades=mysqli_fetch_array($resultEspecialidades))  {  ?>
	<tr>
		<td ><?php echo $especialidades['codigoEspecialidad'] ?></td>
		<td ><?php echo $especialidades['nombreEspecialidad'] ?></td>
		<td ><?php echo $especialidades['estadoEspecialidad'] ?></td>
		<td><input type="button" onclick="gestionarAdminEspecialidad(<?php echo $especialidades['codigoEspecialidad'] ?>,0,0,'m');" value="Modificar">
		    <input type="button" onclick="gestionarAdminEspecialidad(<?php echo $especialidades['codigoEspecialidad'] ?>,0,0,'e');" value="Eliminar"></td>
	</tr>
<?php } ?>
</table>
<div id="mostraEspecialidades"><!--class="bodyModalGestionarDoctor" referencia, pero tiene  q ser un name diferente  -->
<!--<table BORDER=1 WIDTH="56%">
	<caption>contenido</caption>
	<?php while ($especialidades=mysqli_fetch_array($resultEspecialidades))  {  ?>
	<tr>
		<td MIN-WIDTH="60px"><?php echo $especialidades['codigoEspecialidad'] ?></td>
		<td WIDTH="60%"><?php echo $especialidades['nombreEspecialidad'] ?></td>
		<td MIN-WIDTH="58px"><?php echo $especialidades['estadoEspecialidad'] ?></td>
		<td><input type="button" onclick="gestionarAdminEspecialidad(<?php echo $especialidades['codigoEspecialidad'] ?>,0,0,'m');" value="Modificar">
		    <input type="button" onclick="gestionarAdminEspecialidad(<?php echo $especialidades['codigoEspecialidad'] ?>,0,0,'e');" value="Eliminar"></td>
	</tr>
<?php } ?>
</table>-->
</div>
</div>
