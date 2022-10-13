var tabla;
var tabla_detalle;

$(document).ready(function () {
	tabla = $("#tabla").DataTable({
		language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
	});

	tabla_detalle = $("#tabla_detalle").DataTable({
		language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
		paging: false,
		ordering: false,
		info: false,
		searching: false,
	});

	cargar_datos();
});

function cargar_datos() {
	$.ajax({
		url: base_url + "admin/orden_compra/cargar_ordenes",
		datatype: "json",
		success: function (obj) {
			tabla.clear().draw();

			$.each(obj, function (i, elemento) {
					tabla.row
						.add([
                            (i + 1),
							elemento.num_orden,
							elemento.fecha,
                            '<button class="btn btn-warning" data-toggle="modal" data-target="#editar" onclick="(datos_modal(' +
                            elemento.num_orden +
                            '))"><i class="fa-solid fa-edit"></i></button>',

							'<button class="btn btn-success" data-toggle="modal" data-target="#detalle_orden" onclick="ver_datos('+ 
							elemento.num_orden +
							')"><i class="fa-solid fa-eye"></i></button>'
						])
						.draw()
						.node();
			});

		},
	});
}

function ver_datos(num_orden){
    $.ajax({
        url: base_url + "admin/orden_compra/ver_detalle",
        datatype: "json",
        method: "post",
        data: { "num_orden" : num_orden },
        success: function(){
            
        }
    });
}