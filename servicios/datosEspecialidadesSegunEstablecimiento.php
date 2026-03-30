<?php
include('../conexion.php');
$cn= Conectarse();
$json=file_get_contents("php://input");
$jsonDato=json_decode($json); 
$d=1;
$result=mysqli_query($cn,"call selectEspecialidadEstablecimiento('".$jsonDato->{'codEstablecimiento'}."')");
//$result=mysqli_query($cn,"call selectEspecialidadEstablecimiento($d)");
$nf=$result->num_rows;//cuenta el numero de filas
//echo json_encode($nf);
/*if($nf>0){
}*/
while ($row =mysqli_fetch_array($result)) {
    $json2['especialidadPorEstablecimiento'][]=$row;
}
header('Content-type: application/json');
echo json_encode($json2);
?>