<?php
include('conexion.php');
    $cn= Conectarse();
    $mostrar    = $_POST["mostrar"];
    if (isset($_POST["codDoctor"])) {
    	$actualizarMostrarDoc=mysqli_query($cn,"call updateMostrarDoc('$_POST[codDoctor]','$_POST[mostrar]')");
        $fa=$cn->affected_rows;//filas afectadas
        if ($fa==1) {
        	if ($mostrar == 'n') echo 'doctor Desabilitado, no se mostrara a los usuario';
               else echo 'doctor Habilitado, se mostrara a los usuarios';
        }else echo 'no se puede hacer cambio por que el doctor esta eliminado del establecimiento';
    }       
?>
