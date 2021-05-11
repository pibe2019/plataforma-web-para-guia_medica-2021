<?php 
	include('conexion.php');
    $cn= Conectarse();
    $codigoUsuario  = $_POST["codigo"];
    $virgen = $_POST["virgen"];
        $sql="select codigoEstablecimiento from establecimientodesalud where codigoUsuarioRepresentante='$codigoUsuario' and estadoEstablecimiento='a' ";
        $result=mysqli_query($cn,$sql);
        $nf=$result->num_rows;//cuenta el numero de filas
        $codigoEstablecimiento=mysqli_fetch_array($result);
        $codigoEstablecimient=$codigoEstablecimiento["codigoEstablecimiento"];
    if($virgen == 'si') {
    $checkbox = $_POST["checkboxx"];
    //$codigo   = $_GET['codigo'];
    //echo "-----:",$codigoUsuario,"---";
    //echo "codigo establecimiento:",$codigoEstablecimient;
    foreach ($checkbox as $key => $value) {
        //echo "llave :",$key,"valor :",$value;
    	$sql="INSERT INTO establecimientodesaludespecialidades set codigoEspecialidad='$value', codigoEstablecimiento='$codigoEstablecimient' ";
    	$result=mysqli_query($cn,$sql);
       }
    }    
    $rsespecialidad="select esp.nombreEspecialidad, esp.codigoEspecialidad from especialidades as esp inner join establecimientodesaludespecialidades as est on esp.codigoEspecialidad=est.codigoEspecialidad where est.codigoEstablecimiento='$codigoEstablecimient' ";
    $especialidad= mysqli_query($cn, $rsespecialidad);
	?>
    <script type="text/javascript">
        var codigo =  <?php echo $codigoEstablecimient ?>;
        function soloNumeros(e){
        var key = window.Event ? e.which : e.keyCode
        return (key >= 48 && key <= 57)}
        function soloPrecio(e){
        var key = window.Event ? e.which : e.keyCode
        return ((key >= 48 && key <= 57) || key == 46 || key == 44)}
        function soloLetras(e){
        var key = window.Event ? e.which : e.keyCode
        return ((key >= 65 && key <= 90) || (key >= 97 && key <= 122))}
     </script>

     <div class="contenedorAddDoctorPrimeraVez">
        <h4>solo necesitar registrar 1 doctor por ahora</h4>
    <form id="registrarDoc">
        <label>Especialidad
        <select name="especialidad" id="especialidad">
            <?php while ($rsespecialidad=mysqli_fetch_array($especialidad)) {?>
            <option value="<?php echo $rsespecialidad['codigoEspecialidad'] ?>">
                <?php echo $rsespecialidad['nombreEspecialidad'] ?>
            </option>
            <?php } ?>
        </select></label>
            <input type="text" id="nombre" placeholder="nombre del doctor" title="nombre del doctor" required="true" onKeyPress="return soloLetras(event)" maxlength="50">
            <input type="text" id="apellido" placeholder="apellido del doctor" title="apellidos del doctor" required="true" maxlength="50" onKeyPress="return soloLetras(event)">
            <input type="number" id="edad" placeholder="edad" title="edad del doctor" required="" maxlength="2" onKeyPress="return soloNumeros(event)">
            <input type="text" id="colegiatura" placeholder="numero de colegiatura" title="ºN colegiatura" maxlength="6" onKeyPress="return soloNumeros(event)">
            <textarea type="text" id="descripcionAtencion" placeholder="descripcion del tipo de atencion" title="descripcion del tipo de atención" maxlength="300"></textarea>
            <input type="text" id="precio" placeholder="precion consulta" title="precio de la consulta" onKeyPress="return soloPrecio(event)">
            <textarea type="text" id="horario" placeholder="horarios de atencion, porfavor coleque un '*' seguido con el dia de la semana, ejemplo: *lunes=...." title="horarios de atencion" maxlength="300"></textarea>
            <input type="button" value="Ingresar y seguir"class="inputt" onclick="validarIngresoDoctor(registrarDoc,codigo);">
            </form>
     </div>