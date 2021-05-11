<?php 
//bota e:elimiar , a: actualizar, ag:agregar
	include('conexion.php');
    $cn= Conectarse();
    $verificarM='no';
    //echo $_POST["accion"];
   //if(isset($_POST["codRepresentante"]))
    if ($_POST["accion"] =='m') {//bota  a: actualizar o modificar
    	//echo '/entro a actualizar';
    	//echo '/codigo especialidd:',$_POST["codEspecialidad"];
    	$result=mysqli_query($cn,"call selectEspecialiddXCodigo('$_POST[codEspecialidad]')");
    	//$fa=$cn->affected_rows;//filas afectadas
    	$nf=$result->num_rows;//cuenta el numero de filas
    	//echo '/',$fa;
    	$cn->next_result();
        if ($nf==1) $verificarM='si';
       // echo '/',$verificarM;
    }
    if ($_POST["accion"] =='e') {//bota e:elimiar
    	//echo '/entro a eliminar';
    	$result=mysqli_query($cn,"call deletEspecialidad('$_POST[codEspecialidad]')");
    	$fa=$cn->affected_rows;//filas afectadas
    	$cn->next_result();
    	if ($fa==1) echo 1;
    	if ($fa==0) echo 2; //no se pudo eliminar
    }
    $cn->close();//ciera la coneccion
?>
<?php if ($verificarM == 'si')
 while ($info=mysqli_fetch_array($result)) {?>
	<div class="modelEditarEspecialidadAddUpdate">
	<table>
		<tr>
		  <th>nombre</th>
		</tr>
		<tr><input type="hidden" id="codEspecialidad" value="<?php echo $_POST['codEspecialidad'] ?>">
			<td><input type="text" id="nombreUpdate" onKeyPress="return soloLetras(event)" value="<?php echo $info['nombreEspecialidad'] ?>" maxlength="30"></td>
			<td><input type="text" id="estadoUpdate" onKeyPress="return unaLetra(event)" value="<?php echo $info['estadoEspecialidad'] ?>" maxlength="1"></td>
		</tr>
		<tr>
			<td colspan="2" align="center">
				<input type="button" onclick="updateAddAdminEspecialidad('ac');" value="Actualizar">
			    <input type="button" onclick="updateAddAdminEspecialidad('c');" value="Cerrar">
			</td>
		</tr>
	</table>
	</div>

<?php } ?>
<?php if ($_POST["accion"] =='ag'){ $estado='a'?>
	<div class="modelEditarEspecialidadAddUpdate">
	<table>
		<tr>
		  <th>nombre</th>
		</tr>
		<tr><input type="hidden" id="estadoUpdate" value="<?php echo $estado ?>">
			<td><input type="text" onKeyPress="return soloLetras(event)" id="nombreUpdate"></td>
			<td><input type="button" onclick="updateAddAdminEspecialidad('ag');" value="Agregar"></td>
			<td><input type="button" onclick="updateAddAdminEspecialidad('c');" value="Cerrar"></td>
		</tr>
	</table>
	</div>

<?php } ?>

