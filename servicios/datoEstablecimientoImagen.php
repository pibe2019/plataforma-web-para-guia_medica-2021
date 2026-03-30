<?php
include('../conexion.php');
$cn= Conectarse();
$json=file_get_contents("php://input");
$jsonDato1=json_decode($json); 
$d=1;
$sql="SELECT imagenEstablecimiento,tipoImagenEstablecimiento from establecimientodesalud where codigoEstablecimiento='".$jsonDato1->{'codEstablecimiento'}."' ";
//$result=mysqli_query($cn,"call selectEspecialidadEstablecimiento($d)");
$result=mysqli_query($cn,$sql);
$nf=$result->num_rows;//cuenta el numero de filas
//echo json_encode($nf);
/*if($nf>0){
}*/
while ($row =mysqli_fetch_array($result)) {
    $resultt['imagenEstablecimiento']=base64_encode($row['imagenEstablecimiento']);
    $resultt['tipoImagenEstablecimiento']=$row['tipoImagenEstablecimiento'];
    $json2['imagenDeEstablecimiento'][]=$resultt;
}
header('Content-type: application/json');
echo json_encode($json2);
?>