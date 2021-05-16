<?php

function conectarse(){

	$servidor="localhost";
    $basededatos="id16804551_guiadesalud";/*guiadesalud*/
    $usuario="id16804551_ilone";/*root*/
    $clave="=Gygu1+Q4Ho5i5G1";/*vacia*/

    $cn=mysqli_connect($servidor,$usuario,$clave) or die("error conectando ala bd...");
    mysqli_select_db($cn,$basededatos) or die("error seleccionando la bd ....");
    return $cn;
}
?>