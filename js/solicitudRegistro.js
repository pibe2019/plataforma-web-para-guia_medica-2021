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
	var vali=validarImputs();
	if(vali){ 
		var email  =$('#email').val().trim();
		var dni    =$('#dni').val().trim();
		$.post("verificarCorreo.php",{
		email:email,
		dni  :dni
	},function(data){
		//alert(data);
		if (data == 1) 
		{
			//alert("");
			swal({
      	text:"el Dni ya a sido registrado, ingrese otro",
      	icon:"warning",
      });
		}
		if (data == 2) 
		{
			swal({
      	text:"el correo ya a sido registrado, ingrese otro",
      	icon:"warning",
      });
		}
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
	var nombres   =$('#nombres').val().trim();
	var apellidos =$('#apellidos').val().trim();
	var dni   =$('#dni').val().trim();
	var email     =$('#email').val().trim();
	var password  =$('#password').val().trim();
	$.post("registroUsuario.php",{
		nombre:nombres,
		apellido:apellidos,
		dni     :dni,
		email:email,
		password:password
	},function(data){
		if (data) {
			if(data==1){
				swal({
      	        text:"Felicitaciones, registro completo",
      	        icon:"success",
                });
			validarCorreo();	
			}else{
				swal({
      	        text:"no se pudo completar el registro, Comuniquese con el Administrador",
      	        icon:"error",
                });            
			}
		}
		//$("#registrarse").html(data);
	});
}
//enviar email de verificacion con password y usuario
function validarCorreo(){
	var nombres   =$('#nombres').val().trim();
	var apellidos =$('#apellidos').val().trim();
	var dni       =$('#dni').val().trim();
	var email     =$('#email').val().trim();
	var password  =$('#password').val().trim();
	$.post("mensajeDeConfirmacion.php",{
		nombre:nombres,
		apellido:apellidos,
		dni:dni,
		email:email,
		password:password
	},function(data){
		swal({
      	        text:data,
                });
		document.getElementById("r").reset();
		//$("#enviado").html(data);
	});
}

function validarImputs(){//el identificador de los inputs son los 'id'
	var nombres   =$('#nombres').val().trim();
	var apellidos =$('#apellidos').val().trim();
	var dni   =$('#dni').val().trim();
	var email     =$('#email').val().trim();
	var password  =$('#password').val().trim();
	var passwordrep =$('#passwordrep').val().trim();

	var expresion= /\w+@\w+\.+[a-z]/;
	var expresionLetras=/^[a-zA-ZáéíóúÁÉÍÓÚäëïöüÄËÏÖÜàèìòùÀÈÌÒÙñÑ\s]+$/;//nombre
	var expresionDni=/^[0-9]+$/;//DNI;
	var mensj="\n";
	 ok=true;

	if (nombres=="") {
		mensj+="falta ingresar nombre \n"
		ok=false;
	}else if(!expresionLetras.test(nombres)){
		mensj+="verifique el nombre \n"
		ok=false;
	}
	if (apellidos=="") {
		mensj+="falta ingresar apellido \n"
		ok=false;
	}else if(!expresionLetras.test(apellidos)){
		mensj+="verifique el apellido \n"
		ok=false;
	}
	if (dni=="") {
		mensj+="falta ingresar dni de usuario \n"
		ok=false;
	}else if(dni.length!=8){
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
	}
	}
	if (password=="") {
		mensj+="falta ingresar password \n"
		ok=false;
	}
	if (passwordrep=="") {
		mensj+="campo repetir contraseña vacio \n"
		ok=false;
	}else{
		if (passwordrep!=password) {
		mensj+="las contraseñas no coinciden"
		ok=false;
		}
	}
	 if (!ok) {
      //swal(mensj,"warning");
      swal({
      	text:mensj,
      	icon:"warning",
      });
    }
    return ok;

}