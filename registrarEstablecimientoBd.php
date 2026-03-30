<?php 
SESSION_START();
    include('conexion.php');
    $cn= Conectarse();
    $codigoUsuarioRepresentante = $_SESSION["idRepresentante"];
    //$codigoUsuarioRepresentante = $_POST["codigo"];
    //$virgen = $_POST["virgen"];
    if(isset($_POST["virgen"])) {$virgen=$_POST["virgen"];}
        else {$virgen="no";}
    $mostrar='no';
        if($virgen == 'si') {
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
    //$fileImagen = addslashes(file_get_contents($_FILES['file']['tmp_name']));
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
        $fileImagen=null;
        $tipoImagen=null;
    }

    //echo "<script>console.log('$fileImagen');</script>";
    if (isset($_POST["email"])){
    $sqlverificarCorreo="select * from establecimientodesalud where correoInstitucionalEstablecimiento='$email' and estadoEstablecimiento='a' ";
    $resultVerificacion=mysqli_query($cn,$sqlverificarCorreo);
    $nf=$resultVerificacion->num_rows;/*cuenta el numero de filas*/
     }else $nf=0;
    if ($nf==0) {
         $sql="insert into establecimientodesalud (nombreEstablecimiento,tipoEstablecimiento, direccionEstablecimiento, longitudEstablecimiento, latitudEstablecimiento, paginawebEstablecimiento, facebookEstablecimiento, numeroDeAtencionEstablecimiento, whatssapEstablecimiento, correoInstitucionalEstablecimiento, numeroDeEmergenciaEstablecimiento, licenciaDeFuncionamientoEstablecimiento, descripcionServicioEstablecimiento, codigoRe, imagenEstablecimiento, tipoImagenEstablecimiento) values('$nombre','$tipo','$direccion','$longitud','$latitud','$direccionWeb','$fb','$numeroAtencion','$whatssap','$email','$numeroEmergencia','$licenciaFuncionamiento','$descripcionServicios', '$codigoUsuarioRepresentante', '$fileImagen','$tipoImagen')";
         $result=mysqli_query($cn,$sql);
         if ($result){ 
            // echo 1;/*si registro*/
             $mostrar='si';
         }else echo 0;
    }else echo 11; //ejecuta en caso si existan registros con el correo
    }
    $sqle="SELECT * FROM especialidades WHERE estadoEspecialidad='a'";
    $resulte=mysqli_query($cn,$sqle);
    ?>
    
    <?php
    if ($virgen==$mostrar) {  ?>
        <div class="contenedorAddEspecialidaPorPrimeraVez">
        <h4>Selecciona las especialidades de su Establecimiento de Salud</h1>
    <?php    
    while ($rslistar=mysqli_fetch_array($resulte)) {
    ?>
    <form id="registrar" name="registrarfor">
            <!--<input type="text" id="nombre" placeholder="nombre de especialidad" class="input" required="true" onKeyPress="return soloLetras(event)" maxlength="30"><br> -->          
    <label><input type="checkbox" name="checkboxx[]" id="ve" value="<?php echo $rslistar["codigoEspecialidad"]; ?>" class="datoInput">&nbsp;<?php echo $rslistar["nombreEspecialidad"]; ?></label>
     <?php } ?>
    <!--
    <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
    <label for="vehicle2"> I have a car</label><br>-->
    <input type="hidden" id="codigo" value="<?php echo $codigoUsuarioRepresentante; ?>">
    <div id="cajadelboton">
    <input id="botonGuardarSeguir" type="button" value="Guardar y seguir" onclick="validarIngresoEspecialidad(registrar);">
    </div>
    <!--<input href="#" type="submit" value="Guardar y seguir">-->
    </form>
    </div>
    <?php  }  ?>
        