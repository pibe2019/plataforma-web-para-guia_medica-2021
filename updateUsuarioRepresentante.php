 <?php
 include('conexion.php');
 $cn = Conectarse();
 $idrepresentante = $_POST["idrepresentante"]; 
 $nombre   = $_POST["nombre"];
 $apellido = $_POST["apellido"];
 $dni      = $_POST["dni"];
 $email    = $_POST["email"];
 $password = $_POST["password"];
 $mostrarEstablecimiento = $_POST["mostrarEstablecimiento"];

$sql="UPDATE representante as r JOIN establecimientodesalud as e ON e.codigoUsuarioRepresentante=r.idrepresentante set nombreRe='$nombre', apellidoRe='$apellido', dniRe='$dni', correoRe='$email', passwordRe='$password',mostrarEstablecimiento='$mostrarEstablecimiento' where r.idrepresentante=$idrepresentante and r.estadoRe='a' ";

$sqlverificarDni="SELECT * from representante where dniRe='$dni' and idrepresentante <> $idrepresentante and estadoRe='a' ";
$resultVerificacionDni=mysqli_query($cn,$sqlverificarDni);
$nfDni=$resultVerificacionDni->num_rows;//cuenta el numero de filas

$sqlverificarCorreo="SELECT * from representante where correoRe='$email' and idrepresentante <> $idrepresentante and estadoRe='a' ";
    $resultVerificacion=mysqli_query($cn,$sqlverificarCorreo);
    $nf=$resultVerificacion->num_rows;//cuenta el numero de filas
    if ($nf==0) {
       //echo 1;
        if ($nfDni == 0) {
            $result=mysqli_query($cn,$sql);
            if ($result) echo 'Datos actualizados con Exito';
               else echo 'Error, comuniquese con el administrador';
        }else echo 2;
         
      }else echo 1;

?>


