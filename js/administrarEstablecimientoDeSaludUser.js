	/*document.addEventListener('DOMContentLoaded',cargar);
	function cargar(){
		var idcargar=document.getElementById("loader");
		idcargar.fadeOut("slow");
		//$(".loader").fadeOut("slow");
	}*/ 	
	
window.onload = function (){
const btnToggle = document.querySelector('.toggle-btn');
btnToggle.addEventListener('click',function(){
    document.getElementById("sidebar").classList.toggle('active');
    document.querySelector('#mostrarMenu').classList.toggle('mostrarMenu-expande');
    document.querySelector('#foto').classList.toggle('foto-expande');
    document.querySelector('#a').classList.toggle('atras');
    document.querySelector('#lineabaja').classList.toggle('lineaCorre');    
})
}

/*manipulo la etiqueta 'a' cuando pasa el cursor(parecido al :hover en css) ,*/
document.addEventListener('DOMContentLoaded',cambiarStyle);
function cambiarStyle(){
	cambiarStyle1();
	cambiarStyle2();
	cambiarStyle3();
}

function cambiarStyle1(){
	var sobremi = document.getElementById("td1");
	var afectado = document.getElementById("afecta1");

	sobremi.addEventListener("mouseover", () => {
  afectado.className = "enlacee";
}, false)
sobremi.addEventListener("mouseout", () => {
  afectado.className = "enlace";
}, false)
}

function cambiarStyle2(){
	var sobremi2 = document.getElementById("td2");
	var afectado2 = document.getElementById("afecta2");

	sobremi2.addEventListener("mouseover", () => {
  afectado2.className = "enlacee";
}, false)
sobremi2.addEventListener("mouseout", () => {
  afectado2.className = "enlace";
}, false)
}
function cambiarStyle3(){
	var sobremi3 = document.getElementById("td3");
	var afectado3 = document.getElementById("afecta3");
	sobremi3.addEventListener("mouseover", () => {
  afectado3.className = "enlacee";
}, false)
sobremi3.addEventListener("mouseout", () => {
  afectado3.className = "enlace";
}, false)
}
/*
for (var i = 0; i < inputs.length; i++) {
	inputs[i].addEventListener('keyup', function() { va a escuchar un evento (keyup-> q es cuando termino de escribir(cuando suelto una techa))
		if(this.value.length>=1){
			this.nextElementSibling.classList.add('fijar');
		} else{
			this.nextElementSibling.classList.remove('fijar');
		}
	});
    
} 
*/
//para mostrar el menu de opciones despues que se logea si ya registro la informacion antes
function entro(url,contenedor,codigo){
	//document.write('Voy a ser un genio en JavaScript');
	var url=url;
	var contenedor=contenedor;
    $.get(url,{
    	codigo:codigo
    },function(data){
	    $("#"+contenedor).html(data);
	});
	
}
function cagarOpcionUrl(url,contenedor,codigo){//#####################################################################
	//document.write('Voy a ser un genio en JavaScript')
	localStorage.setItem('codigouser',codigo);
	localStorage.setItem('url',url);
	localStorage.setItem('contenedor',contenedor);
	var url=url;
	var contenedor=contenedor;
    $.post(url,{
    	codigo:codigo
    },function(data){
	    $("#"+contenedor).html(data);
	});
}

(() => {//se ejecuta si se actualiza la pagina en los formularios con informacion en q se encuentre menu de opciones
	localStorage.removeItem('codigo nuevaEspecialidad');
    const codigoLocalStorageuser = localStorage.getItem('codigouser');
    const codigoLocalStorageurl = localStorage.getItem('url');
    const codigoLocalStoragecontenedor = localStorage.getItem('contenedor');
    if(codigoLocalStorageuser != null){
    (function opcion(){
	  var cod=codigoLocalStorageuser;
	  //var virgen = 'no';
      $.get(codigoLocalStorageurl,{
    	codigo:cod
    	//virgen:virgen
      },function(data){
	    $("#"+codigoLocalStoragecontenedor).html(data);
	});	
  })();
 }

})();

(() =>{
	const codigoLocalStorageCodigoUser = localStorage.getItem('codigoUsuariooo');
    const codigoLocalStorageurlUsuario = localStorage.getItem('urlUsuario');
	const codigoLocalStorageuserOpcionContenedorDatosUsuario= localStorage.getItem('contenedorDatosDeUsuario');
   if (codigoLocalStorageuserOpcionContenedorDatosUsuario != null) {
   	mostrarDatosUsuario(codigoLocalStorageCodigoUser,codigoLocalStorageuserOpcionContenedorDatosUsuario


   		);
   	/*$.post(codigoLocalStorageuserOpcionContenedorDatosUsuario,{
   		codUsuario:codigoLocalStorageCodigoUser
      },function(data){
	    $("#"+codigoLocalStorageContenedorUsuario).html(data);
	});	*/

   }

})();
//const nombre= 'tonioe';
//localStorage.setItem('nombre clave',nombre);
//const nombreLocalStorage = localStorage.getItem('nombre clave');
//console.log(nombreLocalStorage);

//localStorage.removeItem('nombre clave');

(() => {//se ejecuta si se actualiza la pagina en el formulario especialidades, doctor(formulario virgenes)
	const codigoLocalStorage = localStorage.getItem('codigo clave');
	const codigoLocalStorage2 = localStorage.getItem('codigo clave2');
	//const codigoLocalStorage3 = localStorage.getItem('codigo clave3');
    //console.log(codigoLocalStorage); 
if(codigoLocalStorage != null){
(function formulario2(){
	//var mostrarConActualizar='si';
	var cod=codigoLocalStorage;
	var virgen = 'no';
    $.get("registrarEstablecimientoBd.php",{
    	codigo:cod,
    	virgen:virgen
    },function(data){
	    $("#mostrarMenu").html(data);
	});	
  })();
 }
 if(codigoLocalStorage2 != null){
(function formulario3(){
	var cod=codigoLocalStorage2;
	var virgen = 'no';
    $.post("registrarEspecialidadBd.php",{
    	codigo:cod,
    	virgen:virgen
    },function(data){
	    $("#mostrarMenu").html(data);
	});	
  })();
 }
  /*if(codigoLocalStorage3 != null){
(function formulario4(){
	var cod=codigoLocalStorage3;
	var virgen = 'no';
    $.post("registrarDoctorBd.php",{
    	codEstablecimiento:cod,
    	virgen:virgen
    },function(data){
	    $("#mostrarMenu").html(data);
	});	
  })();
 }*/
})();
//captura el evento cuando seleccionas la foto , archivo u imagen,
/*var file;
var imu=document.getElementById('imagene');
	imu.addEventListener('change',(e) => {
		//alert("datoImagen : "+e.target.files[0]);
		//console.log(e.target.files[0]); 
		file=e.target.files[0];
	});*/
///////////////formulario virgen establecimiento////////////////////////////
var _URL = window.URL || window.webkitURL;
var ancho=0;
var alto=0;
function displayPreview(files) {
   var file = files[0];  
   var img = new Image();
   //var sizeKB = file.size / 1024;
   img.onload = function() {
   	ancho=img.width;
   	alto=img.height;
      //$('#imagenPrevia').append(img);
      //alert("Size: " + sizeKB + "KB\nWidth: " + img.width + "\nHeight: " + img.height);
   }
   img.src = _URL.createObjectURL(file);
}
function validarIngreso(registrar,cod){
    vali=validarInputs();
    if(vali==true){
     registrar(cod);
    //enviar2(contenedor);
    }
}
function registrar(cod){//OTRA FORMA DE MANDAR DATOS AL PHP CON AJAX
	var formData=new FormData();
	formData.append('codigo',cod);
	var virgen = 'si';
	formData.append('virgen',virgen);
	var nombre    =$('#nombre').val().trim();
	formData.append('nombre',nombre);
	var tipo      =$('#tipo').val();
	formData.append('tipo',tipo);

	var direccion =$('#direccion').val().trim();
	formData.append('direccion',direccion);
	var longitud  =$('#longitud').val().trim();
	formData.append('longitud',longitud);
	var latitud   =$('#latitud').val().trim();
	formData.append('latitud',latitud);
	var direccionWeb =$('#direccionWeb').val().trim();
	formData.append('direccionWeb',direccionWeb);
	var fb        =$('#fb').val().trim();
	formData.append('fb',fb);

	var numeroAtencion   =$('#numeroAtencion').val().trim();
	formData.append('numeroAtencion',numeroAtencion);
	var whatssap     =$('#whatssap').val().trim();
	formData.append('whatssap',whatssap);
    var email        =$('#correoInstitucional').val().trim();
    formData.append('email',email);
	var numeroEmergencia =$('#numeroEmergencia').val().trim();
	formData.append('numeroEmergencia',numeroEmergencia);
	var licenciaFuncionamiento =$('#licenciaFuncionamiento').val().trim();
	formData.append('licenciaFuncionamiento',licenciaFuncionamiento);
	var descripcionServicios   =$('#descripcionServicios').val().trim();
formData.append('descripcionServicios',descripcionServicios);
var files   =$('#imagene')[0].files[0];
formData.append('file',files);
$.ajax({
	url:'registrarEstablecimientoBd.php',
	type: 'post',
  data: formData,
  contentType: false,
  processData: false
}).done(function(data){
	//alert('respuesta respinse:'+data);	
	if (data == 0){
		var mensj="Error, comuniquese con el admin";
		var estado="error";
		//alert('');
	} 	
	if (data == 11) {
		var mensj="ingrese otro correo electronico por que este ya esta registrado";
		var estado="warning";
	}
	if (data != 0 && data != 11) {
		var mensj="datos del establecimiento registrados..."; 
		var estado="success";
		//alert('datos del establecimiento registrados...');
		localStorage.setItem('codigo clave',cod);
		$("#mostrarMenu").html(data);
	}
		swal({
      	text:mensj,
      	icon:estado,
      });
});
}

function validarInputs(){//el identificador de los inputs son los 'id'
	var nombre    =$('#nombre').val().trim();
	var tipo      =$('#tipo').val();
	var direccion =$('#direccion').val().trim();
	var longitud  =$('#longitud').val().trim();
	var latitud   =$('#latitud').val().trim();
	var direccionWeb =$('#direccionWeb').val().trim();
	var fb        =$('#fb').val().trim();
	var numeroAtencion   =$('#numeroAtencion').val().trim();
	var whatssap     =$('#whatssap').val().trim();
    var email        =$('#correoInstitucional').val().trim();
	var numeroEmergencia =$('#numeroEmergencia').val().trim();
	var licenciaFuncionamiento =$('#licenciaFuncionamiento').val().trim();
	var descripcionServicios   =$('#descripcionServicios').val().trim();
	//var imagenAlto   =$('#imagene')[0].files[0];
	var expresionLetras = /^[A-Z áéíóúÁÉÍÓÚäëïöüÄËÏÖÜàèìòùÀÈÌÒÙ\u00D1\u00F1]+$/i;//acepta 'ñ'
	var expresionEmergenAtencion=  /^[0-9+]+$/;//Nº emergencia/atencion sin especios
	var expresionWhatssap=  /^[0-9]+$/;//whatssap sin espacios
	var expresion= /\w+@\w+\.+[a-z]/;//email
	var lonLat = /^-?[0-9]+([,.][0-9]+)?$/g;//longitud
	var lonLat2 = /^-?[0-9]+([,.][0-9]+)?$/g;//latitud
	var mensj="\n";
	 ok=true;
  var resultLong = lonLat.test(longitud);
  var resultLat = lonLat2.test(latitud);
   //console.log('longitud: '+resultLong+' latitud: '+resultLat+' dato:'+latitud);
	 if (nombre=="") {
		mensj+="falta ingresar nombre \n"
		ok=false;
	}else if(!expresionLetras.test(nombre)){
		mensj +="verifique Nombre \n"
		ok=false;
	}
	if (tipo=="") {
		mensj+="seleccione tipo de establecimiento \n"
		ok=false;
	}
	if (direccion=="") {
		mensj+="falta ingresar direccion \n"
		ok=false;
	}
	if (longitud=="") {
		mensj+="falta ingresar longitud \n"
		ok=false;
	}else if(!resultLong){
		mensj+="longitud incorrecta\n"
		ok=false;
	}
	if (latitud=="") {
		mensj+="falta ingresar latitud \n"
		ok=false;
	}else if(!resultLat){
		mensj+="latitud incorrecta\n"
		ok=false;
	}
	/*
	if (direccionWeb=="") {
		mensj+="falta ingresar la direccion web \n"
		ok=false;
	}
	if (fb=="") {
		mensj+="falta ingresar el facebook \n"
		ok=false;
	}*/
	if (numeroAtencion) {
		if(numeroAtencion.length<6 || !expresionEmergenAtencion.test(numeroAtencion)){
		mensj+="revise número de atención \n"
		ok=false;
		}
	}
	if (whatssap) {
		if(whatssap.length<9 || !expresionWhatssap.test(whatssap)){
		mensj+="revise número de whatssap \n"
		ok=false;
		}
	}
	if (numeroEmergencia) {
		if(numeroEmergencia.length<6 || !expresionEmergenAtencion.test(numeroEmergencia)){
		mensj+="revise número de emergencia \n"
		ok=false;
		}
	}
	/*if (licenciaFuncionamiento=="") {
		mensj+="falta ingresar licencia \n"
		ok=false;
	}*/
		if (email!="") {
		//mensj+="falta ingresar correo \n"
		//ok=false;
		if (!expresion.test(email)) {
		mensj +="CORREO no es valido \n"
		ok=false;
	  }
	}
	if (descripcionServicios=="") {
		mensj+="falta ingresar descripcion de servicios \n"
		ok=false;
	}
	if(ancho<alto){
		mensj+="seleccione una imagen rectangular \n"
		ok=false;
	}

	 if (ok==false) {
      //alert(mensj);
      swal({
      	text:mensj,
      	icon:"warning",
      });
    }
    return ok;
}
/////////////////////////////////////////////Formularios virgen////////////////////////////////////////////////////////
// especialidad///////////////////////
function validarIngresoEspecialidad(registrar){
	var contador  = 0;
	var virgen    = 'si';
	var codigo    = $('#codigo').val();

	var arrayInput = new Array();
	var inputsValues = document.getElementsByClassName('datoInput');
	namesValue = [].map.call(inputsValues,function(dataInput){
		if(dataInput.checked){
			contador++;
		arrayInput.push(dataInput.value);
	}
	});	
	arrayInput.forEach(function(inputsValues){
		//console.log("datos: "+arrayInput);
	})
//var check= document.getElementById("codigoid").value;
//var muestra= check.getAttribute("codigoo");

	//var check=document.getElementsByName('codigoo').value;
	//check= document.forms['registrar'];
	//var elemento= check.elements['codigoo'];
	//var check= document.elements['checkboxx[]'];
	//alert(cod);
    //vali=validarInputsEspecialidad();
    //var codigo    =$('#codigoid').val();
    //var codigoEspecialidad=[];
     //codigoEspecialidad    =$('#ve').attr('name');
    //var codes= codigoEspecialidad.split("[]",1);
   // alert(codigo);
if(contador > 0){
	localStorage.removeItem('codigo clave');////////////////////////////////aaaaaaaaaaa
	localStorage.setItem('codigo clave2',codigo);
    $.post("registrarEspecialidadBd.php",{
    	virgen    :virgen,
    	codigo    : codigo,
	    checkboxx : arrayInput
	},function (data){
		swal({
      	text:"especialidades registradas..",
      	icon:"success",
        });
			$("#mostrarMenu").html(data);
		
	});
}else {
	swal({
      	text:"seleccione almenos una especialidad",
      	icon:"warning",
        });
}
}
/////DOCTOR/////////////////////
function validarIngresoDoctor(registrar,codEstablecimiento){
	//alert(cod);
    vali=validarInputsDoctor();
    if(vali==true){
     registrarDoctor(codEstablecimiento);//registrar de formulario virgen
    //enviar2(contenedor);
    }
}
function registrarDoctor(codEstablecimiento){

	//localStorage.setItem('codigo clave3',codEstablecimiento)
	var codEspecialidad  =$('#especialidad').val();
	var virgen = 'si';
	var nombre    =$('#nombre').val().trim();
	var apellido  =$('#apellido').val().trim();
	var edad      =$('#edad').val().trim();
	var numeroColegiatura   =$('#colegiatura').val().trim();// reguntar si todo los doctores son colegiados
	var descripcionAtencion =$('#descripcionAtencion').val().trim();
	var precioConsulta      =$('#precio').val().trim();
	var instagram  =$('#idinstagram').val().trim();
	var facebook   =$('#idfacebook').val().trim();
	var telefono   =$('#idTelefono').val().trim();
	$.get("registrarDoctorBd.php",{
	codEspecialidad    :codEspecialidad,
	virgen             : virgen,
    codEstablecimiento : codEstablecimiento,
    nombre             : nombre, 
	apellido           : apellido,
	edad               : edad,
	numeroColegiatura  : numeroColegiatura,
	descripcionAtencion: descripcionAtencion,
	precioConsulta     : precioConsulta,
	instagram          : instagram,
	facebook           : facebook,
	telefono           : telefono
	},function (data){
		//alert(data);
		if(data == 0) 
			{
				swal({
      	         text:"el Nº de colegiatura ya se encuentra registrado, si persiste el problema comuniquese con el ADMINISTRADOR",
      	         icon:"warning",
                });
				//alert('Problema, ');
			}
		  else { //alert('entro al else');
		    //localStorage.removeItem('codigo clave2');////////aaaaaaaaaaa
		    $("#mostrarMenu").html(data);
		  }
	});
}

function validarInputsDoctor(){//el identificador de los inputs son los 'id'
	var nombre    =$('#nombre').val().trim();
	var apellido  =$('#apellido').val().trim();
	var RNE      =$('#edad').val().trim();
	var numeroColegiatura   =$('#colegiatura').val().trim();
	var descripcionAtencion =$('#descripcionAtencion').val().trim();
	var precioConsulta      =$('#precio').val().trim();
	var instagram  =$('#idinstagram').val().trim();
	var facebook   =$('#idfacebook').val().trim();
	var telefono   =$('#idTelefono').val().trim();
	
	var expresionLetras = /^[A-Z áéíóúÁÉÍÓÚäëïöüÄËÏÖÜàèìòùÀÈÌÒÙ\u00D1\u00F1]+$/i;//acepta 'ñ'
	var expresionNumeric=  /^[0-9]+$/;//NUMEROS sin especios
	var expresionTelefono=  /^[0-9+]+$/;//NUMEROS telefono
	var expresionPrecioConsulta=/^[0-9-,-.]+$/;
	var mensj="\n";
	 ok=true;

	
	if (nombre=="") {
		mensj+="ingrese nombre... \n"
		ok=false;
	}else if (!expresionLetras.test(nombre)) {
		mensj +="verifique nombre \n"
		ok=false;
	}
	if (apellido=="") {
		mensj+="ingrese apellido \n"
		ok=false;
	}else if (!expresionLetras.test(apellido)) {
		mensj +="verifique apellido \n"
		ok=false;
	}
	if (RNE) {
		if(!expresionNumeric.test(RNE)){
			mensj+="revise el RNE \n"
		    ok=false;
		}else if (RNE < 200 || RNE > 90000){
			mensj+="el RNE no esta dentro del rango válido (200 - 90000) \n"
		    ok=false;
		}
	}/*else{
		if (edad < 16) {
			mensj+="verifique la edad \n"
		    ok=false;
		}
	}*/
	if (numeroColegiatura) {
		if(!expresionNumeric.test(numeroColegiatura)){
			mensj+="revise Nº de colegiatura \n"
		    ok=false;
		}else if (numeroColegiatura < 200 || numeroColegiatura > 90000) {
			mensj+="el Nº de colegiatura no esta dentro del rango válido (200 - 90000) \n"
		    ok=false;
		}
	}
	if (descripcionAtencion=="") {
		mensj+="ingresar el tipo de atencion que brinda \n"
		ok=false;
	}
	if (precioConsulta) {
		if(!expresionPrecioConsulta.test(precioConsulta)){
			mensj+="revisa el precio de consulta \n"
		    ok=false;
		}
	}
	if (telefono!="") {
		if(!expresionTelefono.test(telefono)){
			mensj+="telefono invalido \n"
		ok=false;
		}else if(telefono.length<6 || telefono.length>15){
			mensj+="verifique cantidad de digitos de telefono\n"
		ok=false;
		}
		
	}
	 if (ok==false) {
      //alert(mensj);
      swal({
      	text:mensj,
      	icon:"warning",
      });
    }
    return ok;
}


//despues que se registra x primera ves para que me direccione al inicio
function gestionarUsuario(){
	//localStorage.removeItem('codigo clave3');////////////////////////////////aaaaaaaaaaa
	localStorage.removeItem('codigo clave2');////////aaaaaaaaaaa
	location.href="adminEstablecimientoSalud.php";
}

function cerrarSesion(){
	localStorage.removeItem('urlUsuario');//contenedor usuario
localStorage.removeItem('contenedorDatosDeUsuario');
localStorage.removeItem('codigoUsuariooo');//contenedor usuario


localStorage.removeItem('contenedorDatosDeUsuario');//vista principal- menu principal
localStorage.removeItem('codigo nuevaEspecialidad');//cuando edita el doctor y selecciona nueva especialidad
//localStorage.removeItem('codigo clave3');
localStorage.removeItem('codigo clave2');//para q se mantenga visible el formulario virgen doctor
localStorage.removeItem('codigo clave');//para q se mantenga visible el formulario virgen especialidad
localStorage.removeItem('codigouser');//cuando esta en el formulario establecimiento de salud
localStorage.removeItem('url');//cuando esta en el formulario establecimiento de salud
localStorage.removeItem('contenedor');//cuando esta en el formulario establecimiento de salud
location.href="cerraSesion.php";
}
//para mostrar al usuario sus datos para que los pueda editar
function mostrarDatosUsuario(codUsuario,contenedor){
localStorage.removeItem('codigouser');//para q al actualizar no aparesca ni especialidades o doc oestablecimientos
localStorage.removeItem('url');//
localStorage.removeItem('contenedor');
	$.post("actualizarDatosUsuarioBd.php",{
	codUsuario   : codUsuario
	},function (data){
		localStorage.setItem('codigoUsuariooo',codUsuario);
		localStorage.setItem('urlUsuario','actualizarDatosUsuarioBd.php');
		 localStorage.setItem('contenedorDatosDeUsuario',contenedor);//graba el contenedor q contendralos datos de usuario, se actualiza y se mantiene
		$("#"+contenedor).html(data);
	}); 
}
/*funcion para que se muestre el vista principal q es el 'MENU DE OPCIONES PARA GESTIONAR TU INFORMACION'*/
function mostraVistaPrincipalUsuario(codigUserRepresent){
	localStorage.removeItem('urlUsuario');//contenedor usuario
    localStorage.removeItem('codigoUsuariooo');
	//elimina el dato de los contenedores para volver a mostrar la vista principal aunq se actualice
	localStorage.removeItem('contenedorDatosDeUsuario');
	 $.post("mostrarContenedorEstablecimientoMenuPrincipa.php",{
	 	codUserRepresent : codigUserRepresent
	 },function(data){
	    $("#mostrarMenu").html(data);
	});	
}
//////////////////ENTRA A LA WEB A GESTIONAR LOS DATOS DEL ESTABLECIMIENTO MEDIANTE EL MENU DE OPCIONES////////////////
/////////habilitar botones de edicion de inputs////////////////////
   function habilitarNombre(registrar){
        $(".nombreInput").removeAttr("disabled");
        $(".botonActualizar").removeAttr("disabled");
    }
    function habilitarTipo(registrar){
        $(".tipoInput").removeAttr("disabled");
        $(".botonActualizar").removeAttr("disabled");
    }
    function habilitarDireccion(registrar){
        $(".direccionInput").removeAttr("disabled");
        $(".botonActualizar").removeAttr("disabled");
    }
    function habilitarLongitud(registrar){
        $(".longitudInput").removeAttr("disabled");
        $(".botonActualizar").removeAttr("disabled");
    }
    function habilitarLatitud(registrar){
        $(".latitudInput").removeAttr("disabled");
        $(".botonActualizar").removeAttr("disabled");
    }
    function habilitarDireccionWeb(registrar){
        $(".direccionWebInput").removeAttr("disabled");
        $(".botonActualizar").removeAttr("disabled");
    }

    function habilitarFacebook(registrar){
        $(".facebookInput").removeAttr("disabled");
        $(".botonActualizar").removeAttr("disabled");
    }
    function habilitarNumeroAtencion(registrar){
        $(".numeroAtencioInput").removeAttr("disabled");
        $(".botonActualizar").removeAttr("disabled");
    }
    function habilitarWhatssap(registrar){
        $(".whatssapInput").removeAttr("disabled");
        $(".botonActualizar").removeAttr("disabled");
    }
    function habilitarCorreo(registrar){
        $(".correoInput").removeAttr("disabled");
        $(".botonActualizar").removeAttr("disabled");
    }
    function habilitarNumeroEmergencia(registrar){
        $(".numeroEmergenciaInput").removeAttr("disabled");
        $(".botonActualizar").removeAttr("disabled");
    }
    function habilitarLicenciaFuncionamiento(registrar){
        $(".licenciaFuncionamientoInput").removeAttr("disabled");
        $(".botonActualizar").removeAttr("disabled");
    }
    function habilitarDescripcionDeServicios(registrar){
        $(".descripcionServiciosInput").removeAttr("disabled");
        $(".botonActualizar").removeAttr("disabled");
    }
    function habilitarSeleccionImagen(registrar){
        $(".imagenInput").removeAttr("disabled");
        $(".botonActualizar").removeAttr("disabled");
    }
    ///// actualizar informacion de establecimiento de salud
    function actualizarEstablecimiento(actualizar,codigo,bits){
    var vali=validarInputsEstablecimiento();
    if(vali==true){
     registrarActualizacionEstablecimiento(codigo,bits);
    //enviar2(contenedor);
    }
    }

    function registrarActualizacionEstablecimiento(codigo,bits){
    	var formData=new FormData();
  formData.append('codigo',codigo);
  formData.append('bits',bits);
	var codEstablecimiento =$('#codEstablecimient').val();
	formData.append('codEstablecimiento',codEstablecimiento);
  var nombre    =$('#nombre').val().trim();
  formData.append('nombre',nombre);
	var tipo      =$('#tipo').val();
	formData.append('tipo',tipo);
	var direccion =$('#direccion').val().trim();
	formData.append('direccion',direccion);
	var longitud  =$('#longitud').val().trim();
	formData.append('longitud',longitud);
	var latitud   =$('#latitud').val().trim();
	formData.append('latitud',latitud);
	var direccionWeb =$('#direccionWeb').val().trim();
	formData.append('direccionWeb',direccionWeb);
	var fb        =$('#fb').val().trim();
	formData.append('fb',fb);
	var numeroAtencion   =$('#numeroAtencion').val().trim();
	formData.append('numeroAtencion',numeroAtencion);
	var whatssap     =$('#whatssap').val().trim();
	formData.append('whatssap',whatssap);
  var email        =$('#correoInstitucional').val().trim();
  formData.append('email',email);
	var numeroEmergencia =$('#numeroEmergencia').val().trim();
	formData.append('numeroEmergencia',numeroEmergencia);
	var licenciaFuncionamiento =$('#licenciaFuncionamiento').val().trim();
	formData.append('licenciaFuncionamiento',licenciaFuncionamiento);
	var descripcionServicios   =$('#descripcionServicios').val().trim();
	formData.append('descripcionServicios',descripcionServicios);
	var files   =$('#imagene')[0].files[0];
	formData.append('file',files);

	$.ajax({
	url:'updateEstablecimientoBd.php',
	type: 'post',
  data: formData,
  contentType: false,
  processData: false
}).done(function(data){
	//alert('respuesta respinse:'+data);
    if(data==1){
    	var mensj="se actualizo con exito";
    	var estado="success";
    }else if(data==2){
    	var mensj="no se pudo actualizar, comuniquese con el administrador";
    	var estado="error";
    }else if(data==3){
    	var mensj="correo ya esta registrado en otro establecimiento, no se puedo registrar";
    	var estado="warning";
    }
    swal({
      	text:mensj,
      	icon:estado,
      });
		//alert(data);
	 	mantenerVistaAlActualizar(); 
});
    }

    function validarInputsEstablecimiento(){
    var nombre         =$('#nombre').val().trim();
	//var tipo           =$('#tipo').val();
	var direccion      =$('#direccion').val().trim();
	var longitud       =$('#longitud').val().trim();
	var latitud        =$('#latitud').val().trim();
	var direccionWeb   =$('#direccionWeb').val().trim();
	var fb             =$('#fb').val().trim();
	var numeroAtencion =$('#numeroAtencion').val().trim();
	var whatssap       =$('#whatssap').val().trim();
    var email          =$('#correoInstitucional').val().trim();
	var numeroEmergencia  =$('#numeroEmergencia').val().trim();
	var licenciaFuncionamiento =$('#licenciaFuncionamiento').val().trim();
	var descripcionServicios   =$('#descripcionServicios').val().trim();
    var expresionLetras = /^[A-Z .áéíóúÁÉÍÓÚäëïöüÄËÏÖÜàèìòùÀÈÌÒÙ\u00D1\u00F1]+$/i;//acepta 'ñ'
	var expresion= /\w+@\w+\.+[a-z]/;//email
	var expresionWhatssap=  /^[0-9+]+$/;//whatssap sin especios
	var expresionEmergenAtencion=  /^[0-9+]+$/;//Nº emergencia/atencion sin especios
	var mensj="\n";
	 ok=true;
    var lonLat2 = /^-?[0-9]+([,.][0-9]+)?$/g;//latitud
	var lonLat = /^-?[0-9]+([,.][0-9]+)?$/g;//longitud
    var resultLong = lonLat.test(longitud);
    var resultLat = lonLat2.test(latitud);

	if (!expresionLetras.test(nombre)) {
		mensj +="verifique Nombre \n"
		ok=false;
	}
	/*if (tipo=="") {
		mensj+="seleccione tipo de establecimiento \n"
		ok=false;
	}*/
	if (direccion=="") {
		mensj+="verifique dirección \n"
		ok=false;
	}
	if (longitud=="") {
		mensj+="verifique longitud \n"
		ok=false;
	}else if(!resultLong){
		mensj+="longitud incorrecta\n"
		ok=false;
	}
	if (latitud=="") {
		mensj+="verifique latitud \n"
		ok=false;
	}else if(!resultLat){
		mensj+="latitud incorrecta\n"
		ok=false;
	}
	/*if (direccionWeb=="") {
		mensj+="falta ingresar la direccion web \n"
		ok=false;
	}
	if (fb=="") {
		mensj+="falta ingresar el facebook \n"
		ok=false;
	}*/
	if (numeroAtencion!="") {
		if(numeroAtencion.length<6 || !expresionEmergenAtencion.test(numeroAtencion)){
		mensj+="verifique número de atención \n"
		ok=false;
		}
	}
	if (whatssap!="") {
		if(whatssap.length<9 || !expresionWhatssap.test(whatssap)){
		mensj+="verifique número de whatssap \n"
		ok=false;
		}
	}
	if (email!="") {
		if (!expresion.test(email)) {
		mensj +="el correo no es valido \n"
		ok=false;
		}
	}
	if (numeroEmergencia!="") {
		if(numeroEmergencia.length<6 || !expresionEmergenAtencion.test(numeroEmergencia)){
		mensj+="verifique número de emergencia \n"
		ok=false;
		}
	}
	/*if (licenciaFuncionamiento=="") {
		mensj+="falta ingresar licencia \n"
		ok=false;
	}*/
	if (descripcionServicios=="") {
		mensj+="falta ingresar la descripcion de servicios \n"
		ok=false;
	}
	if(alto>ancho){
		mensj+="seleccione una imagen rectangular \n"
		ok=false;
	}
	 if (ok==false) {
      //alert(mensj);
      swal({
      	text:mensj,
      	icon:"warning",
      });
    }
    return ok;
}
/////////////// FORMULARIO ESPECIALIDAD //////////////////////////////////////
function habilitarEspecialidad(actualizar){
	$(".especialidadInput").removeAttr("disabled");
    $(".botonActualizar").removeAttr("disabled");
}

function registrarCambiosEspecialidad(actualizar){
	var condicion    = 1;
	var contador     = 0;
	contadorSinCheck = 0;
	var codigo   = $('#codigo').val();
	var arrayInput = new Array();//checbox selecionados
	var arrayInputSinCheck = new Array();//checbox desmarcados
	var inputsValues = document.getElementsByClassName('especialidadInput');
	namesValue = [].map.call(inputsValues,function(especialiddInput){
		if(especialiddInput.checked){
			contador++;
		arrayInput.push(especialiddInput.value);
	} else  {
		arrayInputSinCheck.push(especialiddInput.value);
		contadorSinCheck++;
	}
	});
	/*arrayInput.forEach(function(inputsValues){
		console.log("datos con check: "+arrayInput);
	})
	arrayInputSinCheck.forEach(function(inputsValues){
		console.log("datos sin check: "+arrayInputSinCheck);
	})*/
	if(contador >= 1){

		if (contadorSinCheck>=1) {
    $.get("updateEspecialidadBd.php",{
    	codigoEstablecimiento : codigo,
	    checkboxx             : arrayInputSinCheck,
	    condicion             : condicion
	},function (data){
		if (data==9) 
		{
		var mensj="la especialidad no se puede eliminar por que existen doctores registrados con aquella"; 
		var respuesta="warning";
		//alert('la especialidad no se puede eliminar por que existen doctores registrados con aquella especialidad');
	}else if (data==5) {
		var mensj="especialidades eliminadas, algunas especialidad no se pudo eliminar por que existe doctores registrados con aquella";
		var respuesta="success";
		//alert('especialidades eliminadas');
		//alert('alguna especialidad no se puede eliminar por que existes doctores registrados con aquella especialidad');

	} else if (data==3){
		var mensj="especialidades eliminadas";
		var respuesta="success";
		//alert('especialidades eliminadas');
	}
	//	alert('especialidades eliminadas');
           //---
           //-----	
    swal({
		text:mensj,
		icon:respuesta,
		}).then((value) => {
        mantenerVistaAlActualizar();
    });


	});
}else {
	swal({
		text:"no hubo cambios..",
		}).then((value) => {
        mantenerVistaAlActualizar();
    });
	//alert("no hubo cambios..");
   }

//if(contador >= 1){

}else{ 
	swal({
		text:"tiene que haber almenos una especialidad registrada",
		icon:"warning",
		}).then((value) => {
        mantenerVistaAlActualizar();
    });
	//alert("tiene que haber almenos 1 especialidad");
   }
}
//////Guardar los select tipo de servicio de especialidad/////
/*function guardarTipoAtenciEspecialidd(eee){
	//alert('entro');
	var condicion    = 0;
	var contador     = 0;
	contadorSinCheck = 0;
	var codigo   = $('#codigo').val();
	var arrayInputC = new Array();//checbox selecionados
	var arrayInputSinCheck = new Array();//checbox desmarcados
	var arrayInput = new Array();//aca se guardara todo los select 
	var inputsValues = document.getElementsByClassName('tipoServicioEspecialidad');
	namesValue = [].map.call(inputsValues,function(especialiddInput){
		contador++;
		arrayInput.push(especialiddInput.value);
		//console.log('values : '+especialiddInput.value);
	//else  {
	//	arrayInputSinCheck.push(especialiddInput.value);
	//	contadorSinCheck++;
	//}
	});
	console.log("contador: "+ contador);
	arrayInput.forEach(function(inputsValues){
		console.log("datos select: "+arrayInput+"<br>");
	});

	var inputsValuesC = document.getElementsByClassName('especialidadInput');
	namesValueC = [].map.call(inputsValuesC,function(especialiddInput){
		arrayInputC.push(especialiddInput.value); 
	});
	arrayInputC.forEach(function(inputsValues){
		console.log("datos con check: "+arrayInputC+"<br>");
	});


	if(contador > 0){
    $.get("updateEspecialidadBd.php",{
    	codigoEstablecimiento : codigo,
	    select                : arrayInput,
	    checkbox              : arrayInputC,
	    condicion             : condicion
	},function (data){
		alert(data);
		if (data==9) 
		{
		alert('la especialidad no se puede eliminar por que existen doctores registrados con aquella especialidad');
		mantenerVistaAlActualizar();
	}
	if (data==5) {
		alert('especialidades eliminadas');
		alert('alguna especialidad no se puede eliminar por que existes doctores registrados con aquella especialidad');
		mantenerVistaAlActualizar();
	}
	if (data==3){
		alert('especialidades eliminadas');
	    mantenerVistaAlActualizar();
	}
	//	alert('especialidades eliminadas');
           //---
      //       vistaEspecialidad();
           //-----	
//if (data != 0) alert(data);
	});

}else{ alert("no hubo cambios..");
       mantenerVistaAlActualizar();}
}*/
//provando funcion actualizar tipo especialidad
function editarServiceEspecialidd(codESEspecialidd,nombreService){
	$('#mostraEditarTipoServicioEspecialidd').slideDown("slow");//aparece el model de arriba hacia abajo
	$("#codigoESE").val(codESEspecialidd);
	$("#tipoServiceEspecialidadMedica").val(nombreService);
}
//modal
function cancelarTipoServiceEspecialidad(){
	$('.agregarDoc').fadeOut();//modal agregar doctor
}
//modal
function guardarTipoServiceEspecialidad(){
	var condicion    = 0;
	var codigoESE = $('#codigoESE').val();
	var tipeServiceEse = $('#tipoServiceEspecialidadMedica').val();
	if(validarTA()){
	$.get("updateEspecialidadBd.php",{
    	codigoESE       : codigoESE,
	    tipeServiceEse  : tipeServiceEse,
	    condicion       : condicion
	},function (data){
		if (data==11){
			swal({
				text:"Actualizado",
				icon:"success",
			}).then((value) => {
  location.reload();
});
			/*swal({
      	text:"Actualizado",
      	icon:"success",
      });
			$('.agregarDoc').fadeOut();//modal agregar doctor*/
		}else if(data==0){
			swal({
      	text:"No hubo cambios",
      }).then((value)=>{
      	$('.agregarDoc').fadeOut();//modal agregar doctor
      });
			
		}else{
			swal({
      	text:"no se pudo actualizar, si el problema persiste comuniquese con el Admin",
      	icon:"error",
      }).then((value)=>{
      	$('.agregarDoc').fadeOut();//modal agregar doctor
      });

		}

	})
}
}
function validarTA(){
	var tipeServiceEse = $('#tipoServiceEspecialidadMedica').val();
	var expresionLetras = /^[A-Z áéíóúÁÉÍÓÚäëïöüÄËÏÖÜàèìòùÀÈÌÒÙ\u00D1\u00F1]+$/i;//acepta 'ñ
    var mensj="\n";
	 ok=true;

	if(tipeServiceEse==""){
		mensj +="ingrese tipo de atención \n"
		ok=false;
	}else if(!expresionLetras.test(tipeServiceEse)){
		mensj +="verifique tipo de atención \n"
		ok=false;
	}
	if (ok==false) {
      //alert(mensj);
      swal({
      	text:mensj,
      	icon:"warning",
      });
    }
    return ok;
}

/////// agregar nueva especialidad//////////
function añadirEspecialidad(actualizar,contenedor){
	var codigoEstablecimiento = $('#codigo').val();
		$.post("solicitarEspecialidadesBd.php",{
			codigoEstablecimiento:codigoEstablecimiento
	},function (data){
		$("#"+contenedor).html(data);
	});
}
/////// boton agregar nuevas especialidades despues q se selcciona/////////
function validarIngresoNuevaEspecialidad(agregar){
	console.log('entro a funcion');
	var contador = 0;
	var codigoEstablecimiento = $('#codigo').val();
	var arrayInput = new Array();//checbox selecionados
	var inputsValues = document.getElementsByClassName('agregarEspecialidadInput');
	namesValue = [].map.call(inputsValues,function(especialiddInput){
		if(especialiddInput.checked){
			contador++;
		arrayInput.push(especialiddInput.value);
	}
	});
//---
	$.post("agregarEspecialidadBd.php",{
    	codigoEstablecimiento : codigoEstablecimiento,
	    checkboxx             : arrayInput
	},function (data){
		console.log("entroo...");
		if (contador >= 1) {
		swal({
      	text:"especialidades agregadas",
      	icon:"success",
      }).then((value) => {
      	mantenerVistaAlActualizar();
      });
      			/*$("#mostrarMenu").html(data);*/		
  }else{
  	swal({
      	text:"no selecciono especialidades BYE!!",
      	icon:"warning",
      }).then((value)=>{
      	mantenerVistaAlActualizar();
      });
	//alert("no selecciono especialidades BYE!!");
}

			});
	//alert("especialidades agregadas");	
}
///// q la vista se mantenga en la especialidades o doctor////////////
function mantenerVistaAlActualizar(){
	(() => {//se ejecuta si se actualiza la pagina en los formularios con informacion en q se encuentre menu de opciones
		localStorage.removeItem('codigo nuevaEspecialidad');
    const codigoLocalStorageuser = localStorage.getItem('codigouser');
    const codigoLocalStorageurl = localStorage.getItem('url');
    const codigoLocalStoragecontenedor = localStorage.getItem('contenedor');
    if(codigoLocalStorageuser != null){
    (function opcion(){
	  var cod=codigoLocalStorageuser;
	  //var virgen = 'no';
      $.get(codigoLocalStorageurl,{
    	codigo:cod
    	//virgen:virgen
      },function(data){
	    $("#"+codigoLocalStoragecontenedor).html(data);
	});	
  })();
 }

})();
}
/////////////// FORMULARIO DOCTOR AGREGAR-EDITAR-ELIMINAR //////////////////////////////////////

/*
function buscar_doc(consulta){
	$.ajax({
		url: 'mostrarDatosDoctor.php',
		type: 'POST',
		dataType:'html',
		data:{consulta:consulta},
	})
	.done(function(respuesta){
		$("#datos")
	})
	.fail(function(){
		console.log("error");
	})
}*/

function cambiarMostrarDoctor(codDoctor,mostrar){
	//alert(mostrar);
    $.post("cambiarMostrarDoctorBd.php",{
    	codDoctor :codDoctor,
		mostrar   :mostrar
	},function (data){
		//mantenerVistaAlActualizar();
		/////
		swal({
      	     text:data,
      	     icon:'success'
            }).then((value)=>{
      	     mantenerVistaAlActualizar();
            });	
     //alert(data);			
	     });
     }
function agregarDoctor(contenedor){
	$('.agregarDoc').slideDown("slow");//aparece el model de arriba hacia abajo
	$.post("agregarDoctorBd.php",{
	},function (data){
		$("#"+contenedor).html(data);		
	});
}
/*function registraNuevoDoctor(contenedor){

    $.post("agregarDoctorBd.php",{
	},function (data){
		$("#"+contenedor).html(data);		
		
	})
}*/
function editarDoctor(codDoc){
	//$('.modal').fadeIn();//para q aparesca el modal
	$('.modal').slideDown("slow");//aparece el model de arriba hacia abajo
	var codDoc = codDoc;
	$.post("editarDocBd.php",{
    	codigoDoctor : codDoc
	},function (data){
		if (data != 0){
			var info = JSON.parse(data);
			//console.log(info);
			$("#codDoctorE").val(codDoc);
			$("#nombreDoctorEE").val(info.nombreDoctor);
			$("#apellidoDoctorEE").val(info.apellidoDoctor);
			$("#edadDoctorEE").val(info.rneDoctor);
			$("#numColegiaturaDoctorEE").val(info.numColegiaturaDoctor);
			$("#descripcionAtencionDoctorEE").val(info.descripcionTipoAtencionDoctor);
			$("#precioDoctorEE").val(info.precioAtencionDoctor);
			$("#horarioDoctorEE").val(info.facebookDoctor);//el horario se cambio x dir d facebook

			$("#instagramDocEE").val(info.instagramDoctor);
			$("#telefonoDocEE").val(info.telefonoDoctor);


			$("#especialidadDoctorEE").val(info.nombreEspecialidad);
			$("#codEstablecimientoDoctorEE").val(info.codigoEstablecimiento);
			//$(".clase").html(info.horarioAtencionDoctor);//no se imprime en un input si no en una etiqueta q tenga la class='clase1'
		}else {
			swal({
      	text:"Error, comuniquese con el administrador",
      	icon:"error",
      });
			//alert('Error, comuniquese con el administrador');	
		}		
	})
}
function habilitarEspecialidadDoctor(agregarDoctor){
	$(".selectEspecialidadDoc").removeAttr("disabled");
	$(".select").removeAttr("disabled");
}
function selecEspecialidadDoctor(agregarDoctor){
	document.getElementById("nuevaEspecialidadDoctorE").disabled = true;
	document.getElementById("select").disabled = true;
	var codNuevaEspecialidadDoctorE = $('#nuevaEspecialidadDoctorE').val();
	if (codNuevaEspecialidadDoctorE) {
		localStorage.setItem('codigo nuevaEspecialidad',codNuevaEspecialidadDoctorE);
	//alert('selecciono nueva especialidad');
	swal({
      	text:"selecciono nueva especialidad",
      	icon:"success",
      });
}else {
	swal({
      	text:"no selecciono especialidad",
      });
	//alert('no selecciono especialidad');
}	
}
function registraCambioONuevoDoctor(agregarDoctor,condicion){/*Edita doctor o agrega nuevo segun la variable condicion*/
	const codigoLocalStorageCodigoNuevaEspecialidad = localStorage.getItem('codigo nuevaEspecialidad');  
	if (condicion =="editar") {
	    var codEstablecimientoDoctorEA = $('#codEstablecimientoDoctorEE').val();//iMPORTANTE
	    var codDoctorE          = $('#codDoctorE').val().trim(); 
	    var nombreDoctorEA      = $('#nombreDoctorEE').val().trim();
	    var apellidoDoctorEA    = $('#apellidoDoctorEE').val().trim();
	    var codEspecialidadDoctorEA    = $('#especialidadDoctorEE').val();//especialidad q tiene el doc antes de q se cambie  o cuando agrega nuevo doctor
	    var edadDoctorEA        = $('#edadDoctorEE').val().trim();
	    var nColegiaturaDoctorEA= $('#numColegiaturaDoctorEE').val().trim();
	    var descripcionAtencionDoctorEA= $('#descripcionAtencionDoctorEE').val().trim();
	    var precioAtencionDoctorEA     = $('#precioDoctorEE').val().trim();
	    var horarioAtencionDoctorEA    = $('#horarioDoctorEE').val().trim();

	    var numeroContactoDocEA  = $('#telefonoDocEE').val().trim();
	    var instagramDocEA       = $('#instagramDocEE').val().trim();
	}
	if (condicion =="agregar") {
		var codDoctorE =0;
		var codEstablecimientoDoctorEA = $('#codEstablecimientoDoctor').val();
		var nombreDoctorEA = $('#nombreDoctorE').val().trim();
		var apellidoDoctorEA = $('#apellidoDoctorE').val().trim();
		var codEspecialidadDoctorEA = $('#especialidadDoctorE').val();//especialidad q tiene el doc antes de q se cambie  o cuando agrega nuevo doctor
	    var edadDoctorEA = $('#edadDoctorE').val().trim();
	    var nColegiaturaDoctorEA = $('#numColegiaturaDoctorE').val().trim();
	    var descripcionAtencionDoctorEA = $('#descripcionAtencionDoctorE').val().trim();
	    var precioAtencionDoctorEA = $('#precioDoctorE').val().trim();
	    var horarioAtencionDoctorEA = $('#horarioDoctorE').val().trim();

	    var numeroContactoDocEA = $('#telefonoDocE').val().trim();
	    var instagramDocEA      = $('#instagramDocE').val().trim();
	}
		/*ambos*/
		var codEstablecimientoDoctor  = codEstablecimientoDoctorEA;
		var codDoctor       = codDoctorE;
		var nombreDoctor    = nombreDoctorEA;
		var apellidoDoctor  = apellidoDoctorEA;
		var edadDoctor      = edadDoctorEA;
		var nColegiaturaDoctor        = nColegiaturaDoctorEA;
		var descripcionAtencionDoctor = descripcionAtencionDoctorEA;
		var precioAtencionDoctor      = precioAtencionDoctorEA;
		var horarioAtencionDoctor     = horarioAtencionDoctorEA;
		var numeroContactoDoc = numeroContactoDocEA;
		var instagramDoc      = instagramDocEA;
		var codEspecialidadDoctor     = codEspecialidadDoctorEA;
	if (codigoLocalStorageCodigoNuevaEspecialidad != null) {
		var codNuevaEspecialidadDoctorE = codigoLocalStorageCodigoNuevaEspecialidad;
		var selectEspecialidad = 'si';
		//alert('selecciono esta especialidad nueva : '+codNuevaEspecialidadDoctorE);
	}else var selectEspecialidad = 'no';
	
	//var codNuevaEspecialidadDoctorE = $('#nuevaEspecialidadDoctorE').val();//especialidad x la q decidico cambiar la anterior
	if(validarInputsDoctorAgregarOActualizar(condicion)){
		 $.post("updateDoctorOAgregarNuevoDoctorBd.php",{
    selectEspecialidad  : selectEspecialidad,
    codEstablecimientoDoctor : codEstablecimientoDoctor,
    codDoctor           : codDoctor,
    diferencia          : condicion,/*se cambio a un parametrod e la funcion*/
	nombre              : nombreDoctor,
    apellido            : apellidoDoctor,
    edad                : edadDoctor,
    numeroColegiatura   : nColegiaturaDoctor,
    descripcionAtencion : descripcionAtencionDoctor,
    precioConsulta      : precioAtencionDoctor,
    horarioAtencion     : horarioAtencionDoctor,//se cambio a direccion d facebook
    numeroContacto      : numeroContactoDoc,
    instagram           : instagramDoc,
    codEspecialidad     : codEspecialidadDoctor,
    codNuevaEspecialidad: codNuevaEspecialidadDoctorE
	},function (data){
		if (data != 0) {
			if(data==11){
				var mensj="Exito, datos actualizados";
				var respuesta="success";
			}else if(data==12){
				var mensj="No hubo cambios";
				var respuesta="";
			}else if(data==13){
				var mensj="no se pudo actualizar, comuniquese con el administrador";
				var respuesta="error";
			}else if(data==14){
				var mensj="Exito, doctor registrado";
				var respuesta="success";
			}else if(data==15){
				var mensj="no se pudo registrar, comuniquese con el administrador";
				var respuesta="error";
			}else if(data==16){
				var mensj="Exito, datos actualizados";
				var respuesta="success";
			}else if(data==17){
				var mensj="no se pudo actualizar, comuniquese con el administrador";
				var respuesta="error";
			}else if(data==18){
				var mensj="Exito, doctor registrado";
				var respuesta="success";
			}else if(data==19){
				var mensj="no se pudo registrar, comuniquese con el administrador";
				var respuesta="error";
			}
			swal({
      	     text:mensj,
      	     icon:respuesta,
            }).then((value)=>{
      	     mantenerVistaAlActualizar();
            });
			//alert(data);
			//mantenerVistaAlActualizar();
			        //$("#"+contenedor).html(data);	
		} else {
			swal({
      	text:"el Nº de colegiatuta ya se encuentra registrado, si el problema persiste comuniquese con el Administrador",
      	icon:"warning",
        });
	//alert('el Nº de colegiatuta ya se encuentra registrado, si el problema persiste comuniquese con el Administrador');	
		}
	})
	}//llave del if para validar los impunts
}
////Cerra el modal editar doctor//////////////////////
function cerrarEditarDoctor(){
	localStorage.removeItem('codigo nuevaEspecialidad');
	document.getElementById("registrarCambiosDoctor").reset();//vuelve a su estado inicial al formulario
	$('.modal').fadeOut();//para q se cierre el modal de editar doctor
	$('.agregarDoc').fadeOut();//modal agregar doctor
	document.getElementById("nuevaEspecialidadDoctorE").disabled = true;
	document.getElementById("select").disabled = true;
	//mantenerVistaAlActualizar();
	//$('.modal').slideUp("fast");//aparece el model se cierre de abajo hacia arriva	
}
function eliminarDoctor(codDoc){
	$.post("eliminarDocBd.php",{
    	codigoDoctor : codDoc
	},function (data){
////
	  if (data == 1) {
	  	swal({
      	text:"Doctor Eliminado",
      	icon:"success",
      });
	    //alert("Doctor Eliminado");
	} else {
		swal({
      	text:"problemas para eliminar, comuniquese con el administrador",
      	icon:"error",
      });
		//alert("problemas para eliminar, comuniquese con el administrador");
	}
	    mantenerVistaAlActualizar(); 
////
	});
}
function validarInputsDoctorAgregarOActualizar(condicion){//el identificador de los inputs son los 'id'
 if (condicion=="editar") {
	var nombreEA        = $('#nombreDoctorEE').val().trim();
	var apellidoEA      = $('#apellidoDoctorEE').val().trim();
	var especialidadEA  = $('#especialidadDoctorEE').val();
	var edadEA          = $('#edadDoctorEE').val().trim();
	var numeroColegiaturaEA   =$('#numColegiaturaDoctorEE').val().trim();
	var descripcionAtencionEA =$('#descripcionAtencionDoctorEE').val().trim();
	var precioConsultaEA      =$('#precioDoctorEE').val().trim();
	//var horarioAtencionEA   =$('#horarioDoctorEE').val().trim();

	var numeroContactoEA  = $('#telefonoDocEE').val().trim();
	var instagramEA       = $('#instagramDocEE').val().trim();
 }
  if (condicion=="agregar") {
 	var especialidadEA  = $('#especialidadDoctorE').val();
	var nombreEA    = $('#nombreDoctorE').val().trim();
	var apellidoEA  = $('#apellidoDoctorE').val().trim();
	var edadEA      = $('#edadDoctorE').val().trim();
	var numeroColegiaturaEA   =$('#numColegiaturaDoctorE').val().trim();
	var descripcionAtencionEA =$('#descripcionAtencionDoctorE').val().trim();
	var precioConsultaEA      =$('#precioDoctorE').val().trim();
	//var horarioAtencionEA   =$('#horarioDoctorE').val().trim();

	var numeroContactoEA = $('#telefonoDocE').val().trim();
	var instagramEA      = $('#instagramDocE').val().trim();
 }
    var especialidad     = especialidadEA;
	var nombre           = nombreEA;
	var apellido         = apellidoEA;
	var rne              = edadEA;//se cambio
	var numeroColegiatura   = numeroColegiaturaEA;
	var descripcionAtencion = descripcionAtencionEA;
	var precioConsulta      = precioConsultaEA;
	var numeroContacto     = numeroContactoEA;
	var expresionLetras = /^[A-Z .áéíóúÁÉÍÓÚäëïöüÄËÏÖÜàèìòùÀÈÌÒÙ\u00D1\u00F1]+$/i;//acepta 'ñ
	var expresionNumeross=/^[0-9+]+$/;//+:para codigo de Nºfijo x ciacaso
	var expresionRneColeg=/^[0-9]+$/;
	var expresionPrecioConsulta=/^[0-9-,-.]+$/;
	var mensj="\n";
	 ok=true;
	 if (especialidad==null) {
		mensj+="no existe especialidad, valla a la seccion agregar especialidad... \n"
		ok=false;
	}else {

	if(nombre=="")


	if (!expresionLetras.test(nombre)) {
		mensj +="verifique Nombre \n"
		ok=false;
	}
	if (!expresionLetras.test(apellido)) {
		mensj +="verifique Apellido \n"
		ok=false;
	}
	if (rne) {
		if(!expresionRneColeg.test(rne)){
			mensj+="revise el RNE \n"
		    ok=false;
		}else if (rne < 200 || rne > 90000){
			mensj+="el RNE no esta dentro del rango válido (200 - 90000) \n"
		    ok=false;
		}
	}/*
	if (numeroColegiatura!="") {
        if (numeroColegiatura.length != 5) {
			mensj+="de tener Nº colegiatura, debe tener 5 digitos \n"
		    ok=false;
		}
	}*/
	if (numeroColegiatura) {
		if(!expresionRneColeg.test(numeroColegiatura)){
			mensj+="revise Nº de colegiatura \n"
		    ok=false;
		}else if (numeroColegiatura < 200 || numeroColegiatura > 90000) {
			mensj+="el Nº de colegiatura no esta dentro del rango válido (200 - 90000) \n"
		    ok=false;
		}
	}
	/*if (numeroColegiatura=="") {
		mensj+="ingrese numero de colegiatura \n"
		ok=false;
	}*//*else{
		if (numeroColegiatura.length < 6) {
			mensj+="la colegiatura debe tener 6 digitos \n"
		    ok=false;
		}
	}*/
	if (precioConsulta) {
		if(!expresionPrecioConsulta.test(precioConsulta)){
			mensj+="revisa el precio de consulta \n"
		    ok=false;
		}		
	}
	if (descripcionAtencion=="") {
		mensj+="ingresar el tipo de atencion que brinda \n"
		ok=false;
	}
	if(numeroContacto){
		if(!expresionNumeross.test(numeroContacto)){
		mensj+="verifique numero de contacto \n"
		ok=false;
	}else if(numeroContacto.length<6 || numeroContacto.length>15){
		mensj+="verifique longitud de telefono \n"
		ok=false;
	}
	}

}
	 if (ok==false) {
      //alert(mensj);
      swal({
      	text:mensj,
      	icon:"warning",
      });
    }
    return ok;
}
///// EDITAR-actualizar LOS DATOS DEL USUARIO//////////////////////////
function actualizarDatosUsuario(){
	var idrepresentante =$('#idrepresentante').val();
	var nombres   =$('#nombreRe').val().trim();
	var apellidos =$('#apellidoRe').val().trim();
	var dni       =$('#dniRe').val().trim();
	var email     =$('#correoRe').val().trim();
	var password  =$('#passwordRe').val().trim();
	var mostrarEstablecimiento  =$('#mostrar').val();	
    if (validarImputsUsuario()) {
	$.post("updateUsuarioRepresentante.php",{
		idrepresentante : idrepresentante,
		nombre   :nombres,
		apellido :apellidos,
		dni      :dni,
		email    :email,
		password :password,
		mostrarEstablecimiento,mostrarEstablecimiento
	},function(data){
		if (data == 1) {
			//alert('');
			swal({
      	         text:"correo ya esta registrado en otro Representante, NO se puede registrar",
      	         icon:"warning",
            });
		}
		if (data == 2) {
			//alert('');
			swal({
      	         text:"Dni ya esta registrado con otro Representante, NO se puede registrar",
      	         icon:"warning",
            });
		}
		if(data==5){

			swal({
      	         text:"Datos actualizados con Exito",
      	         icon:"success",
            }).then((value)=>{
            	location.href="adminEstablecimientoSalud.php";	
           });
            		
		}
		if(data==6){
			swal({
      	         text:"Error, comuniquese con el administrador",
      	         icon:"error",
            }).then((value)=>{
            	location.href="adminEstablecimientoSalud.php";	
           });
		}
		/*if (data != 1 && data != 2) {
			swal({
      	         text:data,
      	         icon:"warning",
            });
			//alert(data);
	        location.href="adminEstablecimientoSalud.php";
			//$("#registrarse").html(data);
		}*/
	});
}
}
function validarCorreoElectronicoUsuario(emali){

}

function validarImputsUsuario(){//el identificador de los inputs son los 'id'
	var nombres   =$('#nombreRe').val().trim();
	var apellidos =$('#apellidoRe').val().trim();
	var dni       =$('#dniRe').val().trim();
	var email     =$('#correoRe').val().trim();
	var password  =$('#passwordRe').val().trim();
	var expresion= /\w+@\w+\.+[a-z]/;//CORREO
	var expresionLetras=  /^[a-zA-ZáéíóúÁÉÍÓÚäëïöüÄËÏÖÜàèìòùÀÈÌÒÙñÑ\s]+$/;//NOMBRE
	var expresionNumeric=  /^[0-9]+$/;//DNI
	var mensj="\n";
	 ok=true;

	if (nombres=="") {
		mensj+="falta ingresar nombre \n"
		ok=false;
	}else if(!expresionLetras.test(nombres)){
		mensj+="revise el nombre \n"
		ok=false;
	}
	if (apellidos=="") {
		mensj+="falta ingresar apellido \n"
		ok=false;
	}else if(!expresionLetras.test(apellidos)){
		mensj+="revise el apellido \n"
		ok=false;
	}
	if (dni=="") {
		mensj+="falta ingresar dni de usuario \n"
		ok=false;
	}else if(!expresionNumeric.test(dni)){
		mensj+="dni invalido \n"
		ok=false;
	}else if (dni.length!=8){
		mensj+="verifique la cantidad de digitos en dni \n"
		ok=false;
	}
	if (email=="") {
		mensj+="falta ingresar correo electronico \n"
		ok=false;
	}else{
		if (!expresion.test(email)) {
		mensj +="CORREO no es valido \n"
		ok=false;
	}/*else {
		validarCorreoElectronicoUsuario(email);
		//localstorgae
		if (true) {}
	}*/
	}
	if (password=="") {
		mensj+="falta ingresar password \n"
		ok=false;
	}
	 if (ok==false) {
      //alert(mensj);
      swal({
      	text:mensj,
      	icon:"warning",
      });
    }
    return ok;
}

