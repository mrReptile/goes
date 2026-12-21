var tabla;
var bienes;
var empledos;
var nuevo_empleado;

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
                        esc(elemento.NumEmp),
                        esc(elemento.Nombre),
                        esc(elemento.Apaterno) + ' ' + esc(elemento.Amaterno),
                        '<button class="btn btn-info" data-toggle="modal" data-target="#detalles" onclick="bienes_empleado(' 
                            + escNum(elemento.idEmpleado) + 
                        ')"><i class="fa fa-eye"></i></button>',
                        '<button class="btn btn-warning" data-toggle="modal" data-target="#cambio" onclick="empleado_anterior('
                            + escNum(elemento.idEmpleado) + ', '
                            + '\''
                            + escJs(elemento.Nombre + ' ' + elemento.Apaterno + ' ' + elemento.Amaterno) +
                        '\')"><i class="fa fa-right-left"></i></button>'
                    ]);
                })
                tabla.draw(); // una sola vez, despues de agregar todas las filas
            },
            error    : function(){
                alertify.error('Error en la conexión');
            }
        }
    });

    empleados = $("#empleados").DataTable({
        "language" : {
			"url": "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        },
        info       : false,
        pageLength : 5,
        ordering   : false,
        ajax : {
            url     : base_url + 'sistema/usuarios_sistema/cargar_usuarios',
            method  : 'get',
            success : function(obj){
                empleados.clear().draw();

                $.each(obj, function(i, elemento){
                    empleados.row
                    .add([
                        esc(elemento.NumEmp),
                        esc(elemento.Nombre) + ' ' + esc(elemento.Apaterno) + ' ' + esc(elemento.Amaterno),
                        '<button class="btn btn-warning" onclick="agregar_empleado('+ escNum(elemento.idEmpleado) + ', \'' + escJs(elemento.NumEmp) + '\', \'' + escJs(elemento.Nombre + ' ' + elemento.Apaterno + ' ' + elemento.Amaterno) + '\')"><i class="fa fa-plus"></i></button>'
                    ]);
                });
                empleados.draw(); // una sola vez, despues de agregar todas las filas
            },
            error   : function(){
                alertify.error("Error en la conexión");
            } 
        }
    });

    nuevo_empleado = $("#nuevo_empleado").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
		},
        info      : false,
        searching : false,
        paging    : false,
        ordering  : false
    });

    bienes = $("#bienes").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
		}
    });

    cargar_empleado();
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
                    esc(elemento.etiqueta),
                    esc(elemento.descripcion)
                ]);
            });
            bienes.draw(); // una sola vez, despues de agregar todas las filas

            document.getElementById("btn_pdf").href = base_url + 'sistema/bienes_sistema/pdf_bienes/' + idEmpleado;
        },
        error    : function(obj){
            alertify.error('Error en la conexión');           
        }
    });
}

function agregar_empleado(idEmpleado, numEmp, nombre){
    $.ajax({
        url      : base_url + 'sistema/bienes_sistema/agregar_empleado_completo',
        method   : 'post',
        datatype : 'json',
        data     : {
            idEmpleado : idEmpleado,
            numEmp     : numEmp,
            nombre     : nombre       
        },
        success  : function(obj){
            if(obj.resultado)
                alertify.success(obj.mensaje);
            else
                alertify.error(obj.mensaje);

            cargar_empleado();
        },
        error    : function(){
            alertify.error("Error en la conexión");
        }
    });
}

function cargar_empleado(){
    $.ajax({
        url     : base_url + 'sistema/bienes_sistema/cargar_empleado_completo',
        method  : 'get',
        success : function(obj){
            nuevo_empleado.clear().draw();

            $.each(obj, function(i, elemento){
                nuevo_empleado.row
                .add([
                    esc(elemento.numEmp),
                    esc(elemento.nombre),
                    '<button class="btn btn-danger" onclick="eliminar_empleado()"><i class="fa fa-trash"></i></button>'
                ]);
            });
            nuevo_empleado.draw(); // una sola vez, despues de agregar todas las filas
        },
        error   : function(){
            alertify.error("Error en la conexión");
        } 
    });
}

function eliminar_empleado(){
    $.ajax({
        url     : base_url + 'sistema/bienes_sistema/eliminar_empleado_completo',
        method  : 'get',
        success : function(){
            alertify.success("Se ha eliminado el empleado");
            cargar_empleado();
        },
        error   : function(){
            alertify.success("Error en la conexión");
        } 
    });
}

function empleado_anterior(idEmpleado, nombre){
    $("#empleado_anterior").val(idEmpleado);
    document.getElementById("empleado_actual").textContent = (nombre);
}