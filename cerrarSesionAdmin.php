<?php
 session_start();
 unset($_SESSION["nombreAdmin"]);
 unset($_SESSION["codEstablecimientoAdmin"]);
 //session_destroy();
 header("location:index.php");
?>
