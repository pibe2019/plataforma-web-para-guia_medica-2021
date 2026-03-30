<?php
include('../conexion.php');
$cn= Conectarse();

$reseleccionar=mysqli_query($cn,"call selectEspecialidadesRegistradasEnEstablecimientos()");

/*$reseleccionar="SELECT DISTINCT e.nombreEspecialidad, e.codigoEspecialidad from especialidades as e 
JOIN doctor as d ON e.codigoEspecialidad=d.codigoEspecialidad 
JOIN establecimientodesalud as est ON est.codigoEstablecimiento=d.codigoEstablecimiento 
WHERE d.estadoDoctor='a' AND d.mostrarDoctor='s' AND e.estadoEspecialidad='a' 
AND est.estadoEstablecimiento='a' AND est.mostrarEstablecimiento='s' ";*/
//$result=mysqli_query($cn,$reseleccionar);
$nf=$reseleccionar->num_rows;//cuenta el numero de filas
//echo json_encode($nf);
/*if($nf>0){
}*/
while ($row =mysqli_fetch_array($reseleccionar)) {
    $json2['especialidades'][]=$row;
}
header('Content-type: application/json');
echo json_encode($json2);

?>