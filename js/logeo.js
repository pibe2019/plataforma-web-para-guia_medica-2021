function validarIngresoU(logeo){
    var vali=validarInputs();
    if(vali){
     comprovarusuario();
    //enviar2(contenedor);
  }
}
function comprovarusuario(){
	var email     =$('#correo').val();
	var password  =$('#clave').val();
	$.post("comprovarUserBd.php",{
		email:email,
		password:password
	},function (data){
		if (data==0) {
			swal({
      	    text:"correo o password incorrecto",
      	    icon:"error",
            });
		}else{
			$("#conteneUsuario").html(data);
		}
	});
}

function validarInputs(){//el identificador de los inputs son los 'id'
	var email     =$('#correo').val();
	var password  =$('#clave').val();

	var expresion= /\w+@\w+\.+[a-z]/;
	var mensj="\n";
	 ok=true;

	if (email=="") {
		mensj+="correo electronico requerido\n"
		ok=false;
	}else{
		if (!expresion.test(email)) {
		mensj +="CORREO no es valido \n"
		ok=false;
	}
	}
	if (password=="") {
		mensj+="password requerido \n"
		ok=false;
	}
	 if (!ok) {
      //alert(mensj);
      swal({
      	text:mensj,
      	icon:"warning",
      });
    }
    return ok;
}
//cuando logra ingresar el usuario se mostrara esta pagina
function entroUsuario(){
	location.href="adminEstablecimientoSalud.php";
}
/*
https://sweetalert.js.org/guides/ */



