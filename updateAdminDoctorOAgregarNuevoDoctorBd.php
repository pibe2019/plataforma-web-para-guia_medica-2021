<?php 
	include('conexion.php');
    $cn= Conectarse();
    $diferencia         = $_POST["diferencia"];
    $selectEspecialidad = $_POST["selectEspecialidad"];
//echo 'devuelve',$_POST["numeroColegiatura"];//el post cuando esta vacia pero existe devuelve 0
///if (isset($_POST["numeroColegiatura"])) //el isset es para saber si existe la variable sin importasr si sta vacia
//empty: para saber si esta vacia la variable
if (!empty($_POST["numeroColegiatura"])) {  //si ingresa Nº colegiatura
   // echo 'ingreso n colegiatura/';
    if($diferencia == 'editar'){//solo para actualizar informacion
     //   echo 'ingreso a editar/';
        //buscara doctores con este numero de colegiatura y excluira de la busqueda al doctor del codiigo q se envia
        $resultMismoNuColegia=mysqli_query($cn,"call selectDocConMismoNuColegiatura('$_POST[codDoctor]','$_POST[numeroColegiatura]')");
        $cn->next_result();
        $nf=$resultMismoNuColegia->num_rows;//cuenta el numero de filas
        if ($nf == 0){//condicion para q entre si la colegiatura no se repite
       //     echo 'colegiatura no se repite/';
             if ($selectEspecialidad == 'si') {//si en editar selecciono nueva especialidad
         //        echo 'selecciono otra especialidd/';
             $resulConNuevEspeci = mysqli_query($cn,"call updateDocNuevaEspecialidd('$_POST[codDoctor]',
                                                                                    '$_POST[nombre]',
                                                                                    '$_POST[apellido]',
                                                                                    '$_POST[codNuevaEspecialidad]',
                                                                                    '$_POST[rne]',
                                                                                    '$_POST[numeroColegiatura]',
                                                                                    '$_POST[descripcionAtencion]',
                                                                                    '$_POST[precioConsulta]',
                                                                                    '$_POST[facebook]',
                                                                                    '$_POST[mostraDoc]',
                                                                                    '$_POST[estadoDoc]',
                                                                                    '$_POST[instagram]',
                                                                                    '$_POST[telefonContacto]')");
            }else {//echo 'entro a else, esta en editar y se qedo con la misma especialidad x eso ese atributo no se actualizara';
           // echo 'se qedo con la misma especialidd/';
              $resulConMismEspeci = mysqli_query($cn,"call updateDocMismaEspecialidd('$_POST[codDoctor]',
                                                                                    '$_POST[nombre]',
                                                                                    '$_POST[apellido]',
                                                                                    '$_POST[rne]',
                                                                                    '$_POST[numeroColegiatura]',
                                                                                    '$_POST[descripcionAtencion]',
                                                                                    '$_POST[precioConsulta]',
                                                                                    '$_POST[facebook]',
                                                                                    '$_POST[mostraDoc]',
                                                                                    '$_POST[estadoDoc]',
                                                                                    '$_POST[instagram]',
                                                                                    '$_POST[telefonContacto]')");
            }
            $fa=$cn->affected_rows;//filas afectadas
            $cn->next_result();
            if ($fa==1) echo 'Exito, datos actualizados';
              else if ($fa==0) echo 'No hubo cambios';
                   else echo 'no se pudo actualizar, comuniquese con el administrador';
        }else echo 0;//colegiatura ya registrada
    }else {//echo 'entro a else , registrar nuevo doctor';
    //echo 'ingreso ar registrar nuevo/';
    //buscara doctores con este numero de colegiatura ingresado, al codigo le damos 0 para reciclar codigo y no hacer otro 
    //procedimiento almacenado sin codigo de doctor
        $codDoc=0;
        $resultMismoNuColegia2=mysqli_query($cn,"call selectDocConMismoNuColegiatura('$codDoc','$_POST[numeroColegiatura]')");
        $nf=$resultMismoNuColegia2->num_rows;//cuenta el numero de filas
        $cn->next_result();
        if ($nf==0) {
        $resulInsertDoc = mysqli_query($cn,"call insertDoc('$_POST[nombre]',
                                                           '$_POST[apellido]',
                                                           '$_POST[rne]',
                                                           '$_POST[numeroColegiatura]',
                                                           '$_POST[descripcionAtencion]',
                                                           '$_POST[precioConsulta]',
                                                           '$_POST[facebook]',
                                                           '$_POST[codEspecialidad]',
                                                           '$_POST[codEstablecimientoDoctor]',
                                                           '$_POST[instagram]',
                                                           '$_POST[telefonContacto]')");
          $fa=$cn->affected_rows;//filas afectadas
          $cn->next_result();
          if ($fa==1) echo 'Exito, doctor registrado';
          else echo 'no se pudo registrar, comuniquese con el administrador';
        }else echo 0;//colegiatura se repite
    }
}else{////////NO INGRESA Nº COLEGIATURA//////////////////////////////////////
    //echo 'No ingreso n colegiatura/';
        if($diferencia == 'editar'){//solo para actualizar informacion
        if ($selectEspecialidad == 'si') {
             $resulConNuevEspeci = mysqli_query($cn,"call updateDocNuevaEspecialidd('$_POST[codDoctor]',
                                                                                    '$_POST[nombre]',
                                                                                    '$_POST[apellido]',
                                                                                    '$_POST[codNuevaEspecialidad]',
                                                                                    '$_POST[rne]',
                                                                                    '$_POST[numeroColegiatura]',
                                                                                    '$_POST[descripcionAtencion]',
                                                                                    '$_POST[precioConsulta]',
                                                                                    '$_POST[facebook]',
                                                                                    '$_POST[mostraDoc]',
                                                                                    '$_POST[estadoDoc]',
                                                                                    '$_POST[instagram]',
                                                                                    '$_POST[telefonContacto]')");
             $fa=$cn->affected_rows;//filas afectadas
             $cn->next_result();
            } else {//echo 'entro a else, se qedo con la misma especialidad x eso ese atributo no se actualizara';
                      $resulConMismEspeci = mysqli_query($cn,"call updateDocMismaEspecialidd('$_POST[codDoctor]',
                                                                                    '$_POST[nombre]',
                                                                                    '$_POST[apellido]',
                                                                                    '$_POST[rne]',
                                                                                    '$_POST[numeroColegiatura]',
                                                                                    '$_POST[descripcionAtencion]',
                                                                                    '$_POST[precioConsulta]',
                                                                                    '$_POST[facebook]',
                                                                                    '$_POST[mostraDoc]',
                                                                                    '$_POST[estadoDoc]',
                                                                                    '$_POST[instagram]',
                                                                                    '$_POST[telefonContacto]')");
              $fa=$cn->affected_rows;//filas afectadas
              $cn->next_result();
            }
        if ($fa==1) echo 'Exito, datos actualizados';
          else if ($fa==0) echo 'No hubo cambios';
                 else echo 'no se pudo actualizar, comuniquese con el administrador';
     } else { //echo 'entro a else , registrar nuevo doctor y no ingresa colegiatura;
             $resulInsertDoc = mysqli_query($cn,"call insertDoc('$_POST[nombre]',
                                                           '$_POST[apellido]',
                                                           '$_POST[rne]',
                                                           '$_POST[numeroColegiatura]',
                                                           '$_POST[descripcionAtencion]',
                                                           '$_POST[precioConsulta]',
                                                           '$_POST[facebook]',
                                                           '$_POST[codEspecialidad]',
                                                           '$_POST[codEstablecimientoDoctor]',
                                                           '$_POST[instagram]',
                                                           '$_POST[telefonContacto]')");
        $fa=$cn->affected_rows;//filas afectadas
        $cn->next_result();
        if ($fa==1) echo 'Exito, doctor registrado';
        else echo 'no se pudo registrar, comuniquese con el administrador';
     }
}
$cn->close();//ciera la coneccion