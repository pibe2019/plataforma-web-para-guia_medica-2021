<?php
//session_start();
if(!isset($_SESSION['nombreAdmin'])) {
	header('Location:accesoAdminWeb.php');
}
?>