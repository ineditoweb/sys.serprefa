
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

    // Agregar usuario
$('#btnEmpty').click(function() {
if ($('#formEmpty').smkValidate()) {


        var dataString='email='+$('#email').val()+
		'&contras='+$('#contras').val()+
        '&agregar=1';
        $.ajax({
            type:"POST",
            url:"ajax/agregar_dir.php",
            data:dataString
        }).done(function(data){	
		if(data==1){
				Swal.fire("Mensaje de Confirmacion","Se Registro Perfectamente","sucess");
				//$.smkAlert({text: 'Se Registro Perfectamente',type: 'success'});
                $("#cc_cliente").val('');
				$("#nom_cliente").val('');
				$("#ape_cliente").val('');
				$("#ema_cliente").val('');
				$("#mov_cliente").val('');
				$("#mov_cliente2").val('');
				$("#num_cuenta").val('');
				$("#formEmpty")[0].reset();
				//ver_tabla_dir();
            }
            else if(data==3){
				Swal.fire("Mensaje De Advertencia","Registro Duplicado","warning");
                //$.smkAlert({text: 'Registro Duplicado',type: 'warning'});
            }
        })
    }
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