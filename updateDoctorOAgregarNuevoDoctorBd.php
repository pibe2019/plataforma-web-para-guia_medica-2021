<?php 
	include('conexion.php');
    $cn= Conectarse();
    $selectEspecialidad = $_POST["selectEspecialidad"];
    $diferencia         = $_POST["diferencia"];
    $codDoctor          = $_POST["codDoctor"];
    $nombre             = $_POST["nombre"];
    $apellido           = $_POST["apellido"];
    $rne               = $_POST["edad"];//se cambio x rne,regirtro nacional d especialista
    $numeroColegiatura  = $_POST["numeroColegiatura"];
    $descripcionAtencion= $_POST["descripcionAtencion"];
    $precioConsulta     = $_POST["precioConsulta"];
    $dirFacebook        = $_POST["horarioAtencion"];

    $telefonContacto    = $_POST["numeroContacto"];
    $dirInstagram       = $_POST["instagram"];

//empty($numeroColegiatura) == 0////el vacio es igual a 1
//echo 'valor de n colegiarura:',$numeroColegiatura;
    if(empty($precioConsulta) == 1)$precioConsulta=0;///el vacio es igual a 1
    if (empty($numeroColegiatura) == 0) {///el vacio es igual a 1
     // echo 'entro colegiatura distin q 0';
         /*$sql="SELECT * FROM doctor WHERE numColegiaturaDoctor = '$numeroColegiatura' and codigoDoctor != '$codDoctor' and estadoDoctor='a' ";
     $sqlColegiatura=mysqli_query($cn,$sql);*/
      $sqlColegiatura=mysqli_query($cn,"call selectDocConMismoNuColegiatura('$_POST[codDoctor]','$_POST[numeroColegiatura]')");
       $cn->next_result();
      $nf=$sqlColegiatura->num_rows;//cuenta el numero de filas
       if ($nf == 0){//condicion para q entre si la colegiatura no se repite
          if($diferencia == 'editar'){//solo para actualizar informacion
        if ($selectEspecialidad == 'si') {
            $codNuevaEspecialidad    = $_POST["codNuevaEspecialidad"];
           // echo 'entro a if, selecciono nueva especialidad';
         $sqlUpdate="UPDATE doctor set nombreDoctor='$nombre', apellidoDoctor='$apellido', rneDoctor='$rne', numColegiaturaDoctor='$numeroColegiatura', descripcionTipoAtencionDoctor='$descripcionAtencion', precioAtencionDoctor='$precioConsulta', facebookDoctor='$dirFacebook', instagramDoctor='$dirInstagram',telefonoDoctor='$telefonContacto', codigoEspecialidad='$codNuevaEspecialidad' where codigoDoctor='$codDoctor' ";//AGREGAR LA CONDICION DEL CODIGO DELE STABLECIMIENTO********************************
        } else { //echo 'entro a else, se qedo con la misma especialidad x eso ese atributo no se actualizara';
          $sqlUpdate="UPDATE doctor set nombreDoctor='$nombre', apellidoDoctor='$apellido', rneDoctor='$rne', numColegiaturaDoctor='$numeroColegiatura', descripcionTipoAtencionDoctor='$descripcionAtencion', precioAtencionDoctor='$precioConsulta', facebookDoctor='$dirFacebook',instagramDoctor='$dirInstagram',telefonoDoctor='$telefonContacto' where codigoDoctor='$codDoctor'";//AGREGAR LA CONDICION DEL CODIGO DELE STABLECIMIENTO ********************************************************
      }
    $resultUpdate=mysqli_query($cn,$sqlUpdate);
    $fa=$cn->affected_rows;//filas afectadas
            $cn->next_result();
            if ($fa==1) echo 11;//'Exito, datos actualizados';
              else if ($fa==0) echo 12;//'No hubo cambios';
                   else echo 13;//'no se pudo actualizar, comuniquese con el administrador';
} else {//echo 'entro a else , registrar nuevo doctor';
    $codEspecialidad          = $_POST["codEspecialidad"];
    $codEstablecimientoDoctor = $_POST["codEstablecimientoDoctor"];
    $sql="INSERT into doctor (nombreDoctor, apellidoDoctor, rneDoctor, numColegiaturaDoctor, descripcionTipoAtencionDoctor, precioAtencionDoctor, facebookDoctor,instagramDoctor,telefonoDoctor, codigoEspecialidad, codigoEstablecimiento) values('$nombre', '$apellido', '$rne', '$numeroColegiatura', '$descripcionAtencion', '$precioConsulta', '$dirFacebook','$dirInstagram','$telefonContacto', '$codEspecialidad', '$codEstablecimientoDoctor')";
    $result=mysqli_query($cn,$sql);
    if ($result) echo 14;//'Exito, doctor registrado';
    else echo 15;//'no se pudo registrar, comuniquese con el administrador';
}
 /*cierre del 2do if*/} else echo 0;
    }else{//echo '/entro a else si n es distinto q 0';//colegiatura vacia
    if($diferencia == 'editar'){//solo para actualizar informacion
        //echo 'entro editar ipdate';
        if ($selectEspecialidad == 'si') {
            $codNuevaEspecialidad    = $_POST["codNuevaEspecialidad"];
           // echo 'entro a if, selecciono nueva especialidad';
         $sqlUpdate="UPDATE doctor set nombreDoctor='$nombre', apellidoDoctor='$apellido', rneDoctor='$rne', numColegiaturaDoctor='$numeroColegiatura', descripcionTipoAtencionDoctor='$descripcionAtencion', precioAtencionDoctor='$precioConsulta', facebookDoctor='$dirFacebook',instagramDoctor='$dirInstagram',telefonoDoctor='$telefonContacto' ,codigoEspecialidad='$codNuevaEspecialidad' where codigoDoctor='$codDoctor' ";//AGREGAR LA CONDICION DEL CODIGO DELE STABLECIMIENTO******************
        } else { //echo 'entro a else, se qedo con la misma especialidad x eso ese atributo no se actualizara';
          $sqlUpdate="UPDATE doctor set nombreDoctor='$nombre', apellidoDoctor='$apellido', rneDoctor='$rne', numColegiaturaDoctor='$numeroColegiatura', descripcionTipoAtencionDoctor='$descripcionAtencion', precioAtencionDoctor='$precioConsulta', facebookDoctor='$dirFacebook',instagramDoctor='$dirInstagram',telefonoDoctor='$telefonContacto' where codigoDoctor='$codDoctor'";//AGREGAR LA CONDICION DEL CODIGO DELE STABLECIMIENTO**********************************
      }
    $resultUpdate=mysqli_query($cn,$sqlUpdate);
    if($resultUpdate) echo 16;//'Exito, datos actualizados';
    else echo 17;//'no se pudo actualizar, comuniquese con el administrador';
   // $resuestablecimiento=mysqli_fetch_array($result);
} else {//echo 'entro a else , registrar nuevo doctor';
    $codEspecialidad          = $_POST["codEspecialidad"];
    $codEstablecimientoDoctor = $_POST["codEstablecimientoDoctor"];
    $sql="INSERT into doctor (nombreDoctor, apellidoDoctor, rneDoctor, numColegiaturaDoctor, descripcionTipoAtencionDoctor, precioAtencionDoctor, facebookDoctor,instagramDoctor,telefonoDoctor, codigoEspecialidad, codigoEstablecimiento) values('$nombre', '$apellido', '$rne', '$numeroColegiatura', '$descripcionAtencion', '$precioConsulta', '$dirFacebook','$dirInstagram','$telefonContacto', '$codEspecialidad', '$codEstablecimientoDoctor')";
    $result=mysqli_query($cn,$sql);
    if ($result) echo 18;//'Exito, doctor registrado';
    else echo 19;//'no se pudo registrar, comuniquese con el administrador';
}
}
	?>