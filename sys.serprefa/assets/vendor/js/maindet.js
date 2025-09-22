
// Ver tabla usuario
function ver_tabla_detalle()
{
    $.ajax({
        type:"GET",
        url:"ajax/ver_tabla_detalle.php",
    }).done(function(msg)
    {
        $("#ver_tabla_detalle").html(msg);
	})
}


$('#btnClear').click(function() {
    $('#formEmpty').smkClear();
  });

    // Agregar usuario
$('#btnEmpty').click(function() {
    if ($('#formEmpty').smkValidate()) {
         //if( $.smkEqualPass('#pass1', '#pass2') ){
			 // Igual Password		 
			 
        var dataString='idfenvios='+$('#idfenvios').val()+
        '&idtipproducto='+$('#idtipproducto').val()+
        '&idempcompra='+$('#idempcompra').val()+
        '&cant_detenvios='+$('#cant_detenvios').val()+
        '&des_detenvios='+$('#des_detenvios').val()+
        '&agregar=1';
        $.ajax({
            type:"POST",
            url:"ajax/agregar_detalle.php",
            data:dataString
        }).done(function(data){	
		if(data==1){
				$.smkAlert({text: 'Se Registro Perfectamente',type: 'success'});
                $("#cant_detenvios").val('');
				$("#des_detenvios").val('');
				$("#formEmpty")[0].reset();
				ver_tabla_detalle();
            }
            else if(data==3){
                $.smkAlert({
                    text: 'Producto Duplicado',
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
function eliminar(id_detenvios) {
    var id=id_detenvios;
    $.ajax({
        type:"GET",
        url:"ajax/eliminar_detalle.php?id="+id
    }).done(function(data){
        if(data==1){
            $.smkAlert({
                text: 'Registro Eliminado',
                type: 'success'
            });
            ver_tabla_detalle();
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