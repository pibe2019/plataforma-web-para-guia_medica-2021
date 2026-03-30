<?php
session_start();
unset($_SESSION["nombreAdmin"]);
unset($_SESSION["codEstablecimientoAdmin"]);
//session_destroy();
  ?>
<div id="formularioAdmin">
	<h2 id="adornaBienvenida">Bienvenido Administrador</h2><br>
<table class="tablaAdmin">
	<caption>ingresa los datos</caption>

<tr>
	<td><input class="input" type="email" id="correoAdmin" placeholder="Ingrese correo electronico" required pattern="[/\w+@\w+\.+[a-z]/"></td>
</tr>

<tr>
	<td><input class="input" type="password" id="contraseniaAdmin" placeholder="Ingrese contraseña" required></td>
</tr>

<tr>
<td><input class="input" type="password" id="telefonoAdmin" placeholder="Ingrese numero telefonico" required></td>
</tr>
<tr>
	<td><input class="botonAdmin" type="button" onclick="validarIngresoAdministrador();" value="Ingresar"></td>
</tr>

</table>
</div>

