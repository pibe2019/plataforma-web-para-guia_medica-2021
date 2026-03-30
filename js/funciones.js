
//'contenedorEspecialidades'=para q cuando refresques la pagina en los contenedores especialidades de la BD y
// representantes sin establecimientos, se mantenga en esos contenedores, falta el contenedor menu doctor - especialidades
function cargaurlAdmin(url,contenedor) {
	localStorage.removeItem('contenedorEspecialidades');//para q se elimine sta solucionar el problema IMPORTANTE
	localStorage.removeItem('codigo adminNuevaEspecialidad');//x ciacaso , se crea cuando modificas y seleccionas nueva especialidd
	localStorage.setItem('variableVerificacion','4');
	const vve = localStorage.getItem('variableVerificacionEntro');
	localStorage.setItem('urlAdmin',url);//grava la vista en la q se encuentra
	if (vve != null) {
		//localStorage.removeItem('contenedorAdmin');
        //localStorage.removeItem('urlAdmin');
		const urlAdmi = localStorage.getItem('urlAdminEntro');
		const contenedorAdmin = localStorage.getItem('contenedorAdminEntro');
		var url=urlAdmi;
	    var contenedor=contenedorAdmin;
	    var virgen   ='no';

}else{
	localStorage.setItem('urlAdmin',url);
	localStorage.setItem('contenedorAdmin',contenedor);
	var url=url;
	var contenedor=contenedor;
}	
	document.getElementById(contenedor).innerHTML = "<img src='imagenes/fondo2.gif' width='16' height='16'>";
	$.post(url,{virgen : virgen},function(data){
		$("#"+contenedor).html(data);
	});
}
function cargaurl(url,contenedor) {
	localStorage.setItem('variableVerificacion','3');
	localStorage.setItem('urlAdmin',url);
	localStorage.setItem('contenedorAdmin',contenedor);
	var url=url;
	var contenedor=contenedor;
	document.getElementById(contenedor).innerHTML = "<img src='imagenes/fondo2.gif' width='16' height='16'>";
	$.post(url,{},function(data){
		$("#"+contenedor).html(data);
	});
}

function index(){
	localStorage.removeItem('variableVerificacion');
   localStorage.removeItem('urlAdmin');
   localStorage.removeItem('contenedorAdmin');
   location.href="index.php";
}

(() => {
   //se ejecuta si se actualiza la pagina en los formularios de la seccion administrador
   //localStorage.setItem('contenedorEspecialidades','20');
    const ce = localStorage.getItem('contenedorEspecialidades');//contenedor especialidades admin
	const vve = localStorage.getItem('variableVerificacionEntro');
	const vv = localStorage.getItem('variableVerificacion');
	if (vv == 3) {
    const codigoLocalStorageurl = localStorage.getItem('urlAdmin');
    const codigoLocalStoragecontenedor = localStorage.getItem('contenedorAdmin');
    if(codigoLocalStorageurl != null){
    (function opcion(){
      $.post(codigoLocalStorageurl,{},function(data){
	    $("#"+codigoLocalStoragecontenedor).html(data);
	});	
  })();
 }  
/*condicion VV*/}
if (vv == 4){
	if (vve != null) {
		///para q se mantenga en menu especialidad y doctor
	var virgen   ='no';
	const codigoLocalStorageurl = localStorage.getItem('urlAdminEntro');
    const codigoLocalStoragecontenedor = localStorage.getItem('contenedorAdminEntro');
    if(codigoLocalStorageurl != null){
    (function opcion(){
      $.post(codigoLocalStorageurl,{
      	virgen : virgen
      },function(data){
	    $("#"+codigoLocalStoragecontenedor).html(data);
	});	
  })();
 }	
		if (ce==20) gestionaEspecialidades();//muestra contenedor especialidades  de la BD
		if (ce==30) {//muestra contenedor RepresentantesSinEstablecimiento
			$.post("mostrarRepresentantesSinEstablecimiento.php",{},function(data){
			    $("#busqueda").html(data); });
		}
		if (ce==40) {
			const codigoLocalStorageurlMenu = localStorage.getItem('adminMenuUrl');
            $.post(codigoLocalStorageurlMenu,{},function(data){
		    $("#detalleMenuED").html(data);});
		} 
  /*  const codigoLocalStorageurlAdmin = localStorage.getItem('adminMenuUrl');///
    const codigoLocalStoragecontenedorAdmin = localStorage.getItem('adminMenuContenedor');///
     if (codigoLocalStorageurlAdmin !=null) {
    	 //(function opcion(){
      $.post(codigoLocalStorageurlAdmin,{
      },function(dataa){
	    $("#"+codigoLocalStoragecontenedorAdmin).html(dataa);
	});	
  //})();
    }*/

}else{
	 const codigoLocalStorageurl = localStorage.getItem('urlAdmin');
    const codigoLocalStoragecontenedor = localStorage.getItem('contenedorAdmin');
    if(codigoLocalStorageurl != null){
    (function opcion(){
      $.post(codigoLocalStorageurl,{},function(data){
	    $("#"+codigoLocalStoragecontenedor).html(data);
	});	
  })();
 }
}


}

})();

////
function validarIngresoAdministrador(){
	var virgen   ='si';
	var correo   =$('#correoAdmin').val().trim();
	var password =$('#contraseniaAdmin').val().trim();
	var dni      =$('#telefonoAdmin').val().trim();//para engañar q es telefono pero en realidad es DNI
	if (validarInputAdmi()) {
	$.post("validarIngresoAdmin.php",{
		virgen   : virgen,
		correo   : correo,
		password : password,
		dni      : dni
	},function(data){
		if (data == 0) {
			      swal({
      	    text:"datos ingresados incorrectos...",
      	    icon:"error",
            });
			//no ingreso
		}else{
			localStorage.setItem('variableVerificacionEntro','4');
	       localStorage.setItem('urlAdminEntro','validarIngresoAdmin.php');
	       localStorage.setItem('contenedorAdminEntro','detalle1');
        $("#detalle1").html(data);
       }
	});
}
}
function validarInputAdmi(){
	var correo   =$('#correoAdmin').val().trim();
	var password =$('#contraseniaAdmin').val().trim();
	var dni      =$('#telefonoAdmin').val().trim();
	var expresion= /\w+@\w+\.+[a-z]/;
	var mensj="\n";
	 ok=true;

	if (correo=="") {
		mensj+="correo requerido \n"
		ok=false;
	}else{
		if (!expresion.test(correo)) {
		mensj +="correo no es valido \n"
		ok=false;
	}
	}
	 if (password=="") {
		mensj+="ingrese contraseña \n"
		ok=false;
	}
	if (dni=="") {
		mensj+="falta ingresar datos \n"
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
function cerrarSesionAdmin(){
	
	localStorage.removeItem('contenedorEspecialidades');
	localStorage.removeItem('adminMenuUrl');//borrar
	/*localStorage.removeItem('variableVerificacion');
	localStorage.removeItem('urlAdmin');
	localStorage.removeItem('contenedorAdmin');*/
	localStorage.removeItem('variableVerificacionEntro');
	localStorage.removeItem('urlAdminEntro');
	localStorage.removeItem('contenedorAdminEntro');
	location.href="cerrarSesionAdmin.php";
	//header('index.php');
}

//// GESTIONAR DATOS REPRESENTANTE eliminar , modificar, agregar nuevo dependiendo del valor de 'q'/////////////
function gestionarRepresentante(codRe,contenedor,q){
	$('#mostraEditarRepresentante').slideDown("slow");
	$.post("modalEditarRepresentante.php",{//este modal tienen varias funciones: editar, eliminar y crear nuevo
		codRepresentante: codRe,
		q : q
	},function(data){
		$("#"+contenedor).html(data);
      ///para q aparesca el modal de editar representante
	});
}
function gestionarEstablecimiento(codEstablecimiento){
	//alert(codEstablecimiento);
	$('#mostraEditarRepresentante').slideDown("slow");
	//localStorage.setItem('popoverEstablecimientoVisibleSiempre','si');
	//localStorage.setItem('adminCodEstablecimiento',codEstablecimiento);
	$.post("modalAdminGestionarEstablecimiento.php",{//modalAdminGestionarEstablecimiento.php ,para especialidades y doctores
		codEstablecimiento : codEstablecimiento
	},function(data){
		$("#mostraEditarRepresentante").html(data);
      ///para q aparesca el modal de editar representante
	});
}
function cerrarModalEstablecimiento(){
	//localStorage.removeItem('popoverEstablecimientoVisibleSiempre');
	//localStorage.removeItem('adminCodEstablecimiento');
	$('#mostraEditarRepresentante').fadeOut();
}
function filtroRepresentante(){
	var seleccion =$('#seleccion').val().trim();
	if (seleccion == 'representante') {
		localStorage.setItem('contenedorEspecialidades','30');//grabe el contenedor representante sin establecimient y se mantiene anque se actualice
		$.post("mostrarRepresentantesSinEstablecimiento.php",{},function(data){
			    $("#busqueda").html(data);
		});
	}
	if (seleccion == 'establecimientoRepresentante') {
	    mostraVistaPrincipal();
	}
}
//// actualizar datos del representante , cerrar el model editar o  eliminar representante o registrar
//condicion: dependiendo a esto cuando guarde elimine o agrege nuevo, retornara a una vista especifica
//accion : dependiendo a esto cerrara el modulo o actualizara o eliminara a un representante
function adminUpdateRepresentante(accion,condicion){
	if (accion == 'c') {
	$('#mostraEditarRepresentante').fadeOut();//para q se cierre el modal de editar doctor
	//$('.agregarDoc').fadeOut();//modal agregar doctor
	//$('.modal').slideUp("fast");//aparece el model se cierre de abajo hacia arriva
	}
	if (accion == 'a' || accion == 'e' ) {
		if (validarImputRepresentanteAdmin('ae')) {
	var codRepresentante = $('#cod').val();
	var nombre           = $('#nombre').val().trim();
	var apellido         = $('#apellido').val().trim();
	var dni              = $('#dni').val().trim();
	var correo           = $('#correo').val().trim();
	var pass             = $('#pass').val().trim();	
	var estado           = $('#estado').val().trim();
	var mostrarEstable   = $('#mostrar').val();
	var tipo             = $('#tipo').val().trim();
	
	$.post("modificarRepresentanteBd.php",{
		accion     : accion,
		codRepresentante : codRepresentante,
		nombre     : nombre,
		apellido   : apellido,
		dni        : dni,
		correo     : correo,
		pass       : pass,
		estado     : estado,
		tipo       : tipo,
		mostrarEstable : mostrarEstable,
		condicion  : condicion
	},function(data){
		if (data == 2) alert("datos actualizados");
		if (data == 1) alert("representante eliminado");
		if (data == 3) alert("Problemas, comuniquese con el Admin");
		if (data == 4) alert("Problemas, correo ya existe en otro representante");
		if (data == 6) alert("Problemas, DNI ya existe en otro representante");
		if (data == 2 || data == 1 || data== 0) {
			if (condicion == 'rce') {//muestra la vista de representantes con establecimientos
				//alert('entro rce');
					mostraVistaPrincipal();
          }else{//muestra la vista representantes sin establecimientos
			      $('#mostraEditarRepresentante').fadeOut();	
			      $.post("mostrarRepresentantesSinEstablecimiento.php",{},function(data){
			      $("#busqueda").html(data);
		});
}			
		}//if
		});
}//condicion de validacion de inputs
}
if (accion == 'n') {
	if (validarImputRepresentanteAdmin('n')) {	
	var codRepresentante = 0;
	var nombre           = $('#nombreCrear').val().trim();
	var apellido         = $('#apellidoCrear').val().trim();
	var dni              = $('#dniCrear').val().trim();
	var correo           = $('#correoCrear').val().trim();
	var pass             = $('#passCrear').val().trim();
		$.post("modificarRepresentanteBd.php",{
		accion     : accion,
		nombre     : nombre,
		apellido   : apellido,
		dni        : dni,
		correo     : correo,
		pass       : pass,
		codRepresentante : codRepresentante
	},function(data){
		if (data == 3) alert("Problemas, comuniquese con el Admin");
		if (data == 4) alert("Problemas, correo ya existe en otro representante");
		if (data == 6) alert("Problemas, DNI ya existe en otro representante");
		if (data == 5){ 
			alert("Representante Registrado");
			$('#mostraEditarRepresentante').fadeOut();	
			$.post("mostrarRepresentantesSinEstablecimiento.php",{},function(data){
			$("#busqueda").html(data);
		});
			// $("#busqueda").html(mostrarRepresentantesSinEstablecimiento.php);
		}
		});
	}//condicion de validacion de inputs
}	
}
//condicion: variable para ver si valida los inputs de agregar nuevo representante o los inputs de
//edicion, eliminar 
function validarImputRepresentanteAdmin(condicion){
	var expresion= /\w+@\w+\.+[a-z]/;
	var expresionLetras= /^[A-Z áéíóúÁÉÍÓÚ\u00D1\u00F1]+$/i;//acepta 'ñ'
	var mensj="\n";
	 ok=true;
	if (condicion == 'ae') {
	var nombre           = $('#nombre').val().trim();
	var apellido         = $('#apellido').val().trim();
	var dni              = $('#dni').val().trim();
	var correo           = $('#correo').val().trim();
	var pass             = $('#pass').val().trim();	
	var estado           = $('#estado').val().trim();
	var tipo             = $('#tipo').val().trim();
	if (estado=="") {
		mensj+="falta ingresar estado \n"
		ok=false;
	}
	if (tipo=="") {
		mensj+="falta ingresar tipo \n"
		ok=false;
	}	
	}
	if (condicion == 'n') {
	var nombre           = $('#nombreCrear').val().trim();
	var apellido         = $('#apellidoCrear').val().trim();
	var dni              = $('#dniCrear').val().trim();
	var correo           = $('#correoCrear').val().trim();
	var pass             = $('#passCrear').val().trim();
	}
		if (!expresionLetras.test(nombre)) {
		mensj +="verifique el Nombre \n"
		ok=false;
	}
		if (!expresionLetras.test(apellido)) {
		mensj +="verifique el Apellido \n"
		ok=false;
	}
	if (dni=="") {
		mensj+="falta ingresar dni \n"
		ok=false;
	}
	if (!expresion.test(correo)) {
		mensj +="CORREO no es valido \n"
		ok=false;
	}
	if (pass=="") {
		mensj+="ingrese contraseña \n"
		ok=false;
	}
	 if (ok==false) {
      alert(mensj);
    }
    return ok;
}
////////////////////////////////REGISTRAR ESTABLECIMIENTO DE SALUD//////////////////////////
//ADMINISTRADOR
function adminRegistrarEstablecimiento(codRepresentante){
	$('#mostraEditarRepresentante').slideDown("slow");
	$.post("modalAdminAgregarEstablecimiento.php",{
		codRepresentante: codRepresentante
	},function(data){
			$("#mostraEditarRepresentante").html(data);
		});
}
function adminRegistraEstablecimientoSalud(codRepresentante){
	if (validarInputsRegistrarEstablecimientoSalud('r')) {
		var formData=new FormData();
		formData.append('codRepresentante',codRepresentante);
	var nombre    =$('#nombre').val().trim();
	formData.append('nombre',nombre);
	var tipo      =$('#tipo').val().trim();
	formData.append('tipo',tipo);
	var direccion =$('#direccion').val().trim();
	formData.append('direccion',direccion);
	var longitud  =$('#longitud').val().trim();
	formData.append('longitud',longitud);
	var latitud   =$('#latitud').val().trim();
	formData.append('latitud',latitud);
	var direccionWeb =$('#direccionWeb').val().trim();
	formData.append('direccionWeb',direccionWeb);
	var fb           =$('#fb').val().trim();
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
	var files   =$('#imagener')[0].files[0];
  formData.append('filer',files);
  $.ajax({
	url:'modalAdminAgregarEstablecimientoBd.php',
	type: 'post',
  data: formData,
  contentType: false,
  processData: false
}).done(function(data){
	//alert('respuesta respinse:'+data);	
	if (data == 1)alert('exito, ahora en la seccion establecimiento con representante podra agregar las especialidades y doctores');
			else alert('Error, no se puedo registrar');
			$('#mostraEditarRepresentante').fadeOut();	
			 $.post("mostrarRepresentantesSinEstablecimiento.php",{},function(data){
			 $("#busqueda").html(data);
		});
});





	/*$.post("modalAdminAgregarEstablecimientoBd.php",{//agregar, eliminar y actualizar establecimiento
		codRepresentante     : codRepresentante,
		nombre               : nombre,
		tipo                 : tipo,
		direccion            : direccion,
		longitud             : longitud,
		latitud              : latitud,
		direccionWeb         : direccionWeb,
		fb                   : fb,
		numeroAtencion       : numeroAtencion,
		whatssap             : whatssap,
		email                : email,
		numeroEmergencia     : numeroEmergencia,
		licenciaFuncionamiento : licenciaFuncionamiento,
		descripcionServicios   : descripcionServicios
	},function(data){
		if (data == 1)alert('exito, ahora en la seccion establecimiento con representante podra agregar las especialidades y doctores');
			else alert('Error, no se puedo registrar');
			$('#mostraEditarRepresentante').fadeOut();	
			 $.post("mostrarRepresentantesSinEstablecimiento.php",{},function(data){
			 $("#busqueda").html(data);
		});
});*/
} }
    /*EXTRAER EL ANCHO Y ALTO DE LA IMAGEN para la condicion de formato orisontal*/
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
function validarInputsRegistrarEstablecimientoSalud(accion){
	var nombre    =$('#nombre').val().trim();
	var tipo      =$('#tipo').val().trim();
	var direccion =$('#direccion').val().trim();
	var longitud  =$('#longitud').val().trim();
	var latitud   =$('#latitud').val().trim();
	var direccionWeb =$('#direccionWeb').val().trim();
	var fb           =$('#fb').val().trim();
	var numeroAtencion   =$('#numeroAtencion').val().trim();
	var whatssap     =$('#whatssap').val().trim();
    var email        =$('#correoInstitucional').val().trim();
	var numeroEmergencia =$('#numeroEmergencia').val().trim();
	var licenciaFuncionamiento =$('#licenciaFuncionamiento').val().trim();
	var descripcionServicios   =$('#descripcionServicios').val().trim();
	var expresion= /\w+@\w+\.+[a-z]/;
	var expresionLetras = /^[A-Z áéíóúÁÉÍÓÚ\u00D1\u00F1\u002E]+$/i;//acepta 'ñ'
	var mensj="\n";
	 ok=true;
	if (!expresionLetras.test(nombre)) {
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
	}*/
	if (email) {
		if (!expresion.test(email)) {
		mensj +="CORREO no es valido \n"
		ok=false;
	}	}
	/*if (numeroEmergencia=="") {
		mensj+="falta ingresar numero de emergencia \n"
		ok=false;
	}*/
////////////HABILITAR CUANDO VERIFIQUE LA CANTIDAD DE DIGITOS DE UNA LICENCIA
	/*if (licenciaFuncionamiento) {
		if (licenciaFuncionamiento.length >= 3) {
		mensj +="licencia de funcionamiento no es valido \n"
		ok=false;
	}}*/
	if (descripcionServicios=="") {
		mensj+="falta ingresar descripcion de servicios \n"
		ok=false;
	}
		if(ancho<alto){
		mensj+="seleccione una imagen rectangular \n"
		ok=false;
	}
	if (accion=='a') {
		var estado          =$('#estado').val().trim();
	    var mostrarEstable  =$('#mostrarEstable').val().trim();
	if (estado=="") {
		mensj+="falta ingresar el estado \n"
		ok=false;
	}
	if (mostrarEstable=="") {
		mensj+="falta ingresar 'mostrar establecimiento' \n"
		ok=false;
	}}

	 if (ok==false) {
      alert(mensj);
    }
    return ok;
} 
//////// formulario establecimiento//////////
function habilitarInputsEditarEstablecimiento(id){
	 if (id != 'habilitarEliminar'){
	 	$("."+id).removeAttr("disabled");
        $(".botonActualizar").removeAttr("disabled");
    }else {
    	alert('se Eliminara todo el registro de establecimiento y los datos de las tablas en la que se encuentre relacionada');
    	$("."+id).removeAttr("disabled");
    }
    }

function modalAdminActualizarEstablecimiento(){
	if (validarInputsRegistrarEstablecimientoSalud('a')){	
		var formData=new FormData();
	var codEstablecimiento    =$('#codEstablecimient').val().trim();
	formData.append('codEstablecimiento',codEstablecimiento);
	var nombre    =$('#nombre').val().trim();
	formData.append('nombre',nombre);
	var tipo      =$('#tipo').val().trim();
	formData.append('tipo',tipo);
	var direccion =$('#direccion').val().trim();
	formData.append('direccion',direccion);
	var longitud  =$('#longitud').val().trim();
	formData.append('longitud',longitud);
	var latitud   =$('#latitud').val().trim();
	formData.append('latitud',latitud);
	var direccionWeb =$('#direccionWeb').val().trim();
	formData.append('direccionWeb',direccionWeb);
	var fb           =$('#fb').val().trim();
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
	var estado          =$('#estado').val().trim();
	formData.append('estado',estado);
	var mostrarEstable  =$('#mostrarEstable').val().trim();
	formData.append('mostrarEstable',mostrarEstable);
	var files   =$('#imagene')[0].files[0];
	formData.append('file',files);
	formData.append('actualizar','actualizar');

	$.ajax({//agregar, eliminar y actualizar establecimiento
	url:'modalAdminAgregarEstablecimientoBd.php',
	type: 'post',
  data: formData,
  contentType: false,
  processData: false
}).done(function(data){
	//alert('respuesta respinse:'+data);	
	if (data == 10)alert('Error, no se pudo actualizar los datos');
		if (data ==0){
			cerrarModalEstablecimiento();
		}
		if (data == 1){
			alert('exito, datos actualizados');
			cerrarModalEstablecimiento();
			 mostraVistaPrincipal();
			}
});






	/*$.post("modalAdminAgregarEstablecimientoBd.php",{//agregar, eliminar y actualizar establecimiento
		actualizar           : 'actualizar',
		codEstablecimiento   : codEstablecimiento,
		nombre               : nombre,
		tipo                 : tipo,
		direccion            : direccion,
		longitud             : longitud,
		latitud              : latitud,
		direccionWeb         : direccionWeb,
		fb                   : fb,
		numeroAtencion       : numeroAtencion,
		whatssap             : whatssap,
		email                : email,
		numeroEmergencia     : numeroEmergencia,
		licenciaFuncionamiento : licenciaFuncionamiento,
		descripcionServicios   : descripcionServicios,
		estado                 : estado,
		mostrarEstable         : mostrarEstable
	},function(data){
		if (data == 10)alert('Error, no se pudo actualizar los datos');
		if (data ==0){
			cerrarModalEstablecimiento();
		}
		if (data == 1){
			alert('exito, datos actualizados');
			cerrarModalEstablecimiento();
			 mostraVistaPrincipal();
			}
	});*/
	}
}

//eliminar el establecimiento en cascada , elimina todo los registros relacionados con el establecimiento
function modalAdminEliminarEstablecimiento(){
	var codEstablecimiento =$('#codEstablecimient').val();
	$.post("modalAdminAgregarEstablecimientoBd.php",{//agregar, eliminar y actualizar establecimiento
		codEstablecimiento : codEstablecimiento,
		eliminar           : 'eliminar'
	},function(data){
		if (data == 0)alert('Error, no se pudo Eliminar el establecimiento');
		if (data == 1){
			alert('exito, Establecimiento Eliminado');
			cerrarModalEstablecimiento();
			 mostraVistaPrincipal();
			}
	});
}
//////////////////MENU ESTABLECIMIENTO-Especialidades y Doctores////////////////////////
function menuEstablecimiento(codEstablecimiento,nombEstablecimiento){
	$.post("menuAdminEstablecimientoBd.php",{//mostrara el menu con la opcion especialidades y doctores
		codEstablecimiento    : codEstablecimiento,
		nombreEstablecimiento : nombEstablecimiento
	},function(data){
		localStorage.removeItem('contenedorEspecialidades');//para q cuando actualice la pagina no entre al contenedor q se qedo grabado(especialidades o representante sin establecimiento)
		$("#busqueda").html(data);
	});
}
//funcion para redirigir segun la opcion q de clic el admin, especialidades o doctores
function cagarOpcionUrlAdmin(url){
	//localStorage.setItem('adminCodigouser',codigo); sta en variable de sessio
	localStorage.setItem('adminMenuUrl',url);
	//localStorage.setItem('adminMenuContenedor','detalleMenuED');
	$.post(url,{},function(data){
		$("#detalleMenuED").html(data);
	});
}
/////// para mostrar nuevas especialidad q no tiene//////////CRUD ESPECIALIDAD//////////////////////////
function añadirAdminEspecialidad(){
		$.post("solicitarAdminEspecialidadesBd.php",{
	},function (data){
		$("#mostrarEspecialidades").html(data);
	});
}
/////// boton agregar nuevas especialidades despues q se selcciona 1 o varias/////////
function validarIngresoNuevaEspecialidad(agregar){
	//var contador =0;
	//codigo establecimiento  esta en una variable de session ya no se envia 
	var arrayInput = new Array();//checkbox q selecciono
	var inputsValues = document.getElementsByClassName('agregarEspecialidadInput');
	namesValue = [].map.call(inputsValues,function(especialiddInput){
		if (especialiddInput.checked) {
			//contador++;
			arrayInput.push(especialiddInput.value);
		}
	});
	$.post("agregarAdminEspecialidadBd.php",{
		checkbox : arrayInput
	},function(data){
		const urlmenu = localStorage.getItem('adminMenuUrl');
		if (data >= 1){
			alert("especialidades agregadas");
				$.post(urlmenu,{},function(data){$("#detalleMenuED").html(data);});
		}else{
	        alert("no selecciono especialidades BYE!!");
	        $.post(urlmenu,{},function(data){$("#detalleMenuED").html(data);});
}
	})
}
//modal tipo de servicio de especialidad precencial , teleconsulta
function editarTipoAtenciEspecialiddAdmin(codESEspecialidd,nombreService){
	$('#mostraEditarTipoServicioEspecialiddAdmin').slideDown("slow");//aparece el model de arriba hacia abajo
	$("#codigoESEAdmin").val(codESEspecialidd);
	$("#tipoServiceEspecialidadMedicaAdmin").val(nombreService);
}
//modal
function cancelarTipoServiceEspecialidadAdmin(){
	$('.agregarDocAdmin').fadeOut();//modal agregar doctor
}
//modal guardar
function guardarTipoServiceEspecialidadAdmin(){
	var codigoESE = $('#codigoESEAdmin').val();
	var tipeServiceEse = $('#tipoServiceEspecialidadMedicaAdmin').val();
	$.post("actualizarTipoServiceEspecialidad.php",{
    	codigoESE       : codigoESE,
	    tipeServiceEse  : tipeServiceEse
	},function (data){
		if (data==11){
			swal({
				text:"Actualizado",
				icon:"success",
			})
.then((value) => {
	cagarOpcionUrlAdmin('mostrarAdminDatosEspecialidades.php');
  //location.reload();
});
		}else if(data==0){
			swal({
      	text:"No hubo cambios",
      }).then((value)=>{
      	$('.agregarDocAdmin').fadeOut();//modal agregar doctor
      });
			
		}else{
			swal({
      	text:"no se pudo actualizar, si el problema persiste comuniquese con el Admin",
      	icon:"error",
      }).then((value)=>{
      	$('.agregarDocAdmin').fadeOut();//modal agregar doctor
      });

		}
		
	})
}
//eliminar especialidades desmarcadas////
function eliminarEspecialidades(){
	var contador     = 0;
	contadorSinCheck = 0;
	var arrayInput = new Array();//checbox selecionados
	var arrayInputSinCheck = new Array();//checbox desmarcados
	var inputsValues = document.getElementsByClassName('especialidadInput')
	namesValue = [].map.call(inputsValues,function(especialiddInput){
		if(especialiddInput.checked){
			contador++;
		arrayInput.push(especialiddInput.value);
	} else  {
		arrayInputSinCheck.push(especialiddInput.value);
		contadorSinCheck++;
	}
	});
	const urlmenu = localStorage.getItem('adminMenuUrl');
		if(contador > 0){
		if (contadorSinCheck>=1) {
    $.post("eliminarAdminEspecialidadesBd.php",{
	    checkbox : arrayInputSinCheck
	},function (data){
		if (data==9) 
		{
		alert('la especialidad no se puede eliminar por que existen doctores registrados con aquella especialidad');
		$.post(urlmenu,{},function(data){$("#detalleMenuED").html(data);});
	}
	if (data==5) {
		alert('especialidades eliminadas');
		alert('alguna especialidad no se puede eliminar por que existes doctores registrados con aquella especialidad');
		$.post(urlmenu,{},function(data){$("#detalleMenuED").html(data);});
	}
	if (data==3){
		alert('especialidades eliminadas');
	    $.post(urlmenu,{},function(data){$("#detalleMenuED").html(data);});
	}
	});
}else {alert("no hubo cambios..");
       $.post(urlmenu,{},function(data){$("#detalleMenuED").html(data);});}
}else{ alert("tiene que haber almenos 1 especialidad");
       $.post(urlmenu,{},function(data){$("#detalleMenuED").html(data);});}
}
//habilitar el boton de eliminacion de checkbox sin cheked
function habilitarEliminacion(){
	$(".especialidadInput").removeAttr("disabled");
    $(".botonEliminar").removeAttr("disabled");
}
/////// para mostrar lista de doctores//////////CRUD DOCTOR//////////////////////////
//cambiar estado del doctor habilitado o desabilitado a-d
function cambiarAdminMostrarDoctor(codDoc,mostrar){
	  $.post("cambiarAdminMostrarDoctorBd.php",{
    	codDoctor :codDoc, 
		mostrar   :mostrar
	},function (data){
		const urlmenu = localStorage.getItem('adminMenuUrl');
		$.post(urlmenu,{},function(data){$("#detalleMenuED").html(data);});
alert(data);			
	});
}
//gestionar los modal de doctores
function gestionarAdminDoctor(accion,cod){
	if (accion !='el')$('.modalDoc').slideDown("slow");//aparece el model de arriba hacia abajo
	$.post("gestionarAdminDoctorBd.php",{
		accion    : accion,
		codDoctor : cod
	},function (data){
		const urlmenu = localStorage.getItem('adminMenuUrl');
		if (data==1){ 
			alert('doctor eliminado');
		    $.post(urlmenu,{},function(data){$("#detalleMenuED").html(data);});}
		else if (data==0) {
			alert('Error, comuniquese con el administrador');
			$.post(urlmenu,{},function(data){$("#detalleMenuED").html(data);});}
		       else $("#mostraModelDoctor").html(data);		
	});
}
//cerra el model de doctor editar  , crear
function cerrarAdminEditarDoctor(){
	localStorage.removeItem('codigo adminNuevaEspecialidad');
	//$('.modal').fadeOut();//para q se cierre el modal de editar doctor
	$('.modalDoc').fadeOut();//modal agregar doctor
	//$('.modal').slideUp("fast");//aparece el model se cierre de abajo hacia arriva	
}
//habilitar la lista y el boton de nueva especialidad en editar model
function habilitarAdminEspecialidadDoctor(agregarDoctor){
	$(".selectEspecialidadDoc").removeAttr("disabled");
	$(".select").removeAttr("disabled");
}
function selecAdminEspecialidadDoctor(agregarDoctor){
	document.getElementById("nuevaEspecialidad").disabled = true;
	document.getElementById("select").disabled = true;
	var codNuevaEspecialidadDoctorE = $('#nuevaEspecialidad').val();
	if (codNuevaEspecialidadDoctorE) {
		localStorage.setItem('codigo adminNuevaEspecialidad',codNuevaEspecialidadDoctorE);
	alert('selecciono nueva especialidad');
}else alert('no selecciono especialidad');	
}
//boton de guardado tanto para agregar NUEVO como para actualizar u eliminar
function registraAdminCambioONuevoDoctor(){
	const codigoLocalStorageCodigoNuevaEspecialidad = localStorage.getItem('codigo adminNuevaEspecialidad');
	const urlmenu = localStorage.getItem('adminMenuUrl');
	var diferencias = $('#condicion').val().trim();//varia el valor si edita o agrega nuevo doctor
	//editar doctor
	var codDoc               =$('#codDoc').val();
	var estadoDoc            =$('#estadoDoc').val();
	var mostraDoc            =$('#mostraDoc').val();
	///VA en agregar nuevo doctor
	var codEstablecimientoDoctor= $('#codEstablecimiento').val();	
	var codEspecialidadDoctor= $('#especialidad').val();	
	var nombre               = $('#nombreAdminDocGestion').val().trim();
	var apellido             = $('#apellido').val().trim();
	var edad                 = $('#edad').val().trim();//se cambio a rne,regist.naciona.especialista
	var numColegiatura       =$('#numColegiatura').val().trim();
	var descripcionAtencion  =$('#descripcionAtencion').val().trim();
	var precioConsulta       =$('#precio').val().trim();
	var horarioAtencion      =$('#horario').val().trim();//se cambio a dir de facebook

	var instagram            =$('#instagram').val().trim();
	var telefonContacto      =$('#telefonContacto').val().trim();

	if (codigoLocalStorageCodigoNuevaEspecialidad != null) {
		var codNuevaEspecialidadDoctorE = codigoLocalStorageCodigoNuevaEspecialidad;
		var selectEspecialidad = 'si';
		localStorage.removeItem('codigo adminNuevaEspecialidad');
	}else var selectEspecialidad = 'no';
	if(validarAdminInputsDoctorAgregarOActualizar()){
		$.post("updateAdminDoctorOAgregarNuevoDoctorBd.php",{
    codEstablecimientoDoctor  : codEstablecimientoDoctor,//para saber a q establecimiento se va a agrgar el doc
    codDoctor                 : codDoc,
    estadoDoc                 : estadoDoc,
    mostraDoc                 : mostraDoc,
    diferencia                : diferencias,
    selectEspecialidad  : selectEspecialidad,
    codEspecialidad     : codEspecialidadDoctor,
	  nombre              : nombre,
    apellido            : apellido,
    rne                 : edad,
    numeroColegiatura   : numColegiatura,
    descripcionAtencion : descripcionAtencion,
    precioConsulta      : precioConsulta,
    facebook            : horarioAtencion,
    instagram           : instagram,
    telefonContacto     : telefonContacto,
    codNuevaEspecialidad      : codNuevaEspecialidadDoctorE
	},function (data){
		if (data != 0) {
			alert(data);
			$.post(urlmenu,{},function(data){$("#detalleMenuED").html(data);});
			        //$("#"+contenedor).html(data);	
		} else alert('el Nº de colegiatuta ya se encuentra registrado, si el problema persiste comuniquese con el Administrador');	
	})
	}
}
//
function validarAdminInputsDoctorAgregarOActualizar(){
	var especialidad  = $('#especialidad').val();	
	var nombre    = $('#nombreAdminDocGestion').val().trim();
	var apellido  = $('#apellido').val().trim();
	var edad      = $('#edad').val().trim();
	var numColegiatura   =$('#numColegiatura').val().trim();
	var descripcionAtencion =$('#descripcionAtencion').val().trim();
	var precioConsulta      =$('#precio').val().trim();
	var horarioAtencion     =$('#horario').val().trim();//se cambio x dir d facebook
	var telefonContacto     =$('#telefonContacto').val().trim();
	    var estadoDoc  =$('#estadoDoc').val();
	    var mostraDoc  =$('#mostraDoc').val();
	    // Si queremos agregar letras acentuadas y/o letra ñ debemos usar
          // codigos de Unicode (ejemplo: Ñ: \u00D1  ñ: \u00F1)
	var expresion = /^[A-Z .áéíóúÁÉÍÓÚ\u00D1\u00F1]+$/i;//acepta 'ñ'
	var expresionNumeross=/^[0-9]+$/;
	var mensj="\n";
	 ok=true;		
	if (estadoDoc!=null) {//significa q esta en el formulario editar doctor
			if (estadoDoc=="") {
		     mensj+="el campo estado doctor esta vacio\n"
		     ok=false;
	        }
	        if (mostraDoc=="") {
		     mensj+="el campo mostrar doctor esta vacio \n"
		     ok=false;
	        }
	}
	if (especialidad==null) {
		mensj+="no existe especialidad, valla a la seccion agregar especialidad... \n"
		ok=false;
	}else {
    if (!expresion.test(nombre)) {
		mensj +="nombre no es valido \n"
		ok=false;
	}	
	if (!expresion.test(apellido)) {
		mensj +="apellido no es valido \n"
		ok=false;
	}
	if (edad){//se cambio x rne
		if (edad < 200 || edad > 90000) {
			mensj+="el RNE no esta dentro del rango válido (200 - 90000) \n"
		    ok=false;
		}
	}
	if (numColegiatura) {
        if (numColegiatura < 200 || numColegiatura > 90000) {
			mensj+="de tener Nº colegiatura, se acepta desde 200 y hata 90000 \n"
		    ok=false;
		}
	}
	if (descripcionAtencion=="") {
		mensj+="ingresar descripcion de atencion que brinda \n"
		ok=false;
	}
	/*if (precioConsulta=="") {
		mensj+="ingresar el precio de la consulta \n"
		ok=false;
	}*/
	/*if (horarioAtencion=="") {
		mensj+="ingrese el horario de atencion \n"
		ok=false;
	}*/
}
	 if (ok==false) {
      alert(mensj);
    }
    return ok;
}
//funcion para que se muestra la vista principal q es establecimientos con representantes
function mostraVistaPrincipal(){
	localStorage.removeItem('contenedorEspecialidades');//elimina el dato de los contenedores para volver a mostrar la vista principal aunq se actualice
	 $.post("mostrarContenedorEstablecimientosSinActualizarBarraLateran.php",{},function(data){
	 	//alert(data);
	 	$('#mostraEditarRepresentante').fadeOut();//para q se cierre el modal de editar doctor
	    $("#verEspecialidades").html(data);
	});	
	/*
	localStorage.removeItem('contenedorEspecialidades');//elimina el dato de los contenedores para volver a mostrar la vista principal aunq se actualice
	var virgen   ='no';
	const codigoLocalStorageurl = localStorage.getItem('urlAdminEntro');
    const codigoLocalStoragecontenedor = localStorage.getItem('contenedorAdminEntro');
    if(codigoLocalStorageurl != null){

      $.post(codigoLocalStorageurl,{
      	virgen : virgen
      },function(data){
	    $("#"+codigoLocalStoragecontenedor).html(data);
	});	
 }*/
}
///////////////////ESPECIALIDADES /////////////////////
function gestionaEspecialidades(){
		$.post("MostrarAdminAllEspecialidadesBd.php",{
	},function (data){
		 localStorage.setItem('contenedorEspecialidades','20');//graba el contenedor especialidad, se actualiza y se mantiene
	     $("#verEspecialidades").html(data);		
	});
}
//habilitar los botones de eliminacion de especialidd
function habilitarAdminEliminacion(){
	$(".eliminarEspecialidadAdmin").removeAttr("disabled");
	//document.getElementById("nuevaEspecialidad").disabled = true;
}
//accion e: eliminar, a: actualizar
function gestionarAdminEspecialidad(cod,nomb,estado,accion){
	if (accion=='c') {
		mostraVistaPrincipal();
		//localStorage.removeItem('codigo adminNuevaEspecialidad');
	}
	if (accion=='ag' || accion=='m') $('#mostraEditarRepresentante').slideDown("slow");//aparece el model de arriba hacia abajo
	if (accion=='e' || accion=='ag' || accion=='m') {
		$.post("modalAdminGestionEspecialidadesBd.php",{
			codEspecialidad : cod,
			accion          : accion
		},function(data){
			//alert(data);
			if (data==5){alert('la especialidad cuenta con medicos registrados,no se puede eliminar');
		}else if (data==1){ alert('Exito, especialidad eliminada');
		       gestionaEspecialidades();//para q se vuelva a mostrar el contenedor de especialidades
		   }else if(data==2){ 
		   	   alert('error,no se pudo eliminar');
		       gestionaEspecialidades();//para q se vuelva a mostrar el contenedor de especialidades
		   }else{//data imprime en el modal
		   	$("#mostraEditarRepresentante").html(data);
		   }		         
		});
		//document.getElementById("especialidades").disabled = true;
	}
}
//accion despues q actualiza o agrega especialidad boton actualizar u agregar
function updateAddAdminEspecialidad(accion){//c:cerrar,ag:agregar,ac:actualizar
	if (accion=='c') $('#mostraEditarRepresentante').fadeOut();//modal cerrar
	   else{
	if (inputAdminEspecialidad(accion)) {
	var codEspecialidad  = $('#codEspecialidad').val();
	var nomEspecialidd  = $('#nombreUpdate').val().trim();
	var estEspecialidd  = $('#estadoUpdate').val().trim();
		$.post("adminUpdateYAddEspecialidadBd.php",{
			codEspecialidad : codEspecialidad,
			nomEspecialidd  : nomEspecialidd,
			estEspecialidd  : estEspecialidd,
			accion          : accion
		},function(data){
			if (data==10) alert('la especialidad ya existe');
			else if (data==99)alert('error al actualizar,comuniquese con el administrador');
			     else if (data==9) elert('error,no se pudo registrar nueva especialidad');
			         else{
			     	   alert(data);
			     	   $('#mostraEditarRepresentante').fadeOut();//modal cerrar			
			           gestionaEspecialidades();//regrse a la vista especialidades
                     }   		         
		});
	}
}	
}
function inputAdminEspecialidad(accion){
	 if (accion=='ac' || accion=='ag') {
	var nomEspecialidd  = $('#nombreUpdate').val().trim();
	var estEspecialidd  = $('#estadoUpdate').val().trim();
	var expresionNombre = /^[A-Z áéíóúÁÉÍÓÚ\u00D1\u00F1]+$/i;//acepta 'ñ'; 
	var mensj="\n";
	 ok=true;
	if (estEspecialidd) {
		if (estEspecialidd=="") {
		mensj +="ingrese estado de la especialidad \n"
		ok=false;
	}
	}
	if (!expresionNombre.test(nomEspecialidd)) {
		mensj +="nombre  de especialidad no es valido \n"
		ok=false;
	}
	if (ok==false) {
      alert(mensj);
    }
    return ok;
    }
}