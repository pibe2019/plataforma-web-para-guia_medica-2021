		<?php SESSION_START();?>
		<?php 
	include('conexion.php');
    $cn= Conectarse();
    $codigoUsuarioRepresentante = $_SESSION["idRepresentante"];
    $sql="select codigoEstablecimiento from establecimientodesalud where codigoUsuarioRepresentante='$codigoUsuarioRepresentante' and estadoEstablecimiento='a' ";
    $result=mysqli_query($cn,$sql);
    $resuestablecimiento=mysqli_fetch_array($result);
	?>
<script type="text/javascript" src="js/administrarEstablecimientoDeSaludUser.js"></script>
	<?php
                   if ($resuestablecimiento) { 
	                 $_SESSION["idEstablecimiento"]=$resuestablecimiento['codigoEstablecimiento']; ?>
                     <script>
	                    	//entro('menuOpciones.php','mostrarMenu',codigo);
	                   //window.onload=function entroUsuario(){
	                   //window.location.href="adminEstablecimientoSalud.php";}   
	                    </script>	                    	
	                 <table cellpadding="0" cellspacing="5" class="tablePrincipal table2" border="1">
		              <!--<thead>
			            <td align="center" colspan="5" class="detalle">&nbsp;MENU DE OPCIONES PARA GESTIONAR TU INFORMACION&nbsp;</td>
		              </thead>-->
		              <tbody id="tbody">
			            <td align="center" id="td1">
				        <button href="#" class="enlace" id="afecta1" onclick="cagarOpcionUrl('mostrarDatosEstablecimiento.php','detallemenu',codigo);">&nbsp; Establecimiento de salud&nbsp;</button>
			            </td>
			            <td align="center" id="td2">
				        <button href="#"class="enlace" id="afecta2" onclick="cagarOpcionUrl('mostrarDatosEspecialidades.php','detallemenu',codigo);">&nbsp;Especialidades&nbsp;</button>
			            </td>
			            <td align="center" id="td3">
				        <button class="enlace" id="afecta3" onclick="cagarOpcionUrl('mostrarDatosDoctor.php','detallemenu',codigo);">&nbsp;Doctor&nbsp;</button>
			            </td>
		              </tbody>
	                </table>	                      
	                <div id="detallemenu" align="center"></div>
                     <?php 
                     echo "<script>cambiarStyle();</script>";
                 } else{ 
	                    ?>
	                    <form id="registrar">
			<input type="text" id="nombre" placeholder="nombre de establecimiento" class="input" required="true" onKeyPress="return soloLetras(event)" maxlength="60"><br>
			<!--<input type="text" id="tipo" placeholder="tipo (publico o privado)" class="input" required="true"><br>-->
			<select id='tipo' name='tipo'><!--form="registrar" (se coloca dentro del select, si es que estuviera fuera del form)-->
                    <option value="">seleccione tipo de establecimiento</option>
                    <option value="publico">Publico</option>
                    <option value="privado">Privado</option>
            </select></br>
			<input type="text" id="direccion" placeholder="direccion" class="input" required="true" maxlength="100"><br>
			<input type="text" id="longitud" placeholder="longitud" class="input" required="true" maxlength="20"><br>
			<input type="text" id="latitud" placeholder="latitud" class="input" required="true" maxlength="20"><br>
			<input type="url" id="direccionWeb" placeholder="pagina web" class="input" maxlength="100"><br>
			<input type="text" id="fb" placeholder="facebook" class="input" maxlength="100"><br>
			<input type="text" id="numeroAtencion" placeholder="numero de atencion" class="input" maxlength="15" minlength="9" onKeyPress="return soloNumeros(event)"><br>
			<input type="text" id="whatssap" placeholder="whatssap" class="input" maxlength="9" minlength="9" onKeyPress="return soloNumeros(event)"><br>
			<input type="email" id="correoInstitucional" placeholder="correo institucional" class="input" maxlength="45"><br>
			<input type="text" id="numeroEmergencia" placeholder="numero de emergencia" class="input" onKeyPress="return soloNumeros(event)" maxlength="15"><br>
			<input type="text" id="licenciaFuncionamiento" placeholder="licencia de funcionamiento" class="input"maxlength="20"><br>
			<textarea type="text" id="descripcionServicios" placeholder="descripcion de servicios" class="input" required="true" maxlength="300"></textarea> <br>
			<input type="button" value="Ingresar y seguir"class="inputt" onclick="validarIngreso(registrar,codigo);">
		    </form>
                 <?php } ?> 
                 <footer>Rodriguez Cortez Proyecto de Tesis &copy: 2021</footer>

















