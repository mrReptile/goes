var tabla;
var tabla_detalle;

$(document).ready(function () {
	tabla = $("#tabla").DataTable({
		language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
		order : [0, 'desc'],
		ajax: {
			url: base_url + "sistema/bienes_sistema/cargar_historial",
			method: "get",
			success: function (obj) {
				tabla.clear().draw();
				$.each(obj, function (i, elemento) {
					tabla.row
						.add([
							esc(elemento.id_historial),
							esc(elemento.fecha_formato),
							esc(elemento.observaciones),
							'<button class="btn btn-info" data-toggle="modal" data-target="#detalle" onclick="detalle_historial(' +
								escNum(elemento.id_historial) +
								')"><i class="fa fa-eye"></i></button>',
						]);
				});
				tabla.draw(); // una sola vez, despues de agregar todas las filas
			},
			error: function (obj) {
				alertify.error("Error en la conexión");
			},
		},
	});

    tabla_detalle = $("#tabla_detalle").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
        ordering  : false,
        searching : false,
        ordering  : false
    });
});

function detalle_historial(id_historial) {
	$.ajax({
		url      : base_url + "sistema/bienes_sistema/detalle_historial",
		method   : "post",
        datatype : "json",
        data     : {
            id_historial : id_historial
        }, 
		success: function (obj) {
			tabla_detalle.clear().draw();

			if (obj.result) {
                document.getElementById("numero").textContent = obj.id_historial;
                document.getElementById("fecha").textContent = obj.fecha;
                document.getElementById("observaciones").textContent = obj.observaciones;
				document.getElementById("btn-pdf").href = base_url + "sistema/bienes_sistema/detalle_pdf/" + id_historial;

				$.each(obj.datos_bienes, function (i, elemento) {
                    tabla_detalle.row
                    .add([
                        esc(elemento.etiqueta),
                        esc(elemento.descripcion),
                        esc(elemento.empleado_anterior),
                        esc(elemento.empleado_nuevo)
                    ]);
                });
				tabla_detalle.draw(); // una sola vez, despues de agregar todas las filas
			}
            else{
                alertify.error(obj.mensaje);
            }
		},
		error: function () {
			alertify.error("Error en la conexión");
		},
	});
}
