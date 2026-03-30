<?php
include('../conexion.php');
$cn= Conectarse();
$json=file_get_contents("php://input");
$jsonDato=json_decode($json); 
$d=19;
//".$jsonDato->{'codEspecialidd'}."

$reseleccionar="SELECT est.codigoEstablecimiento,est.nombreEstablecimiento,est.tipoEstablecimiento, est.direccionEstablecimiento,est.longitudEstablecimiento,est.latitudEstablecimiento,est.paginawebEstablecimiento ,est.facebookEstablecimiento,est.numeroDeAtencionEstablecimiento,est.whatssapEstablecimiento,est.correoInstitucionalEstablecimiento, est.numeroDeEmergenciaEstablecimiento,est.licenciaDeFuncionamientoEstablecimiento,est.descripcionServicioEstablecimiento, est.codigoRe,est.estadoEstablecimiento,est.mostrarEstablecimiento FROM establecimientodesalud AS est JOIN establecimientodesaludespecialidades as ese ON est.codigoEstablecimiento=ese.codigoEstablecimiento WHERE ese.codigoEspecialidad='".$jsonDato->{'codEspecialidd'}."' and est.estadoEstablecimiento='a' and est.mostrarEstablecimiento='s'";
//,est.imagenEstablecimiento,est.tipoImagenEstablecimiento
$result=mysqli_query($cn,$reseleccionar);
$nf=$result->num_rows;//cuenta el numero de filas
//echo json_encode($nf);

$json1=array();
if($nf==0){
	
	array_push($json1,array('codigoEstablecimiento'=>'0'),array('nombreEstablecimiento'=>'a'),array('tipoEstablecimiento'=>'a'),array('direccionEstablecimiento'=>'a'),array('longitudEstablecimiento'=>'0.0'),array('latitudEstablecimiento'=>'0.0'),array('paginawebEstablecimiento'=>'a'),array('facebookEstablecimiento'=>'a'),array('numeroDeAtencionEstablecimiento'=>'a'),array('whatssapEstablecimiento'=>'a'),array('correoInstitucionalEstablecimiento'=>'a'),array('numeroDeEmergenciaEstablecimiento'=>'a'),array('licenciaDeFuncionamientoEstablecimiento'=>'a'),array('descripcionServicioEstablecimiento'=>'a'),array('codigoUsuarioRepresentante'=>'0'),array('estadoEstablecimiento'=>'a'),array('mostrarEstablecimiento'=>'a'));
    //,array('imagenEstablecimiento'=>'a'),array('tipoImagenEstablecimiento'=>'a')
	$json2['establecimientosxespecialidd']=$json1;
	//echo json_encode($json2);
}else{
	
	while ($row =mysqli_fetch_array($result)) {
	$resultt['codigoEstablecimiento']=$row['codigoEstablecimiento'];
    $resultt['nombreEstablecimiento']=$row['nombreEstablecimiento'];
    $resultt['tipoEstablecimiento']=$row['tipoEstablecimiento'];
    $resultt['direccionEstablecimiento']=$row['direccionEstablecimiento'];
    $resultt['longitudEstablecimiento']=$row['longitudEstablecimiento'];
    $resultt['latitudEstablecimiento']=$row['latitudEstablecimiento'];
    $resultt['paginawebEstablecimiento']=$row['paginawebEstablecimiento'];
    $resultt['facebookEstablecimiento']=$row['facebookEstablecimiento'];
    $resultt['numeroDeAtencionEstablecimiento']=$row['numeroDeAtencionEstablecimiento'];
    $resultt['whatssapEstablecimiento']=$row['whatssapEstablecimiento'];
    $resultt['correoInstitucionalEstablecimiento']=$row['correoInstitucionalEstablecimiento'];
    $resultt['numeroDeEmergenciaEstablecimiento']=$row['numeroDeEmergenciaEstablecimiento'];
    $resultt['licenciaDeFuncionamientoEstablecimiento']=$row['licenciaDeFuncionamientoEstablecimiento'];
    $resultt['descripcionServicioEstablecimiento']=$row['descripcionServicioEstablecimiento'];
    $resultt['codigoUsuarioRepresentante']=$row['codigoRe'];
    $resultt['estadoEstablecimiento']=$row['estadoEstablecimiento'];
    $resultt['mostrarEstablecimiento']=$row['mostrarEstablecimiento'];
    /*$resultt['imagenEstablecimiento']=base64_encode($row['imagenEstablecimiento']);
    $resultt['tipoImagenEstablecimiento']=$row['tipoImagenEstablecimiento'];*/
    
    $json2['establecimientosxespecialidd'][]=$resultt;
   // echo json_encode($json2);
}
//echo json_encode($json2['establecimientosxespecialidd']);
}
/*
	while ($row =mysqli_fetch_array($result)) {
    $json2['establecimientosxespecialidd'][]=$row;
}
*/
header('Content-type: application/json');
echo json_encode($json2);
//echo json_encode($json2);

?>