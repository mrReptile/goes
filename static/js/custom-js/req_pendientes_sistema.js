var tabla;
var tabla_detalle;
var tabla_editar;

$(document).ready(function(){

    tabla = $("#tabla").DataTable({
        language : {
            url  : "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        }
    });

    tabla_detalle = $("#tabla_detalle").DataTable({
        language : {
            url  : "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json" 
        },
        "searching" : false,
        "paging"    : false,
        "ordering"  : false,
        "info"      : false
    });

    tabla_editar = $("#tabla_editar").DataTable({
        language : {
            url  : "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        },
        "searching" : false,
        "paging"    : false,
        "ordering"  : false,
        "info"      : false
    });

    cargar_datos();
});

function cargar_datos(){
    $.ajax({
        "url"      : base_url + "sistema/requerimiento/cargar_pendientes",
        "datatype" : "json",
        "success"  : function(obj){
            tabla.clear().draw();

            $.each(obj, function(i, elemento){
                tabla.row
                .add([
                    esc(elemento.id_req),
                    esc(elemento.Apaterno) + " " + esc(elemento.Amaterno) + " " + esc(elemento.Nombre),
                    esc(elemento.fecha),
                    esc(elemento.estatus),
                    '<button class="btn btn-warning" data-toggle="modal" data-target="#editar_req" onclick="editar_detalle('+
                    escNum(elemento.id_req) +
                    ')"><i class="fa fa-edit"></i></button>',
                    '<button class="btn btn-success btn-lg btn-block" onclick="aceptar('+
                    escNum(elemento.id_req) +
                    ')"><i class="fa fa-check"></i></button>'
                ]);
            });
            tabla.draw(); // una sola vez, despues de agregar todas las filas
        } 
    });
}

function editar_detalle(id_req){
    $.ajax({
        "url"      : base_url + "sistema/requerimiento/ver_detalle",
        "datatype" : "json",
        "data"     : { "id_req" : id_req },
        "method"   : "POST",
        "success"  : function(obj){

            document.getElementById("editar_folio").textContent = obj[0].id_req;
            document.getElementById("editar_nombre").textContent = obj[0].Apaterno + " " + obj[0].Amaterno + " " + obj[0].Nombre;
            document.getElementById("editar_fecha").textContent = obj[0].fecha;

            tabla_editar.clear().draw();

            $.each(obj, function(i, elemento){
                tabla_editar.row
                .add([
                    esc(elemento.clave),
                    esc(elemento.descripcion),
                    esc(elemento.saldo_actual),
                    '<input id="e_'+ esc(elemento.id_prod) +'" class="form-control" style="width: 50px;" value="'+ esc(elemento.cantidad) +'">',
                    '<button class="btn btn-success btn-lg btn-block" onclick="actualizar_cantidad('+ escNum(elemento.id_req) + ", " + escNum(elemento.id_prod) +')"><i class="fa fa-check"></i></button>'
                ]);
            });
            tabla_editar.draw(); // una sola vez, despues de agregar todas las filas
        }
    });  
}

function actualizar_cantidad(id_req, id_prod){
    //se obtiene el valor input de cantidad en base al id_prod 
    //que es el id del input, con le prefio e_
    var cantidad = $("#e_"+id_prod).val();

    $.ajax({
        "url"      : base_url + "sistema/requerimiento/actualizar_cantidad",
        "datatype" : "json",
        "method"   : "POST",
        "data"     : { 
            "id_req"   : id_req,
            "id_prod"  : id_prod,
            "cantidad" : cantidad
        },
        "success"  : function(obj){
            if (obj && obj.resultado) alertify.success(obj.mensaje); else alertify.error((obj && obj.mensaje) || "Se ha producido un error");
        }
    });
}

function aceptar(id_req){
    $.ajax({
        "url"      : base_url + "sistema/requerimiento/aceptar_requerimiento",
        "datatype" : "json",
        "method"   : "POST",
        "data"     : { "id_req" : id_req },
        "success"  : function(obj){
            // Aviso + recarga solo de la tabla (sin recargar la pagina)
            if (obj && obj.resultado) alertify.success(obj.mensaje);
            else alertify.error((obj && obj.mensaje) || "Se ha producido un error");
            cargar_datos();
        },
        "error"    : function(){
            alertify.error("Error en la conexión");
        }
    });
}