<?php 
	include('conexion.php');
    $cn= Conectarse();
    $codigoDoctor  = $_POST["codigoDoctor"];
    /*print_r($_POST);
    exit();*/

    $sql="SELECT d.codigoDoctor, d.nombreDoctor, d.apellidoDoctor, d.rneDoctor, d.numColegiaturaDoctor, d.descripcionTipoAtencionDoctor, d.precioAtencionDoctor, d.facebookDoctor,d.instagramDoctor,d.telefonoDoctor, d.estadoDoctor, d.codigoEspecialidad, d.codigoEstablecimiento, e.nombreEspecialidad, e.codigoEspecialidad from doctor as d INNER JOIN especialidades as e on d.codigoEspecialidad=e.codigoEspecialidad where d.codigoDoctor='$codigoDoctor' and d.estadoDoctor='a' ";
    $result=mysqli_query($cn,$sql);
    $nf=$result->num_rows;//cuenta el numero de filas
    $datosDoc = mysqli_fetch_array($result);
    if ($nf==1) {
        echo json_encode($datosDoc,JSON_UNESCAPED_UNICODE);
    exit();
    }else {echo 0;}
    
	?>