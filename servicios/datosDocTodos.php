<?php
include('../conexion.php');
$cn= Conectarse();
/*
$reseleccionar="SELECT es.codigoEstablecimiento,es.nombreEstablecimiento,
es.longitudEstablecimiento,es.latitudEstablecimiento,d.codigoDoctor,
d.nombreDoctor,d.apellidoDoctor,d.rneDoctor,e.nombreEspecialidad,d.numColegiaturaDoctor,
d.descripcionTipoAtencionDoctor,d.precioAtencionDoctor,d.facebookDoctor,d.instagramDoctor,
d.telefonoDoctor FROM doctor AS d 
JOIN establecimientodesalud as es ON es.codigoEstablecimiento=d.codigoEstablecimiento
JOIN especialidades as e ON e.codigoEspecialidad=d.codigoEspecialidad
WHERE d.estadoDoctor='a' and d.mostrarDoctor='s'and es.estadoEstablecimiento='a' 
AND es.mostrarEstablecimiento='s'";
$result=mysqli_query($cn,$reseleccionar);*/
$result=mysqli_query($cn,"call allDoctores()");


$nf=$result->num_rows;//cuenta el numero de filas
//echo json_encode($nf);
/*if($nf>0){
}*/
while ($row =mysqli_fetch_array($result)) {
    $json2['allDoctores'][]=$row;
}
header('Content-type: application/json');
echo json_encode($json2);

?>