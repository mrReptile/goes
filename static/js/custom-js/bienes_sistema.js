var tabla;
var bien_enviar;

$(document).ready(function(){
    tabla = $("#tabla").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
		},
        serverSide : true,
        processing : true,
        order      : [],
        ordering   : false,
        ajax: {
            url : base_url + 'sistema/bienes_sistema/cargar_datos',
            type : 'POST'
        }
    });

    empleados = $("#empleados").DataTable({
        language : {
            url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        },
        pageLength : 6,
        ajax : {
            url      : base_url + 'sistema/usuarios_sistema/cargar_usuarios',
            method   : 'get',
            datatype : 'json',
            success  : function(obj){
                empleados.clear().draw();

                $.each(obj, function (i, elemento){
                    empleados.row
                    .add([
                        elemento.NumEmp,
                        elemento.Nombre + ' ' + elemento.Apaterno + ' ' + elemento.Amaterno,
                        '<button class="btn btn-success btn-block" onclick="cambio_resguardo(' 
                            + elemento.idEmpleado + 
                        ')"><i class="fa fa-check"></i></button>' 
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
    
});

function ver_detalles(id_bien){
    $.ajax({
        url      : base_url + 'sistema/bienes_sistema/ver_detalles',
        method   : 'post',
        datatype : 'json',
        data     : { id_bien : id_bien },
        success  : function(obj){
            document.getElementById("factura").innerHTML = obj.factura;
            document.getElementById("fecha_factura").innerHTML = obj.fecha_factura;
            document.getElementById("proveedor").innerHTML = obj.proveedor;
            document.getElementById("etiqueta").innerHTML = obj.etiqueta;
            document.getElementById("resguardante").innerHTML = obj.resguardante;
            document.getElementById("modelo").innerHTML = obj.modelo;
            document.getElementById("desc").innerHTML = obj.descripcion;
            document.getElementById("obs").innerHTML = obj.observaciones;
            document.getElementById("comentarios").innerHTML = obj.comentarios;
        },
        error    : function(){
            alertify.error('Error en la conexión');
        } 
    });
}

function resguardo(id_bien){
    
    $.ajax({
        url      : base_url + 'sistema/bienes_sistema/ver_detalles',
        method   : 'post',
        datatype : 'json',
        data     : { id_bien : id_bien },
        success  : function(obj){
            bien_enviar = id_bien;
            document.getElementById("etiqueta_2").innerHTML = obj.etiqueta;
            document.getElementById("resguardante_2").innerHTML = obj.resguardante;
            document.getElementById("resguardante_actual").value = obj.idEmpleado;
        }
    });
}

function cambio_resguardo(idEmpleado){
    $.ajax({
        url      : base_url + 'sistema/bienes_sistema/cambio_bien',
        method   : 'post',
        datatype : 'json',
        data     : {
            id_bien        : bien_enviar,
            idEmpleado     : idEmpleado,
            idEmpleado_old : $("#resguardante_actual").val(),
            observaciones  : $("#observaciones").val()
        },
        success  : function(obj){
            alertify.success(obj.mensaje);
            $("#mover").modal('hide');
            $("#observaciones").value = '';
        },
        error : function(obj){
            alertify.error("Ha ocurrido un error");
        }
    });
}

function agregar_carrito(id_bien, etiqueta, idEmpleado, descripcion){
    $.ajax({
        url      : base_url + 'sistema/bienes_sistema/agregar_carrito',
        method   : 'post',
        datatype : 'json',
        data     : {
            id_bien     : id_bien,
            etiqueta    : etiqueta,
            idEmpleado  : idEmpleado,
            descripcion : descripcion
        },
        success  : function(obj){
            if(obj.resultado)
                alertify.success(obj.mensaje);
            else
                alertify.error(obj.mensaje);
        },
        error    : function() {
            alertify.error("Error en la conexión");
        }
    });    
}

function eliminar(id_bien, etiqueta){
    document.getElementById("id_bien").value = id_bien;
    document.getElementById("etiqueta_baja").innerHTML = etiqueta;
}