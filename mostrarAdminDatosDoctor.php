<?php
    SESSION_START();
    include('conexion.php');
    $cn= Conectarse();
    if (isset($_SESSION["codEstablecimientoAdmin"])) { 
        //SELECCIONARA DOCTOTRES ACTIVO Y eliminados x del establecimiento(eliminados x el representante)
        $docDelEstablecimiento=mysqli_query($cn,"call selectDocEstablecimiento('$_SESSION[codEstablecimientoAdmin]')");
        //$cn->next_result();
        //$nf=$docDelEstablecimiento->num_rows;//cuenta el numero de filas
        $cn->close();//ciera la coneccion
    }
?>

<script type="text/javascript">
    //"\u00F1"
        function soloNumeros(e){
        var key = window.Event ? e.which : e.keyCode
        return (key >= 48 && key <= 57)}
        function soloPrecio(e){
        var key = window.Event ? e.which : e.keyCode
        return ((key >= 48 && key <= 57) || key == 46 || key == 44)}
         function soloLetras(e){
        var key = window.Event ? e.which : e.keyCode
        return ((key < 48 || key > 57) && (key < 91 || key > 95) && (key < 123 || key > 126) && (key < 33 || key > 45))}
        /*function soloLetras(e){
        var key = window.Event ? e.which : e.keyCode
        return ((key >= 65 && key <= 90) || (key >= 97 && key <= 122) || key == 32 )}*/
         function unaLetraEstado(e){
        var key = window.Event ? e.which : e.keyCode
        return (key == 97 || key == 100)}
        function unaLetraMostrarEst(e){
        var key = window.Event ? e.which : e.keyCode
        return (key == 115 || key == 110)}
</script>
<div id="mostraModelDoctor" class="modalDoc"></div><!--antes agregarDoc-->
<TABLE BORDER=1 CELLSPACING=1 CELLPADDING=1 WIDTH="60%">
    <tr>
        <td align="center" colspan="2">ACCIONES</td>
        <td>Especialidad</td>
        <td>Nombre</td>
        <td>Apellido</td>
        <td>RNE</td>
        <td>CMP</td>
        <!--<td>descripcion de la atencion</td>-->
        <td>Precio Consulta</td>
        <!--<td>Facebook</td>-->
        <TD><button onclick="gestionarAdminDoctor('ag',0);">Agregar<br/>Doctor</button></TD>
    </tr>
<?php
while ($listardoctores=mysqli_fetch_array($docDelEstablecimiento)) {
?>  
    <TR class=" <?php echo ($listardoctores["estadoDoctor"]=='a')?'color-habilitado':'color-desabilitado' ?>">
        <input type="hidden" name="codEstablecimiento[]" class="codEstablecimientoInput" required="true">
        <input type="hidden" name="codEspecialidad[]" class="codEstablecimientoInput" required="true">
        <input type="hidden" name="codestadoDoctor[]" class="codEstablecimientoInput" required="true">
        <input type="hidden" name="codDoctor[]" class="codEstablecimientoInput" required="true">
        <TD><input type="button" value="modificar"class="inputt" onclick="gestionarAdminDoctor('ed','<?php echo $listardoctores['codigoDoctor'] ?>');"></TD>
        <TD><input type="button" value="eliminar"class="inputt" onclick="gestionarAdminDoctor('el','<?php echo $listardoctores['codigoDoctor'] ?>');"></TD>
        <TD><?php echo $listardoctores['nombreEspecialidad'] ?></TD>
        <TD><?php echo $listardoctores["nombreDoctor"]; ?></TD>
        <TD><?php echo $listardoctores["apellidoDoctor"]; ?></TD>
        <TD><?php echo $listardoctores["rneDoctor"]; ?></TD>
        <TD><?php echo $listardoctores["numColegiaturaDoctor"]; ?></TD>
        <!--<TD><?php echo $listardoctores["descripcionTipoAtencionDoctor"] ?></TD>-->
        <TD><?php echo $listardoctores["precioAtencionDoctor"]; ?></TD>
        <!--<TD><?php echo $listardoctores["facebookDoctor"]; ?></TD>-->
        <?php
        if ($listardoctores["mostrarDoctor"]== 's') { ?>
              <td class=" <?php echo ($listardoctores["mostrarDoctor"]=='s')?'color-azul':'sin-rojo' ?>"><input type="button" value="Desabilitar" onclick="cambiarAdminMostrarDoctor('<?php echo $listardoctores['codigoDoctor'] ?>','n');"></td>
        <?php } else{ ?>
              <td class=" <?php echo ($listardoctores["mostrarDoctor"]=='s')?'color-azul':'color-rojo' ?>"><input type="button" value="Habilitar" onclick="cambiarAdminMostrarDoctor('<?php echo $listardoctores['codigoDoctor'] ?>','s');"></td>
        <?php } ?>
        
    </TR>
<?php } ?>
<!--<link rel="stylesheet" type="text/css" href="css/gestionDatosEstablecimeintoSalud.css">-->


</TABLE>