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
        "url": base_url + 'requerimiento/cargar_req_actual',
        "datatype": 'json',
        "success": function(obj){
            tabla.clear().draw();

            $.each(obj, function (i, elemento) {
                tabla.row.add([
                    elemento.clave,
                    elemento.desc,
                    elemento.cantidad,
                    '<button class="btn btn-danger" data-toggle="modal" data-target="#agregar" onclick="eliminar('+
                    elemento.id_producto +
                    ')"><i class="fa fa-trash"></i></button>'
                ]).draw().node();
            });
        }
    });
}

function eliminar(id_producto){

	$.ajax({
		url: base_url + "requerimiento/eliminar_producto",
		datatype: "json",
		method: "post",
		data: { id_producto: id_producto },
		success: function () {
			cargar_datos();
		},
	});
	
}