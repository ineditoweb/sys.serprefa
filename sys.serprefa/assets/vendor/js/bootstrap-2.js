$('#btnEmpty').click(function() {
if ($('#formEmpty').smkValidate()) {
	
	var vckacepto = document.getElementById("customCheckLogin");
	var vckterminos = document.getElementById("customCheckLogin2");
	var vtipocli = document.getElementById("1");
	
	if (vtipocli.checked == true) {
	    var vtipoclit = 1;
	} else {

	    var vtipoclit = 2;
	}
	
	if (vckacepto.checked == true  && vckterminos.checked == true) {	
	


		//var form_data = $(this).serialize();
        var dataString='email='+$('#email').val()+
		'&contras='+$('#contras').val()+
		'&nombre='+$('#nombre').val()+
		'&apellido='+$('#apellido').val()+
		'&tipocli='+vtipoclit+
        '&agregar=1';
        $.ajax({
            type:"POST",
            url:"./assets/vendor/jx/ing-002.php",
			dataType:"json",
            data:dataString
        }).done(function(data){	
						
		if(data.creg==1){
				Swal.fire({icon: 'sucess', title: 'SE REGISTRO CORRECTAMENTE', text: 'POR FAVOR VERIFICAR SU EMAIL Y LUEGO ACTIVAR LA CUENTA', timer: 3000});
				//Swal.fire("SE REGISTRO CORRECTAMENTE","POR FAVOR VERIFICAR SU EMAIL Y LUEGO ACTIVAR LA CUENTA","sucess", 3000);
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
				Swal.fire({icon: 'error', title: 'EL EMAIL YA EXISTE', text: 'DEBE SELECCIONAR OTRO', timer: 3000});
				//Swal.fire("EL EMAIL YA EXISTE","DEBE SELECCIONAR OTRO","error", 3000);
                //$.smkAlert({text: 'Registro Duplicado',type: 'warning'});
            }
        })




	}//Verificar los CheckBox
}
});
