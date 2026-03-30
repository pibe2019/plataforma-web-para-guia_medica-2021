(function(){
    			function filePrevia(input){
    				if(input.files && input.files[0]){
    					var reader = new FileReader();
    					reader.onload=function(e){//nos permite acceder a la ruta de la imagen
                            //document.images[0].src=foto.src;

    						/*este es cuando se registra x primera vez 'usuario virgen'*/
    						//$('#imagenPrevia').html("<img src='"+e.target.result+"'/>");
    						/*este es para cuando muestra en la seccion actualizar datos de establecimiento*/
    						//$('#imagenPrevia2').html("<img id='imgPrevia' src='"+e.target.result+"'/>");   						
    					
    					 document.getElementById("img1").src=e.target.result;
    					}
    					reader.readAsDataURL(input.files[0]);
    				}
    			}
    			$('#imagene').change(function(){/*formulario actualizar */
    				filePrevia(this);
    			});
    			$('#imagener').change(function(){/*formulario registrar */
    				filePrevia(this);
    			});

    		})();
//captura el evento cuando seleccionas la foto , archivo u imagen
var file;
var imu=document.getElementById('imagene');
try{
		imu.addEventListener('change',(e) => {
		//alert("datoImagen : "+e.target.files[0]);
		//console.log(e.target.files[0]); 
		file=e.target.files[0];		
		var intro = document.getElementById('imagenDeBd');
		if(intro)intro.className = 'noMostrarImagenBd';//oculta el div q contiene la foto que se trae de la bd
	});
	}catch(ex){
		//console.error('outer', ex.message);
		//logMyErrors(e);
		// return false;
	}

	/////////////MODAL IMAGEN SE AGARNDA CUANDO LE DOY CLICK
document.querySelectorAll(".modal-containerImagen img").forEach(el => {
	el.addEventListener("click",function(ev){
		ev.stopPropagation();
		this.parentNode.classList.add("active");
		//console.log("click");
	})
});
document.querySelectorAll(".modal-containerImagen").forEach(el => {
	el.addEventListener("click",function(ev){
		this.classList.remove("active");
	})
});