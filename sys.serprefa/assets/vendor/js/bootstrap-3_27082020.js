$('#btnEmpty').click(function() {
if ($('#formEmpty').smkValidate()) {
	
	var vestjuridico = document.getElementById("estjuridico");
	
	if (vestjuridico.checked == true) {
	    var vestjuridicot = 1;
	} else {

	    var vestjuridicot = 0;
	}
	
	//if (vckacepto.checked == true  && vckterminos.checked == true) {	
	
	var archivo = $("#archivo1").prop('files')[0];
	var idreg2 = $("#idreg2").val();
	var idcompania = $("#idcompania").val();
	var tdocumento = $("#tdocumento").val();
	var doccompania = $("#doccompania").val();
	var nomcompania = $("#nomcompania").val();
	var tcedula = $("#tcedula").val();
	var tipdoc = $("#tipdoc").val();
	var ccreg = $("#ccreg").val();
	var numpas = $("#numpas").val();
	var nomreprlegal = $("#nomreprlegal").val();	
	var dircompania = $("#dircompania").val();	
	var ema1compania = $("#ema1compania").val();	
	var ema2compania = $("#ema2compania").val();	
	var cel1compania = $("#cel1compania").val();	
	var cel2compania = $("#cel2compania").val();	
	var iddesestado3 = $("#iddesestado3").val();	
	var iddesmunicipio3 = $("#iddesmunicipio3").val();	
	var archivox = $("#archivox").val();		
	
	var agregar = 1; 

	  var datos = new FormData();
	  datos.append('vestjuridicot', vestjuridicot);
	  datos.append('archivo', archivo);
	  datos.append('idreg2', idreg2);
	  datos.append('idcompania', idcompania);
	  datos.append('tdocumento', tdocumento);
	  datos.append('doccompania', doccompania);
	  datos.append('nomcompania', nomcompania);
	  datos.append('tcedula', tcedula);
	  datos.append('tipdoc', tipdoc);  
	  datos.append('ccreg', ccreg); 
	  datos.append('numpas', numpas);
	  datos.append('nomreprlegal', nomreprlegal);
	  datos.append('dircompania', dircompania);
	  datos.append('ema1compania', ema1compania);
	  datos.append('ema2compania', ema2compania);
	  datos.append('cel1compania', cel1compania);
	  datos.append('cel2compania', cel2compania);
	  datos.append('iddesestado3', iddesestado3);
	  datos.append('iddesmunicipio3', iddesmunicipio3);	  
	  datos.append('archivox', archivox);	  	  
	  
	  datos.append('agregar', agregar);
	  
        $.ajax({
            type: 'POST',
			url: './assets/vendor/jx/ing-003.php',
	        processData: false, 
    	    contentType: false, 
			data: datos 
        }).done(function(data){	
						
		if(data.creg==1){
				Swal.fire("SE ACTIVO CORRECTAMENTE","POR FAVOR INGRESAR A SU PANEL","sucess");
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
            else if(data.creg==3){
				Swal.fire("EL EMAIL O LA CEDULA YA EXISTEN","DEBE SELECCIONAR OTRO","error");
                //$.smkAlert({text: 'Registro Duplicado',type: 'warning'});
				//EL EMAIL O LA CEDULA YA EXISTEN, DEBE SELECCIONAR OTRO
            }
			
        })




	//}//Verificar los CheckBox
}
});
