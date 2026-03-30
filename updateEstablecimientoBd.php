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

        if(isset($_FILES['file'])){
        //Funciones optimizar imagenes
        //Ruta de la carpeta donde se guardarán las imagenes
        $patch='imagenes';
       //Parámetros optimización, resolución máxima permitida
       $max_ancho = 980;
       $max_alto = 700;
       $tipoImagen=$_FILES['file']['type'];

       if($_FILES['file']['type']=='image/png' || $_FILES['file']['type']=='image/jpeg' || $_FILES['file']['type']=='image/gif'){
$medidasimagen= getimagesize($_FILES['file']['tmp_name']);
//Si las imagenes tienen una resolución y un peso aceptable se suben tal cual
    if($medidasimagen[0] < 1280 && $_FILES['file']['size'] < 700000){
   // $nombrearchivo=$_FILES['file']['name'];
   // move_uploaded_file($_FILES['file']['tmp_name'], $patch.'/'.$nombrearchivo); 
   $fileImagen = addslashes(file_get_contents($_FILES['file']['tmp_name']));  
}
//Si no, se generan nuevas imagenes optimizadas
else {
$nombrearchivo=$_FILES['file']['name'];
//Redimensionar
$rtOriginal=$_FILES['file']['tmp_name'];
if($_FILES['file']['type']=='image/jpeg'){
$original = imagecreatefromjpeg($rtOriginal);
}
else if($_FILES['file']['type']=='image/png'){
$original = imagecreatefrompng($rtOriginal);
}
else if($_FILES['file']['type']=='image/gif'){
$original = imagecreatefromgif($rtOriginal);
}
list($ancho,$alto)=getimagesize($rtOriginal);

$x_ratio = $max_ancho / $ancho;
$y_ratio = $max_alto / $alto;
if( ($ancho <= $max_ancho) && ($alto <= $max_alto) ){
    $ancho_final = $ancho;
    $alto_final = $alto;
}
elseif (($x_ratio * $alto) < $max_alto){
    $alto_final = ceil($x_ratio * $alto);
    $ancho_final = $max_ancho;
}
else{
    $ancho_final = ceil($y_ratio * $ancho);
    $alto_final = $max_alto;
}
$lienzo=imagecreatetruecolor($ancho_final,$alto_final); 
imagecopyresampled($lienzo,$original,0,0,0,0,$ancho_final, $alto_final,$ancho,$alto);
//imagedestroy($original);
$cal=8;

if($_FILES['file']['type']=='image/jpeg'){
imagejpeg($lienzo,$_FILES['file']['tmp_name']);
    //$tamano = $_FILES['file']['size'];
    //$tamanoo = $_FILES['file']['type'];
    //echo 'tamano jpeg :'.$tamano.'type : '.$tamanoo;

    $fileImagen = addslashes(file_get_contents($_FILES['file']['tmp_name']));
    /*$exif = exif_read_data($_FILES['file']['tmp_name'], 'IFD0');
echo $exif===false ? "No se encontró información de cabecera.<br />\n" : "La imagen contiene cabeceras<br />\n";*/
 /*   $image =imagecreatefromstring(file_get_contents($_FILES['file']['tmp_name']));
    $exif=exif_read_data($_FILES['file']['tmp_name']);
    if(!empty($exif['Orientation'])){
        switch($exif['Orientation']){
            case 8:
            $image=imagerotate($image, 90, 0);
            imagejpeg($image,$_FILES['file']['name']);
            //$fileImagen=addslashes(file_get_contents($image));
            break;
            case 3:
            $image = imagerotate($image,180,0);
            imagejpeg($image,$_FILES['file']['name']);
            //$fileImagen=addslashes(file_get_contents($image));
            break;
            case 6:
            $image = imagerotate($image,-90,0);
            imagejpeg($image,$_FILES['file']['name']);
            //$fileImagen=addslashes(file_get_contents($image));
            break;
        }
        //$fileImagen = addslashes(file_get_contents($_FILES['file']['tmp_name']));
    }*/
}
else if($_FILES['file']['type']=='image/png'){
imagepng($lienzo,$_FILES['file']['tmp_name']);
    //$fileImagen = addslashes(file_get_contents($_FILES['file']['tmp_name']));
$fileImagen =addslashes(file_get_contents($_FILES['file']['tmp_name']));
    /*$exif=exif_read_data($_FILES['file']['tmp_name']);
    if(!empty($exif['Orientation'])){
        switch($exif['Orientation']){
            case 8:
            $image=imagerotate($image, 90, 0);
            $fileImagen=$image;
            break;
            case 3:
            $image = imagerotate($image,180,0);
            $fileImagen=$image;
            break;
            case 6:
            $image = imagerotate($image,-90,0);
            $fileImagen=$image;
            break;
        }
    }*/
}
else if($_FILES['file']['type']=='image/gif'){
imagegif($lienzo,$_FILES['file']['tmp_name']);
    // $tamano = $_FILES['file']['size'];
     //$tamanoo = $_FILES['file']['type'];
     //echo 'tamano jpg :'.$tamano.'type : '.$tamanoo;
     //$fileImagen = addslashes(file_get_contents($_FILES['file']['tmp_name']));
$fileImagen =addslashes(file_get_contents($_FILES['file']['tmp_name']));
    /*$exif=exif_read_data($_FILES['file']['tmp_name']);
    if(!empty($exif['Orientation'])){
        switch($exif['Orientation']){
            case 8:
            $image=imagerotate($image, 90, 0);
            $fileImagen=$image;
            break;
            case 3:
            $image = imagerotate($image,180,0);
            $fileImagen=$image;
            break;
            case 6:
            $image = imagerotate($image,-90,0);
            $fileImagen=$image;
            break;
        }
    }*/
}
}
    }
    else echo 'fichero no soportado';
    }


try{}catch(Exception $e){}
if(isset($_FILES['file'])){
    $sql="UPDATE establecimientodesalud set nombreEstablecimiento='$nombre', tipoEstablecimiento='$tipo', direccionEstablecimiento='$direccion', longitudEstablecimiento='$longitud', latitudEstablecimiento='$latitud', paginawebEstablecimiento='$direccionWeb', facebookEstablecimiento='$fb', numeroDeAtencionEstablecimiento='$numeroAtencion', whatssapEstablecimiento='$whatssap', correoInstitucionalEstablecimiento='$email', numeroDeEmergenciaEstablecimiento='$numeroEmergencia', licenciaDeFuncionamientoEstablecimiento='$licenciaFuncionamiento', descripcionServicioEstablecimiento='$descripcionServicios', imagenEstablecimiento='$fileImagen', tipoImagenEstablecimiento='$tipoImagen' where codigoRe='$codigoUsuarioRepresentante' ";
}else{
    $sql="UPDATE establecimientodesalud set nombreEstablecimiento='$nombre', tipoEstablecimiento='$tipo', direccionEstablecimiento='$direccion', longitudEstablecimiento='$longitud', latitudEstablecimiento='$latitud', paginawebEstablecimiento='$direccionWeb', facebookEstablecimiento='$fb', numeroDeAtencionEstablecimiento='$numeroAtencion', whatssapEstablecimiento='$whatssap', correoInstitucionalEstablecimiento='$email', numeroDeEmergenciaEstablecimiento='$numeroEmergencia', licenciaDeFuncionamientoEstablecimiento='$licenciaFuncionamiento', descripcionServicioEstablecimiento='$descripcionServicios' where codigoRe='$codigoUsuarioRepresentante' ";
}
    $codEstablecimiento = $_POST["codEstablecimiento"];
    $sqlverificarCorreo="select * from establecimientodesalud where correoInstitucionalEstablecimiento='$email' and codigoEstablecimiento <> $codEstablecimiento and estadoEstablecimiento='a' ";
    if($_POST["email"] == '') {
        $nf=0;    
    }else {
        $resultVerificacion=mysqli_query($cn,$sqlverificarCorreo);
        $nf=$resultVerificacion->num_rows;//cuenta el numero de filas
    }
    
    if ($nf==0) {
       //echo 1;
         $result=mysqli_query($cn,$sql);
         if ($result) echo 1;
            else echo 2;
      }else echo 3;

	?>
