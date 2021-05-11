function validarIngresoU(logeo){
    vali=validarInputs();
    if(vali==true){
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
			alert("correo o password incorrecto");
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
		mensj+="falta ingresar correo electronico \n"
		ok=false;
	}else{
		if (!expresion.test(email)) {
		mensj +="CORREO no es valido \n"
		ok=false;
	}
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
//cuando logra ingresar el usuario se mostrara esta pagina
function entroUsuario(){
	location.href="adminEstablecimientoSalud.php";
}



