<?php
include('conexion.php');
$cn= conectarse();

if(isset($_FILES['filer'])){
        //Funciones optimizar imagenes
        //Ruta de la carpeta donde se guardarán las imagenes
        $patch='imagenes';
       //Parámetros optimización, resolución máxima permitida
       $max_ancho = 980;
       $max_alto = 700;
       $tipoImagen=$_FILES['filer']['type'];

       if($_FILES['filer']['type']=='image/png' || $_FILES['filer']['type']=='image/jpeg' || $_FILES['filer']['type']=='image/gif'){
$medidasimagen= getimagesize($_FILES['filer']['tmp_name']);
//Si las imagenes tienen una resolución y un peso aceptable se suben tal cual
    if($medidasimagen[0] < 1280 && $_FILES['filer']['size'] < 700000){
   // $nombrearchivo=$_FILES['file']['name'];
   // move_uploaded_file($_FILES['file']['tmp_name'], $patch.'/'.$nombrearchivo); 
   $fileImagen = addslashes(file_get_contents($_FILES['filer']['tmp_name']));  
}
//Si no, se generan nuevas imagenes optimizadas
else {
$nombrearchivo=$_FILES['filer']['name'];
//Redimensionar
$rtOriginal=$_FILES['filer']['tmp_name'];
if($_FILES['filer']['type']=='image/jpeg'){
$original = imagecreatefromjpeg($rtOriginal);
}
else if($_FILES['filer']['type']=='image/png'){
$original = imagecreatefrompng($rtOriginal);
}
else if($_FILES['filer']['type']=='image/gif'){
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

if($_FILES['filer']['type']=='image/jpeg'){
imagejpeg($lienzo,$_FILES['filer']['tmp_name']);
    //$tamano = $_FILES['file']['size'];
    //$tamanoo = $_FILES['file']['type'];
    //echo 'tamano jpeg :'.$tamano.'type : '.$tamanoo;
     $fileImagen = addslashes(file_get_contents($_FILES['filer']['tmp_name']));
}
else if($_FILES['filer']['type']=='image/png'){
imagepng($lienzo,$_FILES['filer']['tmp_name']);
    $fileImagen = addslashes(file_get_contents($_FILES['filer']['tmp_name']));
}
else if($_FILES['filer']['type']=='image/gif'){
imagegif($lienzo,$_FILES['filer']['tmp_name']);
    // $tamano = $_FILES['file']['size'];
     //$tamanoo = $_FILES['file']['type'];
     //echo 'tamano jpg :'.$tamano.'type : '.$tamanoo;
     $fileImagen = addslashes(file_get_contents($_FILES['filer']['tmp_name']));
}
}
    }
    else echo 'fichero no soportado';
    }else {
        $fileImagen=null;
        $tipoImagen=null;
    }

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
	                                                         '$_POST[descripcionServicios]',
	                                                         '$fileImagen',
	                                                         '$tipoImagen') ");
//$nf=$respuesta->num_rows;numero de filas devuetas
//$cn->next_result();//para q no aya problemas en la ejecucion de 2 o mas procedimientos almacenados
$fa=$cn->affected_rows;//filas afectadas
if ($fa==1)	echo 1;
   else echo 0;
}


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
}
else if($_FILES['file']['type']=='image/png'){
imagepng($lienzo,$_FILES['file']['tmp_name']);
    $fileImagen = addslashes(file_get_contents($_FILES['file']['tmp_name']));
}
else if($_FILES['file']['type']=='image/gif'){
imagegif($lienzo,$_FILES['file']['tmp_name']);
    // $tamano = $_FILES['file']['size'];
     //$tamanoo = $_FILES['file']['type'];
     //echo 'tamano jpg :'.$tamano.'type : '.$tamanoo;
     $fileImagen = addslashes(file_get_contents($_FILES['file']['tmp_name']));
}
}
    }
    else echo 'fichero no soportado';
    }else {
        //$fileImagen=null;
        //$tipoImagen=null;
    }


if (isset($_POST["actualizar"])) {
	if(isset($_FILES['file'])){
$respuesta=mysqli_query($cn,"call updateEstablecimientoSaludConImagen('$_POST[codEstablecimiento]',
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
	                                                         '$_POST[mostrarEstable]',
	                                                         '$fileImagen',
	                                                         '$tipoImagen') ");

	}else{//cuando no se selecciona otra imagen, se queda con la magen traida de la BD o se queda vacia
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
	}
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