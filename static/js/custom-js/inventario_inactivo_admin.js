var tabla;
var tabla_detalle;

$(document).ready(function () {
	tabla = $("#tabla").DataTable({
		language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
		dom: 'Bfrtip',
        buttons: [
            'excel', 'pdf'
        ]
	});

	cargar_datos();
	cargar_categorias();
});

function cargar_datos() {
	$.ajax({
		url: base_url + "admin/inventario_inactivo/cargar_datos",
		datatype: "json",
		success: function (obj) {
			tabla.clear().draw();

			$.each(obj, function (i, elemento) {
					tabla.row
						.add([
							esc(elemento.clave),
							esc(elemento.descripcion),
							esc(elemento.saldo_actual),
							esc(elemento.nombre_cat),
							esc(elemento.tipo_unidad),
							'<button class="btn btn-danger" data-toggle="modal" data-target="#activar" onclick=confirmar_activar('+
							escNum(elemento.id_prod) +
							')><i class="fa-solid fa-x"></i></button>',
							'<button class="btn btn-warning" data-toggle="modal" data-target="#editar" onclick="(datos_modal(' +
								escNum(elemento.id_prod) +
								'))"><i class="fa-solid fa-edit"></i></button>',
						]);
			});
			tabla.draw(); // una sola vez, despues de agregar todas las filas
		},
	});
}

function cargar_datos_filtro(id_cat) {
	$.ajax({
		url: base_url + "admin/inventario_inactivo/cargar_datos",
		datatype: "json",
		success: function (obj) {
			tabla.clear().draw();

			if(id_cat == "" || id_cat == null){
				cargar_datos();
			}

			$.each(obj, function (i, elemento) {
				if (elemento.activo === "no" && elemento.id_cat == id_cat) {
					tabla.row
						.add([
							esc(elemento.clave),
							esc(elemento.descripcion),
							esc(elemento.saldo_actual),
							esc(elemento.nombre_cat),
							esc(elemento.tipo_unidad),
							'<button class="btn btn-danger" data-toggle="modal" data-target="#activar" onclick=confirmar_activar('+
							escNum(elemento.id_prod) +
							')><i class="fa-solid fa-x"></i></button>',
							'<button class="btn btn-warning" data-toggle="modal" data-target="#editar" onclick="(datos_modal(' +
								escNum(elemento.id_prod) +
								'))"><i class="fa-solid fa-edit"></i></button>',
						]);
				}
			});
			tabla.draw(); // una sola vez, despues de agregar todas las filas
		},
	});
}

function datos_modal(id_producto) {
	$.ajax({
		url: base_url + "admin/inventario_inactivo/detalle_producto",
		datatype: "json",
		method: "post",
		data: { id_producto: id_producto },
		success: function (obj) {
			$("#clave_modal").val(obj.clave);
			document.getElementById("categoria_modal").value = obj.id_cat;
			$("#desc_modal").val(obj.descripcion);
			document.getElementById("unidad_modal").value = obj.tipo_unidad;
			$("#saldo_modal").val(obj.saldo_actual);
			document.form.btn.value = obj.id_prod;
		},
	});
}

function cargar_categorias() {
	$.ajax({
		url: base_url + "admin/inventario_inactivo/cargar_cat",
		datatype: "json",
		method: "get",
		success: function (obj) {
			obj.forEach(llenar_cat);
		},
	});
}

function llenar_cat(item, index) {
	$("#categoria_modal").append(
		"<option value='" + esc(item.id_cat) + "'> " + esc(item.nombre) + "</option>"
	);
}

function confirmar_activar(id_prod){
	document.form_activar.btn_activar.value = id_prod;
}

