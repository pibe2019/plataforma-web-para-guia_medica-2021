<?php 
	include('conexion.php');
    $cn= Conectarse();
    $virgen             = $_GET["virgen"];
    $codEstablecimiento = $_GET["codEstablecimiento"];
    if($virgen == 'si'){
    $codEspecialidad    = $_GET["codEspecialidad"];
    $nombre             = $_GET["nombre"];
    $apellido           = $_GET["apellido"];
    $edad               = $_GET["edad"];
    $numeroColegiatura  = $_GET["numeroColegiatura"];
    $descripcionAtencion= $_GET["descripcionAtencion"];
    $precioConsulta     = $_GET["precioConsulta"];
    $dirInstagram       = $_GET["instagram"];
    $dirFacebook        = $_GET["facebook"];
    $telefono           = $_GET["telefono"];
    //echo 'colegiatura: '.empty($numeroColegiatura);
    if(empty($precioConsulta)==1)$precioConsulta=0;
    if ( empty($numeroColegiatura) == 0) {//el vacio es igual a 1
    //verificando q la colegiatura no sea repetida
    $sqlColegiatura="SELECT * FROM doctor WHERE numColegiaturaDoctor = $numeroColegiatura and estadoDoctor='a' ";
    $resultColegiatura=mysqli_query($cn,$sqlColegiatura);

    $nf=$resultColegiatura->num_rows;//cuenta el numero de filas
    if ($nf == 0) {
        //echo "entro a registrar doctor";
        $sql="insert into doctor (nombreDoctor, apellidoDoctor, rneDoctor, numColegiaturaDoctor, descripcionTipoAtencionDoctor, precioAtencionDoctor, instagramDoctor,facebookDoctor, codigoEspecialidad, codigoEstablecimiento, telefonoDoctor) values('$nombre', '$apellido', '$edad', '$numeroColegiatura', '$descripcionAtencion', '$precioConsulta','$dirInstagram', '$dirFacebook', '$codEspecialidad', '$codEstablecimiento','$telefono')";
        $result=mysqli_query($cn,$sql);
        echo'<script type="text/javascript">
        alert("a terminado el proceso de registro del establecimiento, ahora ya puede gestionar tu informacion y agregar mas doctores");
        window.location.href="transicion.php";
        </script>';
    } else echo 0;
    }else {
         //echo "entro a registrar doctor"
        $sql="insert into doctor (nombreDoctor, apellidoDoctor, rneDoctor, numColegiaturaDoctor, descripcionTipoAtencionDoctor, precioAtencionDoctor,instagramDoctor, facebookDoctor, codigoEspecialidad, codigoEstablecimiento,telefonoDoctor) values('$nombre', '$apellido', '$edad', '$numeroColegiatura', '$descripcionAtencion', '$precioConsulta','$dirInstagram', '$dirFacebook', '$codEspecialidad', '$codEstablecimiento','$telefono')";
        $result=mysqli_query($cn,$sql);
        echo'<script type="text/javascript">
        alert("a terminado el proceso de registro del establecimiento, ahora ya puede gestionar tu informacion y agregar mas doctores");
        window.location.href="transicion.php";
        </script>';
    }
     // $resuestablecimiento=mysqli_fetch_array($result);
}
     //header('adminEstablecimientoSalud.php');
            //window.location.href="index.php";
	?>