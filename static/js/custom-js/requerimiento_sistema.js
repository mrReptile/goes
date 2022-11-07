var tabla;
var tabla_detalle;

$(document).ready(function(){
    tabla  = $("#tabla").DataTable({
        "language" : {
			"url": "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        }
    });

    tabla_detalle  = $("#tabla_detalle").DataTable({
        "language" : {
			"url": "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        },
        "searching" : false,
        "info"      : false,
        "paging"    : false,

    });

    cargar_datos();
});



function cargar_datos(){
    
    $.ajax({
        "url"      : base_url + "sistema/requerimiento/cargar_todos",
        "datatype" : "json",
        "success"   : function(obj){
            tabla.clear().draw();

            $.each(obj, function(i, elemento){
                tabla.row
                .add([
                    elemento.id_req,
                    elemento.Apaterno + " " + elemento.Amaterno + " " +elemento.Nombre,
                    elemento.fecha,
                    elemento.estatus,
                    '<button class="btn btn-info" data-toggle="modal" data-target="#detalle_req" onclick = ver_detalle('+
                    elemento.id_req +
                    ')><i class="fa fa-eye"></i></button>'
                ])
                .draw()
                .node();
            });

        } 
    });

}

function ver_detalle(id_req){

    $.ajax({
        "url"      : base_url + "sistema/requerimiento/ver_detalle",
        "datatype" : "json",
        "method"   : "post",
        "data"     : { "id_req" : id_req },
        "success"  : function(obj){

            $("#id_req").val(obj[0].id_req);
            document.getElementById("folio").innerHTML = obj[0].id_req;
            document.getElementById("fecha").innerHTML = obj[0].fecha;
            document.getElementById("obs").innerHTML = obj[0].observacion;
            document.getElementById("estatus").innerHTML = obj[0].estatus;

            document.getElementById("btn-pdf").href = base_url + "sistema/Pdf/pdf_requerimiento/" + obj[0].id_req;

            tabla_detalle.clear().draw();
            $.each(obj, function(i, elemento){
                tabla_detalle.row.add([
                    elemento.clave,
                    elemento.descripcion,
                    elemento.cantidad
                ])
                .draw()
                .node();
            });
        }
    });

}



