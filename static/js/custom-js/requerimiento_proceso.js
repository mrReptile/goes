var tabla;
var tabla_detalle;

$(document).ready(function(){
    tabla = $("#tabla").DataTable({
        "language": {
            "url" : "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        },
        "searching" : false,
        "info"      : false,
        "paging"    : false
    });

    tabla_detalle = $("#tabla_detalle").DataTable({
        "language": {
            "url" : "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        },
        "paging"    : false,
        "ordering"  : false,
        "info"      : false,
        "searching" : false
    });

    cargar_datos();
});

function cargar_datos(){

    $.ajax({
        "url"      : base_url + "requerimiento/cargar_requerimientos",
        "datatype" : "json",
        "success"  : function(obj){

            tabla.clear().draw();

            $.each(obj, function(i, elemento){
                tabla.row.add([
                    elemento.id_req,
                    elemento.observacion,
                    elemento.fecha,
                    elemento.estatus,
                    '<button class="btn btn-success" data-toggle="modal" data-target="#detalle_req"><i class="fa fa-eye"></i></button>'
                ])
                .draw()
                .node();
            });

        }
    })
    
}
