<?php 
	include('conexion.php');
    $cn= Conectarse();
    $codigoEstablecimiento  = $_POST["codigoEstablecimiento"];
   

    if(isset($_POST["checkboxx"])){
         $checkbox = $_POST["checkboxx"];
        foreach ($checkbox as $key => $value) {
        //echo "llave :",$key,"valor :",$value;
        $sql="INSERT INTO establecimientodesaludespecialidades set codigoEspecialidad='$value', codigoEstablecimiento='$codigoEstablecimiento' ";
        $result=mysqli_query($cn,$sql);
       } 
    }
	?>