<?php 
	include('conexion.php');
    $cn= Conectarse();
    
    
    //$cn->next_result();
    //if ($nf==0) {	
        if ($_POST["accion"] =='ac') {//bota  ac: actualizar 
            $resultEspecialidades=mysqli_query($cn,"call selectEspecialiddXNombreDiferenteAEstaId('$_POST[nomEspecialidd]',
                                                                                                  '$_POST[codEspecialidad]')");
            $nf=$resultEspecialidades->num_rows;//cuenta el numero de filas
            $cn->next_result();
            if ($nf==0) {
                //echo '/entro a actualizar';
                $result=mysqli_query($cn,"call updateEspecialidad('$_POST[codEspecialidad]',
                                                          '$_POST[nomEspecialidd]',
                                                          '$_POST[estEspecialidd]')");
                $fa=$cn->affected_rows;//filas afectadas
                //echo '/filas afectads:',$fa;
                $cn->next_result();
                if ($fa==1) {echo 'Exito, especialidad actualizada';}
                 else if ($fa==0) {echo 'No hubo cambios';}
                   else {echo 99;} //problemas
            }else {echo 10;}
            $cn->close();//ciera la coneccion
    	
    }
    if ($_POST["accion"] =='ag') {//ag:agregar
        $resultEspecialidades=mysqli_query($cn,"call selectEspecialiddXNombre('$_POST[nomEspecialidd]')");
        $nf=$resultEspecialidades->num_rows;//cuenta el numero de filas
        $cn->next_result();
        if ($nf==0) {
            //echo '/entro a agregar';
        $result=mysqli_query($cn,"call insertAdminEspecialidad('$_POST[nomEspecialidd]')");
        $fa=$cn->affected_rows;//filas afectadas
        $cn->next_result();
        if ($fa==1) {echo 'Exito, especialidad agregada';}
        else if ($fa==0) {echo 9;}//no se pudo registra
        } else {echo 10;}
        $cn->close();//ciera la coneccion
    	
    }
//}else echo 10;
    //$cn->close();//ciera la coneccion
?>