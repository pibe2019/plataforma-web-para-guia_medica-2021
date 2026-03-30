<?php //ELIMINAR ESPECIALIDADES QE FUERON DESMARCADAS
SESSION_START();
	include('conexion.php');
    $cn= Conectarse();
    $contador=0;//especialidadesNo eliminadas x q hay doctores con esa especialidad
    $contadorElimin=0;
    if (isset($_POST["checkbox"])){
    $checkbox = $_POST["checkbox"];
    foreach ($checkbox as $key => $value) {// el codigoEspecialidad es de la tabla establecimientodesaludespecialidad
        //echo "llave :",$key,"valor :",$value;
        //verifica cuantos doctores existe con esa especialidad /$values : CODIGO ESPECIALIDD
        $especialidad=mysqli_query($cn,"call selectDocConEstaEspecialidad('$value','$_SESSION[codEstablecimientoAdmin]')");
        $cn->next_result();
        $nf=$especialidad->num_rows;//cuenta el numero de filas
        if ($nf<1) {
           // $cn->next_result();
            $sql=mysqli_query($cn,"call deletEstablecimientoDeSaludEspecialidades('$_SESSION[codEstablecimientoAdmin]','$value')");
              $fa=$cn->affected_rows;//filas afectadas
              if ($fa==1) {$contadorElimin++;}
        }else {$contador++;}
       }
        if ($contador>0 && $contadorElimin==0) {echo 9;}
        if ($contadorElimin>=1 && $contador>=1) {echo 5;}
        if ($contadorElimin>=1 && $contador==0) {echo 3;}
     }
     $cn->close();//ciera la coneccion
	?>
    