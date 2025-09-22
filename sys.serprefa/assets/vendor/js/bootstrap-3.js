$('#btnEmpty').click(function() {
if ($('#formEmpty').smkValidate()) {

	var vtipdoc = document.getElementById("1");
	var vverfreg = '';
	
	if (vtipdoc.checked == true) {
	    var vtipdoct = 1;
	} else {

	    var vtipdoct = 2;
	}
	
	/*var vestjuridico = document.getElementById("estjuridico");
	
	if (vestjuridico.checked == true) {
	    var vestjuridicot = 1;
	} else {

	    var vestjuridicot = 0;
	}
	*/
	
	var vfile = '';
	var varchivo = $("#archivo")[0].files.length;
	if (varchivo === 0) {
		vfile = ' ';
	} else {
		vfile = $("#archivo").prop('files')[0];
	}
		
	
	

if (vtipdoct == 1) {	
	vverfreg = ($("#ccreg").val() != 0 && $("#movreg").val()  != 0 && $("#dirreg").val()  != ' ');
}

if (vtipdoct == 2) {	
	vverfreg = ($("#numpas").val() != 0 && $("#movreg").val()  != 0 && $("#dirreg").val()  != ' ');
}


if (vverfreg) {
	
	//var archivo = $("#archivo").prop('files')[0];
	var idreg = $("#idreg").val();
	var tcedula = $("#tcedula").val();
	var ccreg = $("#ccreg").val();
	var numpas = $("#numpas").val();
	var nomreg = $("#nomreg").val();
	var apereg = $("#apereg").val();
	var emareg = $("#emareg").val();
	var emareg2 = $("#emareg2").val();
	var movreg = $("#movreg").val();	
	var movreg2 = $("#movreg2").val();	
	var dirreg = $("#dirreg").val();	
	var archivox1 = $("#archivox1").val();	
	var obsgenerales = $("#obsgenerales").val();	
	var category = $("#category").val();	
	var subcategory = $("#subcategory").val();		
	var agregar = 1; 

	  var datos = new FormData();
	  
	  datos.append('tipdoc', vtipdoct);
	  
	  datos.append('idreg', idreg);
	  datos.append('tcedula', tcedula);
	  datos.append('ccreg', ccreg);
	  datos.append('numpas', numpas);
	  datos.append('nomreg', nomreg);
	  datos.append('apereg', apereg);
	  datos.append('emareg', emareg);
	  datos.append('emareg2', emareg2);
	  datos.append('movreg', movreg);  
	  datos.append('movreg2', movreg2); 
	  datos.append('dirreg', dirreg);
	  datos.append('archivox1', archivox1);
	  datos.append('archivo', vfile);
	  datos.append('obsgenerales', obsgenerales);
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
			url: 'assets/vendor/jx/ing-003.php',
	        processData: false, 
    	    contentType: false, 
			data: datos 
			
        }).done(function(data){	
						
		//if(data.creg==1){
		if(data==1){
				Swal.fire({icon: 'sucess', title: 'SE ACTIVO CORRECTAMENTE', text: 'POR FAVOR INGRESAR A SU PANEL', timer: 3000});
				//Swal.fire("SE ACTIVO CORRECTAMENTE","POR FAVOR INGRESAR A SU PANEL","sucess", 3000);
				location.href ="./";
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
