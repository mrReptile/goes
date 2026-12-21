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
                        esc(elemento.NumEmp),
                        esc(elemento.Nombre) + ' ' + esc(elemento.Apaterno) + ' ' + esc(elemento.Amaterno),
                        '<button class="btn btn-success btn-block" onclick="cambio_resguardo(' 
                            + escNum(elemento.idEmpleado) + 
                        ')"><i class="fa fa-check"></i></button>' 
                    ]);
                })
                empleados.draw(); // una sola vez, despues de agregar todas las filas
            },
            error    : function(){
                alertify.error('Error en la conexión');
            }
        }
    });

    cargar_categorias();
    
});

function ver_detalles(id_bien){
    $.ajax({
        url      : base_url + 'sistema/bienes_sistema/ver_detalles',
        method   : 'post',
        datatype : 'json',
        data     : { id_bien : id_bien },
        success  : function(obj){
            document.getElementById("factura").textContent = obj.factura;
            document.getElementById("fecha_factura").textContent = obj.fecha_factura;
            document.getElementById("proveedor").textContent = obj.proveedor;
            document.getElementById("etiqueta").textContent = obj.etiqueta;
            document.getElementById("resguardante").textContent = obj.resguardante;
            document.getElementById("modelo").textContent = obj.modelo;
            document.getElementById("desc").textContent = obj.descripcion;
            document.getElementById("obs").textContent = obj.observaciones;
            document.getElementById("comentarios").textContent = obj.comentarios;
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
            document.getElementById("etiqueta_2").textContent = obj.etiqueta;
            document.getElementById("resguardante_2").textContent = obj.resguardante;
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
    document.getElementById("etiqueta_baja").textContent = etiqueta;
}

function editar(id_bien){
    $.ajax({
        url      : base_url + 'sistema/bienes_sistema/ver_detalles',
        method   : 'post',
        datatype : 'json',
        data     : { id_bien : id_bien },
        success  : function(obj){
            $("#id_modal").val(obj.id_bien);

            $("#etiqueta_modal").val(obj.etiqueta);
            document.getElementById("categoria_modal").value = obj.id_categoria;
            $("#descripcion_modal").val(obj.descripcion);
            $("#comentarios_modal").val(obj.comentarios);
            $("#fabricante_modal").val(obj.fabricante);
            $("#modelo_modal").val(obj.modelo);
            $("#serie_modal").val(obj.serie);
            $("#factura_modal").val(obj.factura);
            $("#fecha_modal").val(obj.fecha_factura);
            $("#proveedor_modal").val(obj.proveedor);
            $("#orden_compra_modal").val(obj.orden_compra);
            $("#ubicacion_modal").val(obj.ubicacion);
            $("#observaciones_modal").val(obj.observaciones);
        },
        error    : function(){
            alertify.error('Error en la conexión');
        } 
    });
}

function cargar_categorias(){
    $.ajax({
        url      : base_url + 'sistema/bienes_sistema/categorias_bienes',
        method   : 'get',
        success  : function(obj){
            obj.forEach(llenar_cat);
        },
        error    : function(){
            alertify.error("Error en la conexión");
        }
    });
}

function llenar_cat(item, index){
    $("#categoria_modal").append(
        "<option value='" + esc(item.id_cat) +"'>"+ esc(item.nombre) +"</option>"
    );
}