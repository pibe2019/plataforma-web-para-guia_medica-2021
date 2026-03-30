<?php
include('../conexion.php');
$cn= Conectarse();
/*$json=file_get_contents("php://input");
$jsonDato=json_decode($json); */
/*$rsseleccionar="select doctor.latitud,doctor.longitud,doctor.especialidad,doctor.horarios,usuario.apellidos from usuario join doctor on usuario.codusuario=doctor.codusuario where usuario.estado='a' and usuario.doctor='s' "; */
$reseleccionar="select codigoEstablecimiento,nombreEstablecimiento,tipoEstablecimiento,direccionEstablecimiento,longitudEstablecimiento,latitudEstablecimiento,paginawebEstablecimiento
                ,facebookEstablecimiento,numeroDeAtencionEstablecimiento,whatssapEstablecimiento,correoInstitucionalEstablecimiento,numeroDeEmergenciaEstablecimiento
                ,licenciaDeFuncionamientoEstablecimiento,descripcionServicioEstablecimiento,codigoRe,estadoEstablecimiento
                ,mostrarEstablecimiento from establecimientodesalud where estadoEstablecimiento='a' and mostrarEstablecimiento='s'";    
                //,imagenEstablecimiento,tipoImagenEstablecimiento        
$result=mysqli_query($cn,$reseleccionar);
//$nf=$result->num_rows;//cuenta el numero de filas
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
    //$resultt['imagenEstablecimiento']=base64_encode($row['imagenEstablecimiento']);
    //$resultt['tipoImagenEstablecimiento']=$row['tipoImagenEstablecimiento'];
    
    $json2['establecimientos'][]=$resultt;
}
header('Content-type: application/json');
echo json_encode($json2);
?>