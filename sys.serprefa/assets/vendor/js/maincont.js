
// Ver tabla usuario
function ver_tabla_contacto()
{
    $.ajax({
        type:"GET",
        url:"ajax/ver_tabla_contacto.php",
    }).done(function(msg)
    {
        $("#ver_tabla_contacto").html(msg);
	})
}


function ver_tabla_contactodet(idreg)
{
	var id=idreg;
    $.smkAlert({text: 'Estas en Contacto',type: 'success'});		
    $.ajax({
        type:"GET",
        url:"ajax/ver_tabla_contactodet.php?id="+id,
    }).done(function(msg)
    {
        $("#ver_tabla_contactodet").html(msg);
	})
}


$('#btnClearr').click(function() {
    $('#formEmptyy').smkClear();
  });

    // Agregar usuario
$('#btnEmptyy').click(function() {
    if ($('#formEmptyy').smkValidate()) {
         //if( $.smkEqualPass('#pass1', '#pass2') ){
			 // Igual Password		 
			 
        var dataString='idreg2='+$('#idreg2').val()+
        '&nom_percontacto='+$('#nom_percontacto').val()+
        '&ape_percontacto='+$('#ape_percontacto').val()+
        '&mov1_percontacto='+$('#mov1_percontacto').val()+
        '&mov2_percontacto='+$('#mov2_percontacto').val()+
		'&ema_percontacto='+$('#ema_percontacto').val()+
        '&agregar=1';
        $.ajax({
            type:"POST",
            url:"ajax/agregar_contacto.php",
            data:dataString
        }).done(function(data){	
		if(data==1){
				$.smkAlert({text: 'Se Registro Perfectamente',type: 'success'});
                $("#nom_percontacto").val('');
				$("#ape_percontacto").val('');
				$("#mov1_percontacto").val('');
				$("#mov2_percontacto").val('');
				$("#ema_percontacto").val('');
				$("#formEmpty")[0].reset();
				ver_tabla_contacto();
            }
            else if(data==3){
                $.smkAlert({
                    text: 'Nombre Contacto Duplicado',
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
function eliminarr(id_percontacto) {
    var id=id_percontacto;
    $.ajax({
        type:"GET",
        url:"ajax/eliminar_contacto.php?id="+id
    }).done(function(data){
        if(data==1){
            $.smkAlert({
                text: 'Registro Eliminado',
                type: 'success'
            });
            ver_tabla_contacto();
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