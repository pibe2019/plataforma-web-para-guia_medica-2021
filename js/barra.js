/*BARRA LATERAL*/
/*window.onload = function (){*/
var btnTogglee = document.querySelector('.toggle-btnA');
console.log(btnTogglee);
btnTogglee.addEventListener('click',function(){
	console.log('barra');
    document.getElementById("sidebarA").classList.toggle('active');
    document.querySelector('#bodyAdmin').classList.toggle('mostrarBody-expande');
    document.querySelector('#foto').classList.toggle('foto-expande');
})
/*}*/
/*NO se pudo hacer en el funciones.js x q se carga null, ya que corre x primera
vez cuando carga el index.php y es alli donde toma el valor null el btnTogglee
ya q el document.querySelector no encuentra el 'toggle-btnA' pues esta clase
se encuentra en el document validarIngresoAdmin.php, x eso se creo
este nuevo archivo para invocarlo solo en el document donde se encuentra la clase
toogle-btnA
*/
/*window.load*/
/*

function capturar(){ 
	console.log('sss');
   	const btnTogglee = document.querySelector('.toggle-btnA');
console.log(btnTogglee);}
btnTogglee.addEventListener('click',function(){
	console.log('sss');
    document.getElementById("sidebarA").classList.toggle('active');
    document.querySelector('#bodyAdmin').classList.toggle('mostrarBody-expande');
    document.querySelector('#foto').classList.toggle('foto-expande');
}) */