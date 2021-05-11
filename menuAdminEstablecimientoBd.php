<?php
SESSION_START();
include('conexion.php');
$cn= conectarse();
$nombreEstablecimiento = $_POST["nombreEstablecimiento"];
if (isset($_POST["codEstablecimiento"]))
{ $_SESSION["codEstablecimientoAdmin"]=$_POST["codEstablecimiento"];}
$cn->close();//ciera la coneccion
?>
<table cellpadding="3" cellspacing="5" border="1" class="table table2">
		              <thead>
			            <td align="center" colspan="5" class="detalle">&nbsp;<?php echo $nombreEstablecimiento?>&nbsp;</td>
		              </thead>
		              <tbody>			     
			            <td align="center">
				        <a href="#" class="enlace" onclick="cagarOpcionUrlAdmin('mostrarAdminDatosEspecialidades.php');">&nbsp;Especialidades&nbsp;</a>
			            </td>
			            <td align="center">
				        <a href="#" class="enlace" onclick="cagarOpcionUrlAdmin('mostrarAdminDatosDoctor.php');">&nbsp;Doctores&nbsp;</a>
			            </td>
			            <td><button onclick="mostraVistaPrincipal();">Regresa a lista de Establecimientos</button></td>
		              </tbody>
	                </table>
<div id="detalleMenuED"></div>	