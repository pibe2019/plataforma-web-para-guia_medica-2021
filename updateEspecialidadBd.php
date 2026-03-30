<?php //ELIMINAR ESPECIALIDADES QE FUERON DESMARCADAS
	include('conexion.php');
    $cn= Conectarse();
    $contador=0;
    $contadorElimin=0;
    $condicionUpdate=$_GET["condicion"];
    if($condicionUpdate=="1"){
        $codigoEstablecimiento  = $_GET["codigoEstablecimiento"];
        $checkbox = $_GET["checkboxx"];
        foreach ($checkbox as $key => $value) {// el codigoEspecialidad es de la tabla establecimientodesaludespecialidad
        //echo "llave :",$key,"valor :",$value;
        //verificar cuantos doctores existe con esa especialidad $sqlVeDoConEsaEspecialidad
       /* $sqlVeDoConEsaEspecialidad = "SELECT d.nombreDoctor, d.codigoEspecialidad FROM doctor as d JOIN especialidades as e on  e.codigoEspecialidad=d.codigoEspecialidad JOIN establecimientodesaludespecialidades as est ON e.codigoEspecialidad=$value WHERE d.estadoDoctor='a' and d.codigoEstablecimiento=$codigoEstablecimiento GROUP BY d.nombreDoctor, d.codigoEspecialidad ";*/
        $especialidad=mysqli_query($cn,"call selectDocConEstaEspecialidad('$value','$codigoEstablecimiento')");
        $cn->next_result();
        //$resultDoConEsaEspecialidad=mysqli_query($cn,$sqlVeDoConEsaEspecialidad);
        $nf=$especialidad->num_rows;//cuenta el numero de filas
        if ($nf<1) {//elimina las especialidades del establecimiento
            $sql=mysqli_query($cn,"call deletEstablecimientoDeSaludEspecialidades('$codigoEstablecimiento','$value')");
           //codigoEspecialidad='$value' ";
            //$result=mysqli_query($cn,$sql);
            $fa=$cn->affected_rows;//filas afectadas
            if ($fa==1) $contadorElimin++;
        }else $contador++;      
       }
       if ($contador>0 && $contadorElimin==0) {echo 9;}
        if ($contadorElimin>=1 && $contador>=1) echo 5;
        if ($contadorElimin>=1 && $contador==0) echo 3;
      /* if ($contador>0) {
             echo 'alguna especialidad no se puede eliminar por que existes doctores registrados con aquella especialidad';
         }  */ 
     }else{
        $condicion  = $_GET["condicion"];
        $codigoESE  = $_GET["codigoESE"];
        $tipeServiceEse  = $_GET["tipeServiceEse"];

        $sql="UPDATE establecimientodesaludespecialidades SET tipoServicioESEspecialidad='$tipeServiceEse' where   codigoESEspecialidad='$codigoESE' ";
        $especialidad= mysqli_query($cn, $sql);
        
        $fa=$cn->affected_rows;//filas afectadas
        echo $fa;
        if ($fa>=1) echo 1;
        else if($fa==0) echo 0;
        else echo 2;
     }
	?>