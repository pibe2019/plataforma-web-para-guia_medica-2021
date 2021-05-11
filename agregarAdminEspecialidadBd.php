<?php
SESSION_START(); 
	include('conexion.php');
    $cn= Conectarse();
if (isset($_POST["checkbox"])) {
    $checkbox = $_POST["checkbox"];
    foreach ($checkbox as $key => $value) {
        $especialidad=mysqli_query($cn,"call insertEspecialidadesEstablecimiento('$value','$_SESSION[codEstablecimientoAdmin]')");
        //echo "llave :",$key,"valor :",$value;
    	//$sql="INSERT INTO establecimientodesaludespecialidades set codigoEspecialidad='$value', codigoEstablecimiento='$codigoEstablecimiento' ";
        //$result=mysqli_query($cn,$sql);
       }  
       $fa=$cn->affected_rows;//filas afectadas
       echo $fa;
}
$cn->close();//ciera la coneccion
	?>