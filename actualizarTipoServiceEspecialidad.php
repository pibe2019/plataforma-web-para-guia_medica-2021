<?php //ELIMINAR ESPECIALIDADES QE FUERON DESMARCADAS
	include('conexion.php');
    $cn= Conectarse();
        $codigoESE  = $_POST["codigoESE"];
        $tipeServiceEse  = $_POST["tipeServiceEse"];

        $sql="UPDATE establecimientodesaludespecialidades SET tipoServicioESEspecialidad='$tipeServiceEse' where   codigoESEspecialidad='$codigoESE' ";
        $especialidad= mysqli_query($cn, $sql);
        $fa=$cn->affected_rows;//filas afectadas
        echo $fa;
        if ($fa>=1) {echo 1;}
        else if($fa==0) {echo 0;}
        else {echo 2;}
    
	?>
    