$('#btnEmptyy').click(function() {
if ($('#formEmptyy').smkValidate()) {

	var vtipdoc = document.getElementById("1");
	var vverfreg = '';
	
	if (vtipdoc.checked == true) {
	    var vtipdoct = 1;
	} else {

	    var vtipdoct = 2;
	}
	
	var vestjuridico = document.getElementById("estjuridico");
	
	if (vestjuridico.checked == true) {
	    var vestjuridicot = 1;
	} else {

	    var vestjuridicot = 0;
	}
	
	
	var vfile = '';
	var varchivo = $("#archivo1")[0].files.length;
	if (varchivo === 0) {
		vfile = ' ';
	} else {
		vfile = $("#archivo1").prop('files')[0];
	}
		
	
	

if (vtipdoct == 1) {	
	vverfreg = ($("#ccreg").val() != 0 && $("#doccompania").val()  != 0 && $("#nomcompania").val()  != ' ' && $("#nomreprlegal").val()  != ' ' && $("#dircompania").val()  != ' ' && $("#ema1compania").val()  != ' ' && $("#cel1compania").val()  != 0);
}

if (vtipdoct == 2) {	
	vverfreg = ($("#numpas").val() != 0 && $("#doccompania").val()  != 0 && $("#nomcompania").val()  != ' ' && $("#nomreprlegal").val()  != ' ' && $("#dircompania").val()  != ' ' && $("#ema1compania").val()  != ' ' && $("#cel1compania").val()  != 0);
}


if (vverfreg) {
	
	//var archivo1 = $("#archivo1").prop('files')[0];
	var idreg2 = $("#idreg2").val();
	var idcompania = $("#idcompania").val();
	//var estjuridico = vestjuridicot;
	var tdocumento = $("#tdocumento").val();
	var doccompania = $("#doccompania").val();
	var nomcompania = $("#nomcompania").val();
	//var tipdoc = vtipdoct;
	var tcedula = $("#tcedula").val();
	var ccreg = $("#ccreg").val();
	var numpas = $("#numpas").val();
	var nomreprlegal = $("#nomreprlegal").val();
	var archivox1 = $("#archivox1").val();
	var dircompania = $("#dircompania").val();
	var ema1compania = $("#ema1compania").val();
	var ema2compania = $("#ema2compania").val();
	var cel1compania = $("#cel1compania").val();
	var cel2compania = $("#cel2compania").val();
	var category = $("#category").val();
	var subcategory = $("#subcategory").val();
	var agregar = 1; 

	  var datos = new FormData();
	  
	  datos.append('archivo1', vfile);
	  datos.append('idreg2', idreg2);
	  datos.append('idcompania', idcompania);
	  datos.append('estjuridico', vestjuridicot);
	  datos.append('tdocumento', tdocumento);
	  datos.append('doccompania', doccompania);
	  datos.append('nomcompania', nomcompania);
	  datos.append('tipdoc', vtipdoct);
	  datos.append('tcedula', tcedula);
	  datos.append('ccreg', ccreg);
	  datos.append('numpas', numpas);
	  datos.append('nomreprlegal', nomreprlegal);
	  datos.append('archivox1', archivox1);
	  datos.append('dircompania', dircompania);
	  datos.append('ema1compania', ema1compania);
	  datos.append('ema2compania', ema2compania);
	  datos.append('cel1compania', cel1compania);
	  datos.append('cel2compania', cel2compania);
	  datos.append('category', category);
	  datos.append('subcategory', subcategory);
	  datos.append('agregar', agregar);
	  
        $.ajax({
            /*type: 'POST',
			url: './assets/vendor/jx/ing-003.php',
	        processData: false, 
    	    contentType: 'application/json', 
			dataType:"json",
			data: datos 
			*/
			
            type: 'POST',
			url: 'assets/vendor/jx/ing-004.php',
	        processData: false, 
    	    contentType: false, 
			data: datos 
			
        }).done(function(data){	
						
		//if(data.creg==1){
		if(data==1){
			
			
Swal.fire({
  title: 'SE ACTIVO CORRECTAMENTE',
  text: "POR FAVOR INGRESAR A SU PANEL",
  icon: 'sucess',
  confirmButtonColor: '#3085d6'
}).then((result) => {
  if (result.value) {

	location.href ="./";

  }
})
			
			
			
				//Swal.fire({icon: 'sucess', title: 'SE ACTIVO CORRECTAMENTE', text: 'POR FAVOR INGRESAR A SU PANEL', timer: 3000});
				//Swal.fire("SE ACTIVO CORRECTAMENTE","POR FAVOR INGRESAR A SU PANEL","sucess", 3000);
				//location.href ="./";
				//$("#idusu").val(data.idusureg);
				//$("#usuar").val(data.usuarreg);
				//$("#ema_usu").val(data.ema_usureg);
				//$("#tipusuar").val(data.tipusuarreg);
				//$("#datregistro").load("./assets/vendor/jx/enviarSs.php");
				//Swal.fire("Mensaje de Confirmacion","Si Estas Aqui","sucess");
		
				//$.smkAlert({text: 'Se Registro Perfectamente',type: 'success'});
                //$("#email").val('');
				//$("#contras").val('');
				//$("#formEmpty")[0].reset();
				//ver_tabla_dir();
        }
            else if(data==3){
				Swal.fire({icon: 'error', title: 'EL EMAIL O LA CEDULA YA EXISTEN', text: 'DEBE SELECCIONAR OTRO', timer: 3000});
				//Swal.fire("EL EMAIL O LA CEDULA YA EXISTEN","DEBE SELECCIONAR OTRO","error", 3000);
                //$.smkAlert({text: 'Registro Duplicado',type: 'warning'});
				//EL EMAIL O LA CEDULA YA EXISTEN, DEBE SELECCIONAR OTRO
            }
            //else if(data==4){
			//	Swal.fire("ERROR EN PROCESO","INTENTE NUEVAMENTE","error");
                //$.smkAlert({text: 'Registro Duplicado',type: 'warning'});
				//EL EMAIL O LA CEDULA YA EXISTEN, DEBE SELECCIONAR OTRO
            //}
			
        })

	
}

/*if (vtipdoct == 1 && $("#ccreg").val()  == '0') {	
				Swal.fire("NOOOOO","Debes rellenar cedula","sucess");
}
if (vtipdoct == 2 && $("#numpas").val()  == '0') {	
				Swal.fire("NOOOOO","Debes rellenar passs","sucess");
}

if ($("#movreg").val()  == 0) {	
				Swal.fire("NOOOOO","Debes rellenar Movil 1","sucess");
}

if ($("#dirreg").val()  == ' ') {	
				Swal.fire("NOOOOO","Debes rellenar Direccion","sucess");
}*/


}
});
