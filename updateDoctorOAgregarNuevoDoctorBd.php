<?php 
	include('conexion.php');
    $cn= Conectarse();
    $selectEspecialidad = $_POST["selectEspecialidad"];
    $diferencia         = $_POST["diferencia"];
    $codDoctor          = $_POST["codDoctor"];
    $nombre             = $_POST["nombre"];
    $apellido           = $_POST["apellido"];
    $edad               = $_POST["edad"];
    $numeroColegiatura  = $_POST["numeroColegiatura"];
    $descripcionAtencion= $_POST["descripcionAtencion"];
    $precioConsulta     = $_POST["precioConsulta"];
    $horarioAtencion    = $_POST["horarioAtencion"];
//echo 'valor de n colegiarura:',$numeroColegiatura;
    if ($numeroColegiatura != 0) {///7 el vacio es igual a 0
     // echo 'entro colegiatura distin q 0';
      $sqlColegiatura=mysqli_query($cn,"call selectDocConMismoNuColegiatura('$_POST[codDoctor]','$_POST[numeroColegiatura]')");
       $cn->next_result();
      $nf=$sqlColegiatura->num_rows;//cuenta el numero de filas
       if ($nf == 0){//condicion para q entre si la colegiatura no se repite
          if($diferencia == 'editar'){//solo para actualizar informacion
        if ($selectEspecialidad == 'si') {
            $codNuevaEspecialidad    = $_POST["codNuevaEspecialidad"];
           // echo 'entro a if, selecciono nueva especialidad';
         $sqlUpdate="UPDATE doctor set nombreDoctor='$nombre', apellidoDoctor='$apellido', edadDoctor='$edad', numColegiaturaDoctor='$numeroColegiatura', descripcionTipoAtencionDoctor='$descripcionAtencion', precioAtencionDoctor='$precioConsulta', horarioAtencionDoctor='$horarioAtencion', codigoEspecialidad='$codNuevaEspecialidad' where codigoDoctor='$codDoctor' ";//AGREGAR LA CONDICION DEL CODIGO DELE STABLECIMIENTO********************************
        } else { //echo 'entro a else, se qedo con la misma especialidad x eso ese atributo no se actualizara';
          $sqlUpdate="UPDATE doctor set nombreDoctor='$nombre', apellidoDoctor='$apellido', edadDoctor='$edad', numColegiaturaDoctor='$numeroColegiatura', descripcionTipoAtencionDoctor='$descripcionAtencion', precioAtencionDoctor='$precioConsulta', horarioAtencionDoctor='$horarioAtencion' where codigoDoctor='$codDoctor'";//AGREGAR LA CONDICION DEL CODIGO DELE STABLECIMIENTO ********************************************************
      }
    $resultUpdate=mysqli_query($cn,$sqlUpdate);
    $fa=$cn->affected_rows;//filas afectadas
            $cn->next_result();
            if ($fa==1) echo 'Exito, datos actualizados';
              else if ($fa==0) echo 'No hubo cambios';
                   else echo 'no se pudo actualizar, comuniquese con el administrador';
} else {//echo 'entro a else , registrar nuevo doctor';
    $codEspecialidad          = $_POST["codEspecialidad"];
    $codEstablecimientoDoctor = $_POST["codEstablecimientoDoctor"];
    $sql="INSERT into doctor (nombreDoctor, apellidoDoctor, edadDoctor, numColegiaturaDoctor, descripcionTipoAtencionDoctor, precioAtencionDoctor, horarioAtencionDoctor, codigoEspecialidad, codigoEstablecimiento) values('$nombre', '$apellido', '$edad', '$numeroColegiatura', '$descripcionAtencion', '$precioConsulta', '$horarioAtencion', '$codEspecialidad', '$codEstablecimientoDoctor')";
    $result=mysqli_query($cn,$sql);
    if ($result) echo 'Exito, doctor registrado';
    else echo 'no se pudo registrar, comuniquese con el administrador';
}
 /*cierre del 2do if*/} else echo 0;
    }else{//echo '/entro a else si n es distinto q 0';
    if($diferencia == 'editar'){//solo para actualizar informacion
        //echo 'entro editar ipdate';
        if ($selectEspecialidad == 'si') {
            $codNuevaEspecialidad    = $_POST["codNuevaEspecialidad"];
           // echo 'entro a if, selecciono nueva especialidad';
         $sqlUpdate="UPDATE doctor set nombreDoctor='$nombre', apellidoDoctor='$apellido', edadDoctor='$edad', numColegiaturaDoctor='$numeroColegiatura', descripcionTipoAtencionDoctor='$descripcionAtencion', precioAtencionDoctor='$precioConsulta', horarioAtencionDoctor='$horarioAtencion', codigoEspecialidad='$codNuevaEspecialidad' where codigoDoctor='$codDoctor' ";//AGREGAR LA CONDICION DEL CODIGO DELE STABLECIMIENTO******************
        } else { //echo 'entro a else, se qedo con la misma especialidad x eso ese atributo no se actualizara';
          $sqlUpdate="UPDATE doctor set nombreDoctor='$nombre', apellidoDoctor='$apellido', edadDoctor='$edad', numColegiaturaDoctor='$numeroColegiatura', descripcionTipoAtencionDoctor='$descripcionAtencion', precioAtencionDoctor='$precioConsulta', horarioAtencionDoctor='$horarioAtencion' where codigoDoctor='$codDoctor'";//AGREGAR LA CONDICION DEL CODIGO DELE STABLECIMIENTO**********************************
      }
    $resultUpdate=mysqli_query($cn,$sqlUpdate);
    if($resultUpdate) echo 'Exito, datos actualizados';
    else echo 'no se pudo actualizar, comuniquese con el administrador';
   // $resuestablecimiento=mysqli_fetch_array($result);
} else {//echo 'entro a else , registrar nuevo doctor';
    $codEspecialidad          = $_POST["codEspecialidad"];
    $codEstablecimientoDoctor = $_POST["codEstablecimientoDoctor"];
    $sql="INSERT into doctor (nombreDoctor, apellidoDoctor, edadDoctor, numColegiaturaDoctor, descripcionTipoAtencionDoctor, precioAtencionDoctor, horarioAtencionDoctor, codigoEspecialidad, codigoEstablecimiento) values('$nombre', '$apellido', '$edad', '$numeroColegiatura', '$descripcionAtencion', '$precioConsulta', '$horarioAtencion', '$codEspecialidad', '$codEstablecimientoDoctor')";
    $result=mysqli_query($cn,$sql);
    if ($result) echo 'Exito, doctor registrado';
    else echo 'no se pudo registrar, comuniquese con el administrador';
}
}
	?>