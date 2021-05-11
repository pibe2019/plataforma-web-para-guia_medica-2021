<?php
session_start();
include('conexion.php');
$cn= conectarse();
$sql="SELECT r.nombreRe, r.apellidoRe,r.idrepresentante FROM establecimientodesalud as e RIGHT JOIN representante as r ON r.idrepresentante=e.codigoUsuarioRepresentante WHERE e.codigoUsuarioRepresentante is null AND r.tipoRe='u' ";
$result=mysqli_query($cn,$sql);
$nf=$result->num_rows;//cuenta el numero de filas
if ($nf>=1) $datos=1;
else { 
	$datos=0;
}
?>
<table border="2">
    <tr>
		<th>Representante sin registrar Establecimiento</th>
		 <td>
        	<button title="clic para entrar.." onclick="gestionarRepresentante('0','mostraEditarRepresentante','n');">Agregar Nuevo Representante</button>
        </td>
	</tr>
<?php if($datos==1) {?>
<?php while($representt=mysqli_fetch_array($result)){?>
	<tr>
        <td>
        	<button title="clic para entrar.." onclick="gestionarRepresentante(<?php echo $representt['idrepresentante']?>,'mostraEditarRepresentante','rse');"><?php echo $representt['apellidoRe']?>&nbsp<?php echo $representt['nombreRe']?></button>
        </td>
        <td>
        	<button title="clic para entrar.." onclick="adminRegistrarEstablecimiento(<?php echo $representt['idrepresentante']?>);">Agregar Establecimiento</button>
        </td>
	</tr>
<?php } ?>
</table>
<?php } ?>