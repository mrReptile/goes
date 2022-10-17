var tabla;
var tabla_detalle;

$(document).ready(function(){
    tabla = $("#tabla").DataTable({
        "language": {
            "url": "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        }
    });

    tabla_detalle = $("#tabla_detalle").DataTable({
        "language": {
            "url": "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        },
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching" : false
    });
    
    cargar_datos();
});

function cargar_datos(){
    $.ajax({
        "url": base_url + 'inventario/cargar_datos',
        "datatype": 'json',
        "success": function(obj){
            tabla.clear().draw();

            $.each(obj, function (i, elemento) {
                tabla.row.add([
                    elemento.clave,
                    elemento.descripcion,
                    elemento.saldo_actual,
                    elemento.activo
                ]).draw().node();
            });
        }
    });
}