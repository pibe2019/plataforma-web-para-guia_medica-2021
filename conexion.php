<?php
function conectarse(){
    /*
        $servidor="localhost";
    $basededatos="u770408473_guia_medica";//guiadesalud
    $usuario="u770408473_pibe";//root
    $clave="+f0DoC5Cfamilia2021";//vacia
    */

	$servidor="localhost";
    $basededatos="guia_medica";/*id16804551_guiadesalud*/
    $usuario="root";/*id16804551_ilone*/
    $clave="";/*=Gygu1+Q4Ho5i5G1*/

    $cn=mysqli_connect($servidor,$usuario,$clave) or die("error conectando ala bd...");
    mysqli_select_db($cn,$basededatos) or die("error seleccionando la bd ....");
    return $cn;
}
?>