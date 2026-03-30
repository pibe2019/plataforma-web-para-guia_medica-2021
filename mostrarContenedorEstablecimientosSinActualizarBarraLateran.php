<?php
include('conexion.php');
$cn= conectarse();
?>
<?php 
$sqlEstablecimiento="SELECT e.codigoEstablecimiento, e.nombreEstablecimiento, e.codigoRe, e.mostrarEstablecimiento, r.nombreRe, r.apellidoRe, r.estadoRe from establecimientodesalud as e join representante as r on r.codigoRe= e.codigoRe";
$resultEsta=mysqli_query($cn,$sqlEstablecimiento);
?>
<div>
<select  id="seleccion" onchange="filtroRepresentante();">
	<option>seleccione filtro</option>
	<option value="representante">mostrar Representante sin registro de establecimiento</option>
    <option value="establecimientoRepresentante">mostrar Establecimientos con su Representante</option>
</select>
<div id="busqueda">
<table cellspacing="5">
    <tr>
    	<th></th>
		<th>Nombre Establecimientos</th>
		<th>Nombre Representante</th>
	</tr>
<?php while($reEstablecimientos=mysqli_fetch_array($resultEsta)){?>
	<tr>
		<td>
			<button  title="clic para editar, eliminar o agregar doctores y especialidades al establecimiento.." onclick="menuEstablecimiento( <?php echo $reEstablecimientos['codigoEstablecimiento']?>,'<?php echo $reEstablecimientos['nombreEstablecimiento']?>');">Administrar&nbsp</button>
		</td>
        <td>
        	<?php if($reEstablecimientos['mostrarEstablecimiento']=='s'){?>
        	<button style="color: #00AAFF;"  title="clic para entrar.." onclick="gestionarEstablecimiento(<?php echo $reEstablecimientos['codigoEstablecimiento']?>);"><?php echo $reEstablecimientos['nombreEstablecimiento']?>&nbsp</button>
        	<?php }else{?>
        	<button style="color: #FE8A71;"  title="clic para entrar.." onclick="gestionarEstablecimiento(<?php echo $reEstablecimientos['codigoEstablecimiento']?>);"><?php echo $reEstablecimientos['nombreEstablecimiento']?>&nbsp;</button>
        <?php }?>
        </td>
        <td>
        	<?php if($reEstablecimientos['estadoRe']=='a'){?>
        	<button style="color: #00AAFF;" title="clic para entrar.." onclick="gestionarRepresentante(<?php echo $reEstablecimientos['codigoRe']?>,'mostraEditarRepresentante','rce');"><?php echo $reEstablecimientos['apellidoRe']?>&nbsp<?php echo $reEstablecimientos['nombreRe']?></button>
        	<?php }else{?>
        		<button style="color:#FE8A71;" title="clic para entrar.." onclick="gestionarRepresentante(<?php echo $reEstablecimientos['codigoRe']?>,'mostraEditarRepresentante','rce');"><?php echo $reEstablecimientos['apellidoRe']?>&nbsp<?php echo $reEstablecimientos['nombreRe']?></button>
        <?php }?>
        </td>
	</tr>
<?php } ?>
</table>
</div>
</div>