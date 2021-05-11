<?php
include('conexion.php');
$cn= Conectarse();
$nombre =$_POST["nombre"];
$apellido =$_POST["apellido"];
$dni =$_POST["dni"];
$email =$_POST["email"];
$password =$_POST["password"];

$sql="insert into representante(nombreRe, apellidoRe, dniRe, correoRe, passwordRe) values('$nombre','$apellido','$dni','$email','$password')";

//$sql1="select * from representante where correoRe='$email'";
//$result1=$cn->query($sql1);

//$cantidad=mysqli_num_rows($result1);
//if ($cantidad===0) {
	$result=mysqli_query($cn,$sql); 
	if ($result) echo 1;
	   else echo 0;
	//se ah registrado correctament5e  
 //}//else{ echo '<script type="text/javascript">',
             // 'alert("correoW ya a sifddo registrado")',
              //'</script>';	
//}
?>
