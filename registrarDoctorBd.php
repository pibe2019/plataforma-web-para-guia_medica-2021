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
    $horarioAtencion    = $_GET["horarioAtencion"];
    if ($numeroColegiatura != 0) {
    //verificando q la colegiatura no sea repetida
    $sqlColegiatura="SELECT * FROM doctor WHERE numColegiaturaDoctor = $numeroColegiatura and estadoDoctor='a' ";
    $resultColegiatura=mysqli_query($cn,$sqlColegiatura);
    $nf=$resultColegiatura->num_rows;//cuenta el numero de filas
    if ($nf == 0) {
        //echo "entro a registrar doctor";
        $sql="insert into doctor (nombreDoctor, apellidoDoctor, edadDoctor, numColegiaturaDoctor, descripcionTipoAtencionDoctor, precioAtencionDoctor, horarioAtencionDoctor, codigoEspecialidad, codigoEstablecimiento) values('$nombre', '$apellido', '$edad', '$numeroColegiatura', '$descripcionAtencion', '$precioConsulta', '$horarioAtencion', '$codEspecialidad', '$codEstablecimiento')";
        $result=mysqli_query($cn,$sql);
        echo'<script type="text/javascript">
        alert("a terminado el proceso de registro del establecimiento, ahora ya puede gestionar tu informacion y agregar mas doctores");
        window.location.href="transicion.php";
        </script>';
    } else echo 0;
    }else {
         //echo "entro a registrar doctor"
        $sql="insert into doctor (nombreDoctor, apellidoDoctor, edadDoctor, numColegiaturaDoctor, descripcionTipoAtencionDoctor, precioAtencionDoctor, horarioAtencionDoctor, codigoEspecialidad, codigoEstablecimiento) values('$nombre', '$apellido', '$edad', '$numeroColegiatura', '$descripcionAtencion', '$precioConsulta', '$horarioAtencion', '$codEspecialidad', '$codEstablecimiento')";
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