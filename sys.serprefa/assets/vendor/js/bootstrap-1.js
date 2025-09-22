$('#btnEmpty').click(function() {

        var dataString='usuario='+$('#usuario').val()+
		'&contras='+$('#contras').val()+
        '&agregar=1';
        $.ajax({
            type:"POST",
            //url:"./assets/vendor/jx/ing-001.php",
			url:"./assets/vendor/cx/cxuser.php",
			dataType:"json",
            data:dataString
        }).done(function(data){	
						
		if(data.creg==1){

			var usuario = data.usuario;
			var contras = data.contras;

			var dataString='usuario='+usuario+
			'&contras='+contras+
			'&agregar=1';
			$.ajax({
				type:"POST",
				url:"./assets/vendor/jx/ing-001.php",
				//url:"./assets/vendor/cx/cxuser.php",
				dataType:"json",
				data:dataString
			}).done(function(data){	
							
			if(data.creg==1){
	
					location.href ="./panel/";
					$("#idusu").val(data.idusureg);
					$("#usuar").val(data.usuarreg);
					$("#nomusuar").val(data.nomusuarreg);
					$("#des_usu").val(data.des_usureg);
					$("#tipusuar").val(data.tipusuarreg);
			
			}
				else if(data.creg==3){
					Swal.fire({icon: 'error', title: 'Usuario Sistema', text: 'Registro No Existe', timer: 3000});
				}
			})
	
        }
            else if(data.creg==3){
				Swal.fire({icon: 'error', title: 'DataBase Usuario', text: 'Registro No Existe', timer: 3000});
            }
        })

});