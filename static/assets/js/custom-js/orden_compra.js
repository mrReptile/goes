var tabla_productos;
var tabla_agregar;

var tabla_detalle;
var tabla_detalle_2;

$(document).ready(function () {
	tabla = $("#tabla").DataTable({
		language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
	});

    tabla2 = $("#tabla-2").DataTable({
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

    tabla_detalle_2 = $("#tabla_detalle").DataTable({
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
		url: base_url + "admin/inventario_admin/cargar_datos",
		datatype: "json",
		success: function (obj) {
			tabla.clear().draw();

			$.each(obj, function (i, elemento) {
				if (elemento.activo === "si") {
					tabla.row
						.add([
							elemento.clave,
							elemento.descripcion,
							elemento.saldo_actual,
							elemento.tipo_unidad,
							'<button class="btn btn-success" data-toggle="modal" data-target="#agregar" onclick="agregar('+ 
							elemento.id_prod +
                            ", \'" +
                            elemento.clave +
							'\')"><i class="fa-solid fa-plus"></i></button>'
						])
						.draw()
						.node();
				}
			});
		},
	});
}

function agregar(id_prod, clave){
	document.form_agregar.btn_agregar.value = id_prod;
    document.getElementById("agregar_clave").innerHTML = clave;
}

function agregar_producto(){
    alert(document.getElementById("agregar_clave").textContent);
}