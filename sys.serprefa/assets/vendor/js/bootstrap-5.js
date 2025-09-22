$('#btnEmpty').click(function() {
if ($('#formEmpty').smkValidate()) {

		//var form_data = $(this).serialize();
        var dataString='email='+$('#email').val()+
        '&agregar=1';
        $.ajax({
            type:"POST",
            url:"./assets/vendor/jx/ing-005.php",
			dataType:"json",
            data:dataString
        }).done(function(data){	
						
		if(data.creg==1){
				Swal.fire({icon: 'sucess', title: 'SE ENVIO UN EMAIL', text: 'CON SU CLAVE ACTUAL', timer: 3000});
				//$("#email").val('');
				$("#formEmpty")[0].reset();
				//location.href ="./";
				//location.href ="./panel/";
				//$("#datregistro").load("./assets/vendor/jx/enviarSs.php");
        }
            else if(data.creg==3){
				Swal.fire({icon: 'error', title: 'EL EMAIL NO EXISTE', text: 'INTENTE DE NUEVO', timer: 3000});
				//Swal.fire("Intente Nuevamente","Registro No Existe","error", 3000);
                //$.smkAlert({text: 'Registro Duplicado',type: 'warning'});
            }
        })
    }
});