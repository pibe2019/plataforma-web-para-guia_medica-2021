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
    	$codEspecialidad=$_POST["codEspecialidad"];
    	$spl="SELECT codigoDoctor from doctor where codigoEspecialidad='$codEspecialidad' ";
    	$resultExisDoc=mysqli_query($cn,$spl);
    	$nf=$resultExisDoc->num_rows;//cuenta el numero de filas
    	if ($nf<1){
    	$result=mysqli_query($cn,"call deletEspecialidad('$_POST[codEspecialidad]')");
    	$fa=$cn->affected_rows;//filas afectadas
    	$cn->next_result();
    	if ($fa==1) echo 1;
    	if ($fa==0) echo 2; //no se pudo eliminar
    }else echo 5;
    }
    $cn->close();//ciera la coneccion
?>
<?php if ($verificarM == 'si')
 while ($info=mysqli_fetch_array($result)) {?>
	<div class="modelEditarEspecialidadAddUpdate">
	<h3>Modificar Especialidad</h3>
	    
	    <div><br>
	        <label>nombre
	        <input type="hidden" id="codEspecialidad" value="<?php echo $_POST['codEspecialidad'] ?>">
		    <input type="text" id="nombreUpdate" onKeyPress="return soloLetras(event)" value="<?php echo $info['nombreEspecialidad'] ?>" maxlength="49">
		    </label><br>
		    <label>estado
			<input type="text" id="estadoUpdate" onKeyPress="return unaLetra(event)" value="<?php echo $info['estadoEspecialidad'] ?>" maxlength="1">
	        </label><br>
	            <input type="button" onclick="updateAddAdminEspecialidad('ac');" value="Actualizar">
			    <input type="button" onclick="updateAddAdminEspecialidad('c');" value="Cerrar">
	    </div>
	</div>

<?php } ?>
<?php if ($_POST["accion"] =='ag'){ $estado='a'?>
	<div class="modelEditarEspecialidadAddUpdate">

		<h3>Agregar Nueva Especialidad</h3><br>
		<br>
		<div>
			<label>nombre
				<input type="hidden" id="estadoUpdate" value="<?php echo $estado ?>">
		        <input type="text" onKeyPress="return soloLetras(event)" id="nombreUpdate">
			</label><br>
			<input type="button" onclick="updateAddAdminEspecialidad('ag');" value="Agregar">
			<input type="button" onclick="updateAddAdminEspecialidad('c');" value="Cerrar">

		</div>
		

	</div>

<?php } ?>

