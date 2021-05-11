var inputs=document.getElementsByClassName('input');
for (var i = 0; i < inputs.length; i++) {
	inputs[i].addEventListener('keyup', function() {/* va a escuchar un evento (keyup-> q es cuando termino de escribir(cuando suelto una techa))*/
		if(this.value.length>=1){
			this.nextElementSibling.classList.add('fijar');
		} else{
			this.nextElementSibling.classList.remove('fijar');
		}
	});
    
}
////////solicitud registro establecimiento de salud/ para q se registre el usuario q sera representante dele stablecimiento medico
function registrarUsuarioRepresentante(r){
	vali=validarImputs();
	if(vali==true){ 
		var email  =$('#email').val();
		var dni    =$('#dni').val();
		$.post("verificarCorreo.php",{
		email:email,
		dni  :dni
	},function(data){
		//alert(data);
		if (data == 1) alert("el Dni ya a sido registrado, ingrese otro");
		if (data == 2) alert("el Correo ya a sido registrado, ingrese otro");
		//registroDeUsuario();
		if (data == 3) registroDeUsuario();
	} ); 

	}
}
/* function disponibilidadCorreo(){
	var email     =$('#email').val();
	var res;
	$.post("verificarCorreo.php",{
		email:email
	},function(data){
	res=data;
	alert(res+" data1");
	} );
	alert(res+" data2");
	return res;
}*/

function registroDeUsuario(){
	var nombres   =$('#nombres').val();
	var apellidos =$('#apellidos').val();
	var dni   =$('#dni').val();
	var email     =$('#email').val();
	var password  =$('#password').val();
	$.post("registroUsuario.php",{
		nombre:nombres,
		apellido:apellidos,
		dni     :dni,
		email:email,
		password:password
	},function(data){
		if (data) {
			alert('Felicitaciones, registro completo');
			document.getElementById("r").reset();
          validarCorreo();
		}
		//$("#registrarse").html(data);
	});
}
//enviar email de verificacion con password y usuario
function validarCorreo(){
	var nombres   =$('#nombres').val();
	var apellidos =$('#apellidos').val();
	var dni       =$('#dni').val();
	var email     =$('#email').val();
	var password  =$('#password').val();
	$.post("mensajeDeConfirmacion.php",{
		nombre:nombres,
		apellido:apellidos,
		dni:dni,
		email:email,
		password:password
	},function(data){
		alert(data);
		//$("#enviado").html(data);
	});
}

function validarImputs(){//el identificador de los inputs son los 'id'
	var nombres   =$('#nombres').val();
	var apellidos =$('#apellidos').val();
	var dni   =$('#dni').val();
	var email     =$('#email').val();
	var password  =$('#password').val();
	var passwordrep =$('#passwordrep').val();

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
	}
	}
	if (password=="") {
		mensj+="falta ingresar password \n"
		ok=false;
	}
	if (passwordrep=="") {
		mensj+="falta ingresar password en repetir contraseña \n"
		ok=false;
	}else{
		if (passwordrep!=password) {
		mensj+="la contraseña no coincide"
		ok=false;
		}
	}
	 if (ok==false) {
      alert(mensj);
    }
    return ok;

}