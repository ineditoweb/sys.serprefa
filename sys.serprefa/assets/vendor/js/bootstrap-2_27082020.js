
// Ver tabla usuario
function ver_tabla_dir()
{
    $.ajax({
        type:"GET",
        url:"ajax/ver_tabla_dir.php",
    }).done(function(msg)
    {
        $("#ver_tabla_dir").html(msg);
	})
}


$('#btnClear').click(function() {
    $('#formEmpty').smkClear();
  });

$('#btnEmpty').click(function() {
if ($('#formEmpty').smkValidate()) {
	if($('#ckacepto').prop('checked') && $('#ckterminos').prop('checked')) {
		
		//var form_data = $(this).serialize();
        var dataString='email='+$('#email').val()+
		'&contras='+$('#contras').val()+
		'&nombre='+$('#nombre').val()+
		'&apellido='+$('#apellido').val()+
		'&tipocli='+$('#tipocli').val()+
        '&agregar=1';
        $.ajax({
            type:"POST",
            url:"./assets/vendor/jx/ing-002.php",
			dataType:"json",
            data:dataString
        }).done(function(data){	
						
		if(data.creg==1){
				Swal.fire("SE REGISTRO CORRECTAMENTE","POR FAVOR VERIFICAR SU EMAIL Y LUEGO ACTIVAR LA CUENTA","sucess");
				location.href ="./web/";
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
				Swal.fire("EL EMAIL YA EXISTE","DEBE SELECCIONAR OTRO","error");
                //$.smkAlert({text: 'Registro Duplicado',type: 'warning'});
            }
        })
    }//Verificar los CheckBox
	}
});



// Eliminar usuario
function eliminar(id_denvdircont) {
    var id=id_denvdircont;
    $.ajax({
        type:"GET",
        url:"ajax/eliminar_dir.php?id="+id
    }).done(function(data){
        if(data==1){
            $.smkAlert({
                text: 'Registro Eliminado',
                type: 'success'
            });
            ver_tabla_dir();
            $("#eliminar").modal('hide');
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
        }
        else{
            $.smkAlert({
                text: 'Error',
                type: 'danger'
            });
        }
    })
}


// Editar estado activo
function activo(id_usuario)
{
	var id=id_usuario;
	$.ajax({
        type:"GET",
		url:"ajax/editar_estado_activo_usuario.php?id="+id,
    }).done(function(data){
        ver_tabla_usuario();
    })

}

// Editar estado inactivo
function inactivo(id_usuario)
{
	var id=id_usuario;
	$.ajax({
		type:"GET",
		url:"ajax/editar_estado_inactivo_usuario.php?id="+id,
    }).done(function(data){
        ver_tabla_usuario();
    })
}

// Editar rol administrador
function admi(id_usuario)
{
	var id=id_usuario;
	$.ajax({
			type:"GET",
			url:"ajax/editar_rol_admi.php?id="+id,
    }).done(function(data){
    ver_tabla_usuario();
    })

}

// Editar rol usuario
function usuario(id_usuario)
{
	var id=id_usuario;
	$.ajax({
			type:"GET",
			url:"ajax/editar_rol_usuario.php?id="+id,
    }).done(function(data){
    ver_tabla_usuario();
    })
}