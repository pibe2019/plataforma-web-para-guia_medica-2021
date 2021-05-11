<?php

function conectarse(){

	$servidor="localhost";
    $basededatos="guiadesalud";
    $usuario="root";
    $clave="";

    $cn=mysqli_connect($servidor,$usuario,$clave) or die("error conectando ala bd...");
    mysqli_select_db($cn,$basededatos) or die("error seleccionando la bd ....");
    return $cn;
}
?>