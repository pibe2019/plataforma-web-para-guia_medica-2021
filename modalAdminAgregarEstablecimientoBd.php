<?php
include('conexion.php');
$cn= conectarse();
if (isset($_POST["codRepresentante"])) {
$respuesta=mysqli_query($cn,"call insertEstablecimientoSalud('$_POST[codRepresentante]',
	                                                         '$_POST[nombre]',
	                                                         '$_POST[tipo]',
	                                                         '$_POST[direccion]',
	                                                         '$_POST[longitud]',
	                                                         '$_POST[latitud]',
	                                                         '$_POST[direccionWeb]',
	                                                         '$_POST[fb]',
	                                                         '$_POST[numeroAtencion]',
	                                                         '$_POST[whatssap]',
	                                                         '$_POST[email]',
	                                                         '$_POST[numeroEmergencia]',
	                                                         '$_POST[licenciaFuncionamiento]',
	                                                         '$_POST[descripcionServicios]') ");
//$nf=$respuesta->num_rows;numero de filas devuetas
//$cn->next_result();//para q no aya problemas en la ejecucion de 2 o mas procedimientos almacenados
$fa=$cn->affected_rows;//filas afectadas
if ($fa==1)	echo 1;
   else echo 0;
}
if (isset($_POST["actualizar"])) {
	$respuesta=mysqli_query($cn,"call updateEstablecimientoSalud('$_POST[codEstablecimiento]',
	                                                         '$_POST[nombre]',
	                                                         '$_POST[tipo]',
	                                                         '$_POST[direccion]',
	                                                         '$_POST[longitud]',
	                                                         '$_POST[latitud]',
	                                                         '$_POST[direccionWeb]',
	                                                         '$_POST[fb]',
	                                                         '$_POST[numeroAtencion]',
	                                                         '$_POST[whatssap]',
	                                                         '$_POST[email]',
	                                                         '$_POST[numeroEmergencia]',
	                                                         '$_POST[licenciaFuncionamiento]',
	                                                         '$_POST[descripcionServicios]',
	                                                         '$_POST[estado]',
	                                                         '$_POST[mostrarEstable]') ");
	$fa=$cn->affected_rows;//filas afectadas
	if ($fa==1)	echo 1;
	else if ($fa==0) echo 0;
	     else echo 10;
	$cn->next_result();
}
if (isset($_POST["eliminar"])) {
	$respuesta=mysqli_query($cn,"call deletEstablecimientoSalud('$_POST[codEstablecimiento]')");
	$fa=$cn->affected_rows;//filas afectadas
	if ($fa>=1)	echo 1;
	if ($fa==0) echo 0;
}
$cn->close();//ciera la coneccion
?>