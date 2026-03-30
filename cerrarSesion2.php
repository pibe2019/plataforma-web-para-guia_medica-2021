
<?php
session_start();
if(isset($_SESSION["nombreRepresentante"]))   unset($_SESSION["nombreRepresentante"]);
if(isset($_SESSION["apellidoRepresentante"])) unset($_SESSION["apellidoRepresentante"]);
if(isset($_SESSION["idRepresentante"]))       unset($_SESSION["idRepresentante"]);
if(isset($_SESSION["idEstablecimiento"]))     unset($_SESSION["idEstablecimiento"]);
//session_destroy();
?>