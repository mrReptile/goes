var tabla;
var bienes;

$(document).ready(function(){
    tabla = $("#tabla").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
		},
        ajax : {
            url      : base_url + 'sistema/usuarios_sistema/cargar_usuarios',
            method   : 'get',
            datatype : 'json',
            success  : function(obj){
                tabla.clear().draw();

                $.each(obj, function (i, elemento){
                    tabla.row
                    .add([
                        elemento.NumEmp,
                        elemento.Nombre,
                        elemento.Apaterno + ' ' + elemento.Amaterno,
                        '<button class="btn btn-info" data-toggle="modal" data-target="#detalles" onclick="bienes_empleado(' 
                            + elemento.idEmpleado + 
                        ')"><i class="fa fa-eye"></i></button>',
                        '<button class="btn btn-warning" onclick="cambiar_resguardos('
                            + elemento.idEmpleado +
                        ')"><i class="fa fa-right-left"></i></button>'
                    ])
                    .draw()
                    .node();
                })
            },
            error    : function(){
                alertify.error('Error en la conexión');
            }
        }
    });

    bienes = $("#bienes").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
		}
    });

});

function bienes_empleado(idEmpleado){
    $.ajax({
        url      : base_url + 'sistema/bienes_sistema/bienes_empleado',
        method   : 'post',
        datatype : 'json',
        data     : { idEmpleado : idEmpleado },
        success  : function(obj){
            bienes.clear().draw();

            $.each(obj, function(i, elemento){
                bienes.row
                .add([
                    elemento.etiqueta,
                    elemento.descripcion
                ])
                .draw()
                .node();
            });
        },
        error    : function(obj){
            alertify.error('Error en la conexión');           
        }
    });
}