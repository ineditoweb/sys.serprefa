$('#btnEmpty').click(function() {
//if ($('#formEmpty').smkValidate()) {

	//alert($('input[name=inlineRSer1]:checked', '#formEmpty').val());

		//var inlineRSer1 = $('input[name=inlineRSer1]:checked', '#formEmpty').val();
        var dataString='usuario='+$('#usuario').val()+
		'&contras='+$('#contras').val()+
		//'&inlineRSer1='+$('input[name=inlineRSer1]:checked', '#formEmpty').val()+
        '&agregar=1';
        $.ajax({
            type:"POST",
            url:"./assets/vendor/jx/ing-001.php",
			dataType:"json",
            data:dataString
        }).done(function(data){	
						
		if(data.creg==1){
				location.href ="./panel/";
				$("#idusu").val(data.idusureg);
				$("#usuar").val(data.usuarreg);
				$("#des_usu").val(data.des_usureg);
				$("#tipusuar").val(data.tipusuarreg);				
        }
            else if(data.creg==3){
				Swal.fire({icon: 'error', title: 'Intente Nuevamente', text: 'Registro No Existe', timer: 3000});
				//Swal.fire("Intente Nuevamente","Registro No Existe","error", 3000);
                //$.smkAlert({text: 'Registro Duplicado',type: 'warning'});
            }
        })
//    }
});