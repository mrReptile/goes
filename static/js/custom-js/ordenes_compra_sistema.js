var tabla;
var tabla_detalle;

var tabla_modal;
var tabla_modal_detalle;

$(document).ready(function () {
	tabla = $("#tabla").DataTable({
		language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
	});

    tabla_modal = $("#tabla_modal").DataTable({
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

    tabla_moda_detalle = $("#tabla_detalle").DataTable({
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
		url: base_url + "sistema/orden_compra/cargar_ordenes",
		datatype: "json",
		success: function (obj) {
			tabla.clear().draw();

			$.each(obj, function (i, elemento) {
					tabla.row
						.add([
                            (i + 1),
							esc(elemento.num_orden),
							esc(elemento.fecha),
                            '<button class="btn btn-success" data-toggle="modal" data-target="#detalle_orden" onclick="ver_datos(\''+ 
							escJs(elemento.num_orden) +
							'\')"><i class="fa-solid fa-eye"></i></button>',

                            '<button class="btn btn-warning" data-toggle="modal" data-target="#editar" onclick="(editar(\'' +
                            escJs(elemento.num_orden) +
                            '\'))"><i class="fa-solid fa-edit"></i></button>',

                            '<button class="btn btn-danger" data-toggle="modal" data-target="#eliminar" onclick="eliminar_orden(\''+ 
							escJs(elemento.num_orden) +
							'\')"><i class="fa-solid fa-trash"></i></button>'
						]);
			});
			tabla.draw(); // una sola vez, despues de agregar todas las filas

		},
	});
}

function ver_datos(num_orden){
    $.ajax({
        url: base_url + "sistema/orden_compra/ver_detalle",
        datatype: "json",
        method: "post",
        data: { "num_orden" : num_orden },
        success: function(obj){

            tabla_modal.clear().draw();
            document.getElementById("num_modal").innerHTML = '<strong>'+ esc(obj[0].num_orden) +'</strong>';
            document.getElementById("fecha_modal").innerHTML = '<strong>'+ esc(obj[0].fecha) +'</strong>';

            $.each(obj, function (i, elemento) {
                tabla_modal.row
                    .add([
                        esc(elemento.clave),
                        esc(elemento.descripcion),
                        esc(elemento.cantidad)
                    ]);

            });
            tabla_modal.draw(); // una sola vez, despues de agregar todas las filas
            
        }
    });
}

function editar(num_orden){
    alertify.message("Trabajo en progreso");
}

function eliminar_orden(num_orden){
    //para realizar la accion utiliza sp de ver_detalle
    //posteriormente se hace call al elimiar_orden
    //dentro del bucle para  ver_detalle
}