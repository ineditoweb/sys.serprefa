
// Ver tabla usuario
function ver_tabla_usuario()
{
    $.ajax({
        type:"GET",
        url:"ajax/ver_tabla_usuario.php",
    }).done(function(msg)
    {
        $("#ver_tabla_usuario").html(msg);
	})
}

function ver_tabla_usuariodet(idreg)
{
	var id=idreg;
    $.smkAlert({text: 'Estas en Direcciones',type: 'success'});	
    $.ajax({
        type:"GET",
        url:"ajax/ver_tabla_usuariodet.php?id="+id,
    }).done(function(msg)
    {
        $("#ver_tabla_usuariodet").html(msg);
	})
}


$('#btnClear').click(function() {
    $('#formEmpty').smkClear();
  });

    // Agregar usuario
$('#btnEmpty').click(function() {
    if ($('#fcalen').smkValidate()) {
         //if( $.smkEqualPass('#pass1', '#pass2') ){
			 // Igual Password		 
			 
        var dataString='email='+$('#email').val()+
        '&contras='+$('#contras').val()+
        '&agregar=1';
        $.ajax({
            type:"POST",
            url:"ajax/agregar_usuario.php",
            data:dataString
        }).done(function(data){	
		if(data==1){
				$.smkAlert({text: 'Se Registro Perfectamente',type: 'success'});
                $("#direnv").val('');
				$("#formEmpty")[0].reset();
				ver_tabla_usuario();
            }
            else if(data==3){
                $.smkAlert({
                    text: 'Direccion Duplicado',
                    type: 'warning'
                });
            }
            else{
                $.smkAlert({
                    text: 'Error',
                    type: 'danger'
                });

            }
        })
    }
    //}
});



// Eliminar usuario
function eliminar(id_direnvio) {
    var id=id_direnvio;
    $.ajax({
        type:"GET",
        url:"ajax/eliminar_usuario.php?id="+id
    }).done(function(data){
        if(data==1){
            $.smkAlert({
                text: 'Registro Eliminado',
                type: 'success'
            });
            ver_tabla_usuario();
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