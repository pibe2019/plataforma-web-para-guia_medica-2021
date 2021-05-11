<?php 
	include('conexion.php');
    $cn= Conectarse();
    $codigoDoctor  = $_POST["codigoDoctor"];

     $sql="UPDATE DOCTOR set estadoDoctor='d' where codigoDoctor='$codigoDoctor' ";
     $result=mysqli_query($cn,$sql);
    if ($result) {
        echo 1;
    }
	?>