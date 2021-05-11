<?php 
	include('conexion.php');
    $cn= Conectarse();
    $codigoUsuarioRepresentante = $_POST["codigo"];
    
    $nombre = $_POST["nombre"];
    $tipo = $_POST["tipo"];
    $direccion = $_POST["direccion"];
    $longitud = $_POST["longitud"];
    $latitud = $_POST["latitud"];
    $direccionWeb = $_POST["direccionWeb"];
    $fb = $_POST["fb"];
    $numeroAtencion = $_POST["numeroAtencion"];
    $whatssap = $_POST["whatssap"];
    $email = $_POST["email"];
    $numeroEmergencia = $_POST["numeroEmergencia"];
    $licenciaFuncionamiento = $_POST["licenciaFuncionamiento"];
    $descripcionServicios = $_POST["descripcionServicios"];
    $sql="UPDATE establecimientodesalud set nombreEstablecimiento='$nombre', tipoEstablecimiento='$tipo', direccionEstablecimiento='$direccion', longitudEstablecimiento='$longitud', latitudEstablecimiento='$latitud', paginawebEstablecimiento='$direccionWeb', facebookEstablecimiento='$fb', numeroDeAtencionEstablecimiento='$numeroAtencion', whatssapEstablecimiento='$whatssap', correoInstitucionalEstablecimiento='$email', numeroDeEmergenciaEstablecimiento='$numeroEmergencia', licenciaDeFuncionamientoEstablecimiento='$licenciaFuncionamiento', descripcionServicioEstablecimiento='$descripcionServicios' where codigoUsuarioRepresentante='$codigoUsuarioRepresentante' ";

    $codEstablecimiento = $_POST["codEstablecimiento"];
    $sqlverificarCorreo="select * from establecimientodesalud where correoInstitucionalEstablecimiento='$email' and codigoEstablecimiento <> $codEstablecimiento and estadoEstablecimiento='a' ";
    $resultVerificacion=mysqli_query($cn,$sqlverificarCorreo);
    $nf=$resultVerificacion->num_rows;//cuenta el numero de filas
    if ($nf==0) {
       //echo 1;
         $result=mysqli_query($cn,$sql);
         if ($result) echo 'se actualizo con exito';
            else echo 'Error, comuniquese con el administrador';
      }else echo 'correo ya esta registrado en otro establecimiento, no se puedo registrar';

	?>
