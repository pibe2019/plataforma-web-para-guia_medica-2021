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
function cagarOpcionUrl(url,contenedor,codigo){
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
///////////////formulario virgen establecimiento////////////////////////////
function validarIngreso(registrar,cod){
	//alert(cod);
    vali=validarInputs();
    if(vali==true){
     registrar(cod);
    //enviar2(contenedor);
    }
}
function registrar(cod){
	var virgen = 'si';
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
	$.get("registrarEstablecimientoBd.php",{
	virgen    : virgen,
    codigo    : cod,
    nombre    : nombre, 
	tipo      : tipo,
	direccion : direccion,
	longitud  : longitud,
	latitud   : latitud,
	direccionWeb   : direccionWeb,
	fb             : fb,
	numeroAtencion : numeroAtencion,
	whatssap       : whatssap,
    email          : email,
	numeroEmergencia       : numeroEmergencia,
	licenciaFuncionamiento : licenciaFuncionamiento,
	descripcionServicios   : descripcionServicios
	},function (data){	
	    if (data == 0) alert('Error, comuniquese con el admin');	
		if (data == 11) {alert('Error, ingrese otro correo electronico por que este ya esta registrado');}
		if (data != 0 && data != 11) {
			alert('datos del establecimiento registrados...');
			localStorage.setItem('codigo clave',cod);
			$("#mostrarMenu").html(data);
		}
		  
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

	var expresion= /\w+@\w+\.+[a-z]/;
	var mensj="\n";
	 ok=true;

	 if (nombre=="") {
		mensj+="falta ingresar nombre \n"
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
	}
	if (latitud=="") {
		mensj+="falta ingresar latitud \n"
		ok=false;
	}
	if (direccionWeb=="") {
		mensj+="falta ingresar la direccion web \n"
		ok=false;
	}
	if (fb=="") {
		mensj+="falta ingresar el facebook \n"
		ok=false;
	}
	if (numeroAtencion=="") {
		mensj+="falta ingresar el facebook \n"
		ok=false;
	}
	if (whatssap=="") {
		mensj+="falta ingresar numero de whatssap \n"
		ok=false;
	}
	if (email=="") {
		mensj+="falta ingresar correo \n"
		ok=false;
	}else{
		if (!expresion.test(email)) {
		mensj +="CORREO no es valido \n"
		ok=false;
	}
	}
	if (numeroEmergencia=="") {
		mensj+="falta ingresar numero de emergencia \n"
		ok=false;
	}
	if (licenciaFuncionamiento=="") {
		mensj+="falta ingresar licencia \n"
		ok=false;
	}
	if (descripcionServicios=="") {
		mensj+="falta ingresar descripcion de servicios \n"
		ok=false;
	}

	 if (ok==false) {
      alert(mensj);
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
		console.log("datos: "+arrayInput);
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
		alert('especialidades registradas..');
			$("#mostrarMenu").html(data);
		
	});
}else alert("seleccione almenos una especialidad")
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
	var horarioAtencion   =$('#horario').val().trim();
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
	horarioAtencion    : horarioAtencion
	},function (data){
		//alert(data);
		if(data == 0) 
			{alert('Problema, el Nº de colegiatura ya se encuentra registrado, si persiste el problema comuniquese con el ADMINISTRADOR');}
		  else { //alert('entro al else');
		    //localStorage.removeItem('codigo clave2');////////aaaaaaaaaaa
		    $("#mostrarMenu").html(data);
		  }
	});
}

function validarInputsDoctor(){//el identificador de los inputs son los 'id'
	var nombre    =$('#nombre').val().trim();
	var apellido  =$('#apellido').val().trim();
	var edad      =$('#edad').val().trim();
	var numeroColegiatura   =$('#colegiatura').val().trim();
	var descripcionAtencion =$('#descripcionAtencion').val().trim();
	var precioConsulta      =$('#precio').val().trim();
	var horarioAtencion   =$('#horario').val().trim();
	var mensj="\n";
	 ok=true;
	if (nombre=="") {
		mensj+="ingrese nombre... \n"
		ok=false;
	}
	if (apellido=="") {
		mensj+="ingrese apellido \n"
		ok=false;
	}
	if (edad=="") {
		mensj+="ingrese edad \n"
		ok=false;
	}/*else{
		if (edad < 16) {
			mensj+="verifique la edad \n"
		    ok=false;
		}
	}*/
	if (numeroColegiatura !="") {
		if (numeroColegiatura.length < 6) {
			mensj+="la colegiatura debe tener 6 digitos \n"
		    ok=false;
		}
		//mensj+="ingrese numero de colegiatura \n"
		//ok=false;
	}
	if (descripcionAtencion=="") {
		mensj+="ingresar el tipo de atencion que brinda \n"
		ok=false;
	}
	if (precioConsulta=="") {
		mensj+="ingresar el precio de la consulta \n"
		ok=false;
	}
	if (horarioAtencion=="") {
		mensj+="ingrese el horario de atencion \n"
		ok=false;
	}
	 if (ok==false) {
      alert(mensj);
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
function mostraVistaPrincipalUsuario(){
	localStorage.removeItem('urlUsuario');//contenedor usuario
    localStorage.removeItem('codigoUsuariooo');
	//elimina el dato de los contenedores para volver a mostrar la vista principal aunq se actualice
	localStorage.removeItem('contenedorDatosDeUsuario');
	 $.post("mostrarContenedorEstablecimientoMenuPrincipa.php",{},function(data){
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
    ///// actualizar informacion de establecimiento de salud
    function actualizarEstablecimiento(actualizar,codigo){
    var vali=validarInputsEstablecimiento();
    if(vali==true){
     registrarActualizacionEstablecimiento(codigo);
    //enviar2(contenedor);
    }
    }

    function registrarActualizacionEstablecimiento(codigo){
	var codEstablecimiento =$('#codEstablecimient').val();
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
	$.post("updateEstablecimientoBd.php",{
	codEstablecimiento : codEstablecimiento,
    codigo    : codigo,//es el codigo del usuario representate del establecimiento
    nombre    : nombre, 
	tipo      : tipo,
	direccion : direccion,
	longitud  : longitud,
	latitud   : latitud,
	direccionWeb   : direccionWeb,
	fb             : fb,
	numeroAtencion : numeroAtencion,
	whatssap       : whatssap,
    email          : email,
	numeroEmergencia       : numeroEmergencia,
	licenciaFuncionamiento : licenciaFuncionamiento,
	descripcionServicios   : descripcionServicios
	},function (data){
	 //$("#mostrarMenu").html(data);
	 	alert(data);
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
    var expresionLetras = /^[A-Z áéíóúÁÉÍÓÚ\u00D1\u00F1]+$/i;//acepta 'ñ'
	var expresion= /\w+@\w+\.+[a-z]/;
	var mensj="\n";
	 ok=true;

	if (!expresionLetras.test(nombre)) {
		mensj +="verifique Nombre \n"
		ok=false;
	}
	/*if (tipo=="") {
		mensj+="seleccione tipo de establecimiento \n"
		ok=false;
	}*/
	if (direccion=="") {
		mensj+="falta ingresar direccion \n"
		ok=false;
	}
	if (longitud=="") {
		mensj+="falta ingresar longitud \n"
		ok=false;
	}
	if (latitud=="") {
		mensj+="falta ingresar latitud \n"
		ok=false;
	}
	/*if (direccionWeb=="") {
		mensj+="falta ingresar la direccion web \n"
		ok=false;
	}
	if (fb=="") {
		mensj+="falta ingresar el facebook \n"
		ok=false;
	}
	if (numeroAtencion=="") {
		mensj+="falta ingresar el facebook \n"
		ok=false;
	}
	if (whatssap=="") {
		mensj+="falta ingresar numero de whatssap \n"
		ok=false;
	}
	if (email=="") {
		mensj+="falta ingresar correo \n"
		ok=false;
	}else{
		if (!expresion.test(email)) {
		mensj +="CORREO no es valido \n"
		ok=false;
	}
	}
	if (numeroEmergencia=="") {
		mensj+="falta ingresar numero de emergencia \n"
		ok=false;
	}
	if (licenciaFuncionamiento=="") {
		mensj+="falta ingresar licencia \n"
		ok=false;
	}*/
	if (descripcionServicios=="") {
		mensj+="falta ingresar descripcion de servicios \n"
		ok=false;
	}
	 if (ok==false) {
      alert(mensj);
    }
    return ok;
}
/////////////// FORMULARIO ESPECIALIDAD //////////////////////////////////////
function habilitarEspecialidad(actualizar){
	$(".especialidadInput").removeAttr("disabled");
    $(".botonActualizar").removeAttr("disabled");
}

function registrarCambiosEspecialidad(actualizar){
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
	if(contador > 0){
		if (contadorSinCheck>=1) {
    $.get("updateEspecialidadBd.php",{
    	codigoEstablecimiento : codigo,
	    checkboxx             : arrayInputSinCheck
	},function (data){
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
}else {alert("no hubo cambios..");
       mantenerVistaAlActualizar()}
}else{ alert("tiene que haber almenos 1 especialidad");
       mantenerVistaAlActualizar();}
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
    $.post("agregarEspecialidadBd.php",{
    	codigoEstablecimiento : codigoEstablecimiento,
	    checkboxx             : arrayInput
	},function (data){
			//$("#mostrarMenu").html(data);
//---
if (contador >= 1) {
	alert("especialidades agregadas");
	mantenerVistaAlActualizar();
  }else{
	alert("no selecciono especialidades BYE!!");
	mantenerVistaAlActualizar();
}
//-----		
	});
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
function cambiarMostrarDoctor(codDoctor,mostrar){
	//alert(mostrar);
    $.post("cambiarMostrarDoctorBd.php",{
    	codDoctor :codDoctor,
		mostrar   :mostrar
	},function (data){
		mantenerVistaAlActualizar();
		/////
////// 	
alert(data);			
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
			$("#edadDoctorEE").val(info.edadDoctor);
			$("#numColegiaturaDoctorEE").val(info.numColegiaturaDoctor);
			$("#descripcionAtencionDoctorEE").val(info.descripcionTipoAtencionDoctor);
			$("#precioDoctorEE").val(info.precioAtencionDoctor);
			$("#horarioDoctorEE").val(info.horarioAtencionDoctor);
			$("#especialidadDoctorEE").val(info.nombreEspecialidad);
			$("#codEstablecimientoDoctorEE").val(info.codigoEstablecimiento);
			//$(".clase").html(info.horarioAtencionDoctor);//no se imprime en un input si no en una etiqueta q tenga la class='clase1'
		}else alert('Error, comuniquese con el administrador');			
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
	alert('selecciono nueva especialidad');
}else alert('no selecciono especialidad');	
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
    horarioAtencion     : horarioAtencionDoctor,
    codEspecialidad     : codEspecialidadDoctor,
    codNuevaEspecialidad: codNuevaEspecialidadDoctorE
	},function (data){
		if (data != 0) {
			alert(data);
			mantenerVistaAlActualizar();
			        //$("#"+contenedor).html(data);	
		/////
////////
		} else alert('el Nº de colegiatuta ya se encuentra registrado, si el problema persiste comuniquese con el Administrador');	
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
	    alert("Doctor Eliminado");} else alert("problemas para eliminar, comuniquese con el administrador");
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
	var horarioAtencionEA   =$('#horarioDoctorEE').val().trim();
 }
  if (condicion=="agregar") {
 	var especialidadEA  = $('#especialidadDoctorE').val();
	var nombreEA    = $('#nombreDoctorE').val().trim();
	var apellidoEA  = $('#apellidoDoctorE').val().trim();
	var edadEA      = $('#edadDoctorE').val().trim();
	var numeroColegiaturaEA   =$('#numColegiaturaDoctorE').val().trim();
	var descripcionAtencionEA =$('#descripcionAtencionDoctorE').val().trim();
	var precioConsultaEA      =$('#precioDoctorE').val().trim();
	var horarioAtencionEA   =$('#horarioDoctorE').val().trim();
 }
    var especialidad     = especialidadEA;
	var nombre           = nombreEA;
	var apellido         = apellidoEA;
	var edad             = edadEA;
	var numeroColegiatura   = numeroColegiaturaEA;
	var descripcionAtencion = descripcionAtencionEA;
	var precioConsulta      = precioConsultaEA;
	var horarioAtencion     = horarioAtencionEA;
	var expresionLetras = /^[A-Z áéíóúÁÉÍÓÚ\u00D1\u00F1]+$/i;//acepta 'ñ
	var mensj="\n";
	 ok=true;
	 if (especialidad==null) {
		mensj+="no existe especialidad, valla a la seccion agregar especialidad... \n"
		ok=false;
	}else {


	if (!expresionLetras.test(nombre)) {
		mensj +="verifique Nombre \n"
		ok=false;
	}
	if (!expresionLetras.test(apellido)) {
		mensj +="verifique Apellido \n"
		ok=false;
	}
	if (edad) {
		if (edad < 20) {
			mensj+="verifique la edad \n"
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
        if (numeroColegiatura < 200 || numeroColegiatura > 90000) {
			mensj+="de tener Nº colegiatura, se acepta desde 200 y hata 90000 \n"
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
	/*if (precioConsulta) {
		mensj+="ingresar el precio de la consulta \n"
		ok=false;
	}*/
	if (descripcionAtencion=="") {
		mensj+="ingresar el tipo de atencion que brinda \n"
		ok=false;
	}
	if (horarioAtencion=="") {
		mensj+="ingrese el horario de atencion \n"
		ok=false;
	}
}
	 if (ok==false) {
      alert(mensj);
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
		if (data == 1) alert('correo ya esta registrado en otro Representante, NO se puede registrar');
		if (data == 2) alert('Dni ya esta registrado con otro Representante, NO se puede registrar');
		if (data != 1 && data != 2) {
			alert(data);
	        location.href="adminEstablecimientoSalud.php";
			//$("#registrarse").html(data);
		}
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
	var expresion= /\w+@\w+\.+[a-z]/;
	var mensj="\n";
	 ok=true;

	if (nombres=="") {
		mensj+="falta ingresar nombre \n"
		ok=false;
	}
	if (apellidos=="") {
		mensj+="falta ingresar apellido \n"
		ok=false;
	}
	if (dni=="") {
		mensj+="falta ingresar dni de usuario \n"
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
      alert(mensj);
    }
    return ok;
}