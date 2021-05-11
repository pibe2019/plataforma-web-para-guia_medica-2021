<?php 
	include('conexion.php');
    $cn= Conectarse();
    $codigoUsuarioRepresentante = $_GET["codigo"];
    $virgen = $_GET["virgen"];
    $mostrar='no';
    	if($virgen == 'si') {
    $nombre = $_GET["nombre"];
    $tipo = $_GET["tipo"];
    $direccion = $_GET["direccion"];
    $longitud = $_GET["longitud"];
    $latitud = $_GET["latitud"];
    $direccionWeb = $_GET["direccionWeb"];
    $fb = $_GET["fb"];
    $numeroAtencion = $_GET["numeroAtencion"];
    $whatssap = $_GET["whatssap"];
    $email = $_GET["email"];
    $numeroEmergencia = $_GET["numeroEmergencia"];
    $licenciaFuncionamiento = $_GET["licenciaFuncionamiento"];
    $descripcionServicios = $_GET["descripcionServicios"];
    $sqlverificarCorreo="select * from establecimientodesalud where correoInstitucionalEstablecimiento='$email' and estadoEstablecimiento='a' ";
    $resultVerificacion=mysqli_query($cn,$sqlverificarCorreo);
    $nf=$resultVerificacion->num_rows;/*cuenta el numero de filas*/
    if ($nf==0) {
         $sql="insert into establecimientodesalud (nombreEstablecimiento,tipoEstablecimiento, direccionEstablecimiento, longitudEstablecimiento, latitudEstablecimiento, paginawebEstablecimiento, facebookEstablecimiento, numeroDeAtencionEstablecimiento, whatssapEstablecimiento, correoInstitucionalEstablecimiento, numeroDeEmergenciaEstablecimiento, licenciaDeFuncionamientoEstablecimiento, descripcionServicioEstablecimiento, codigoUsuarioRepresentante) values('$nombre','$tipo','$direccion','$longitud','$latitud','$direccionWeb','$fb','$numeroAtencion','$whatssap','$email','$numeroEmergencia','$licenciaFuncionamiento','$descripcionServicios', '$codigoUsuarioRepresentante')";
         $result=mysqli_query($cn,$sql);
         if ($result){ 
            // echo 1;/*si registro*/
             $mostrar='si';
         }else echo 0;
    }else echo 11; //ejecuta en caso si existan registros con el correo
    }
    $sqle="SELECT * FROM especialidades WHERE estadoEspecialidad='a'";
    $resulte=mysqli_query($cn,$sqle);
	?>
    <div class="contenedorAddEspecialidaPorPrimeraVez">
        <h4>Selecciona las especialidades de su Establecimiento de Salud</h1>
    <?php
    if ($virgen==$mostrar) {      
    while ($rslistar=mysqli_fetch_array($resulte)) {
    ?>
    <form id="registrar" name="registrarfor">
            <!--<input type="text" id="nombre" placeholder="nombre de especialidad" class="input" required="true" onKeyPress="return soloLetras(event)" maxlength="30"><br> -->          
    <label><input type="checkbox" name="checkboxx[]" id="ve" value="<?php echo $rslistar["codigoEspecialidad"]; ?>" class="datoInput">&nbsp;<?php echo $rslistar["nombreEspecialidad"]; ?></label>
     <?php } ?>
    <!--
    <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
    <label for="vehicle2"> I have a car</label><br>-->
    <input type="hidden" id="codigo" value="<?php echo $codigoUsuarioRepresentante; ?>">
    <div id="cajadelboton">
    <input id="botonGuardarSeguir" type="button" value="Guardar y seguir" onclick="validarIngresoEspecialidad(registrar);">
    </div>
    <!--<input href="#" type="submit" value="Guardar y seguir">-->
    </form>
    <?php  }  ?>
        </div>