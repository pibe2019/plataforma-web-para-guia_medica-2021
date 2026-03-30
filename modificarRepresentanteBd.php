<?php
include('conexion.php');
$cn= conectarse();
$accion = $_POST["accion"];
if(isset($_POST["correo"])){
$respuestaDni=mysqli_query($cn,"call verificarDniRepresentante('$_POST[codRepresentante]','$_POST[dni]') ");
$nfdni=$respuestaDni->num_rows;
$cn->next_result();//para q no aya problemas en la ejecucion de 2 o mas procedimientos almacenados
//
$respuestaCorreo=mysqli_query($cn,"call verificarCorreoRepresentante('$_POST[codRepresentante]','$_POST[correo]') ");
$nf=$respuestaCorreo->num_rows;
$cn->next_result();//para q no aya problemas en la ejecucion de 2 o mas procedimientos almacenados
}
//$respuestaCorreo->close();//si se utilisa la misma variable en los llamados a la Bd
if ($accion == 'e') {//eliminar
	$respuesta=mysqli_query($cn,"call eliminarRepresentante('$_POST[codRepresentante]') ");
	$result= 1;
	echo $result;
}
if ($accion == 'a') {//actualizar
	if ($nfdni==0) {//dni valido	
	if ($nf==0) {//correo valido
		if($_POST["condicion"]=="rce"){
	$respuesta=mysqli_query($cn,"call updateRepresentante('$_POST[codRepresentante]',
		                                                  '$_POST[nombre]',
		                                                  '$_POST[apellido]',
		                                                  '$_POST[dni]',
		                                                  '$_POST[correo]',
		                                                  '$_POST[pass]',
		                                                  '$_POST[estado]',
		                                                  '$_POST[tipo]',
		                                                  '$_POST[mostrarEstable]')");
}else{
	$respuesta=mysqli_query($cn,"call updateRepresentanteSinEstableci('$_POST[codRepresentante]',
		                                                  '$_POST[nombre]',
		                                                  '$_POST[apellido]',
		                                                  '$_POST[dni]',
		                                                  '$_POST[correo]',
		                                                  '$_POST[pass]',
		                                                  '$_POST[estado]',
		                                                  '$_POST[tipo]')");
}
	$result= 2;
	$fa=$cn->affected_rows;//filas afectadas
	//echo $fa;
	if ($fa==1) echo $result;//si actualizo
     else if ($fa==0) echo 0;//no actualizo
         else echo 3;//problemas con la bd
       //  $respuesta->close();//en el caso de q se siga usando la variable como respuesta a mas llamados a la Bd
         $cn->next_result();//se recetea para la ejecucion del siguiente procedimiento almacenado
     }else echo 4;//correo ay existe con otro representante
 }else echo 6;//dni existe con otro representante
}
if ($accion == 'n') {//nuevo registro
	if ($nfdni==0) {//dni valido
	if ($nf==0){//correo valido
	$respuesta=mysqli_query($cn,"call nuevoRepresentante( '$_POST[nombre]',
		                                                  '$_POST[apellido]',
		                                                  '$_POST[dni]',
		                                                  '$_POST[correo]',
		                                                  '$_POST[pass]')");
	$result= 5;
	$fa=$cn->affected_rows;//filas afectadas
	if ($fa==1) echo $result;//si registro nuevo representante
	else echo 3;//problemas con la bd
	$cn->next_result();//se recetea para la ejecucion del siguiente procedimiento almacenado
  }else echo 4;//correo ay existe con otro representante
}else echo 6;//dni existe con otro representante
}
//$nf=$respuesta->num_rows;//cuenta el numero de filas de un select
//$nfa=mysqli_affected_rows($cn); filas afectadas en la ultima consulta
//$reAdmin=mysqli_fetch_array($respuesta);
$cn->close();//ciera la coneccion
?>