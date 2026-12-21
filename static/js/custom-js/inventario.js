var tabla;

$(document).ready(function () {
	
	tabla = $("#tabla").DataTable({
		language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
		ajax: {
			type: "GET",
			url: base_url + "inventario/cargar_datos",
			success: function (obj) {
				tabla.clear(); // al recargar no se duplican las filas
				$.each(obj, function (i, elemento) {
					tabla.row
						.add([
							esc(elemento.descripcion),
							esc(elemento.nombre_cat),
							esc(elemento.tipo_unidad),
							'<button class="btn btn-warning" data-toggle="modal" data-target="#agregar" onclick="agregar(' +
								escNum(elemento.id_prod) +
								')"><i class="fa fa-plus"></i></button>',
						]);
				});
				tabla.draw(); // una sola vez, despues de agregar todas las filas

				return obj;
			},
			complete: function(){
				// solo la primera vez: al recargar la tabla no se repiten las categorias del filtro
				if ($("#filtro option").length <= 1) cargar_categorias();
			}
		},
		ordering : false
	});

});

function cargar_datos_filtro(id_cat) {
	$.ajax({
		url: base_url + "inventario/cargar_datos",
		datatype: "json",
		success: function (obj) {
			tabla.clear().draw();

			if (id_cat == "" || id_cat == null) {
				$.each(obj, function (i, elemento) {
						tabla.row
							.add([
								esc(elemento.descripcion),
								esc(elemento.nombre_cat),
								esc(elemento.tipo_unidad),
								'<button class="btn btn-warning" data-toggle="modal" data-target="#agregar" onclick="agregar(' +
									escNum(elemento.id_prod) +
									')"><i class="fa fa-plus"></i></button>',
							]);
				});
				tabla.draw(); // una sola vez, despues de agregar todas las filas
			}

			$.each(obj, function (i, elemento) {
				if (elemento.activo == "si" && elemento.id_cat == id_cat) {
					tabla.row
						.add([
							esc(elemento.descripcion),
							esc(elemento.nombre_cat),
							esc(elemento.tipo_unidad),
							'<button class="btn btn-warning" data-toggle="modal" data-target="#agregar" onclick="agregar(' +
								escNum(elemento.id_prod) +
								')"><i class="fa fa-plus"></i></button>',
						]);
				}
			});
			tabla.draw(); // una sola vez, despues de agregar todas las filas
		},
	});
}

function agregar(id_producto) {
	$.ajax({
		url: base_url + "inventario/detalle_producto",
		datatype: "json",
		method: "post",
		data: { id_producto: id_producto },
		success: function (obj) {
			document.getElementById("clave").textContent = obj.clave;
			document.getElementById("desc").textContent = obj.descripcion;
			document.getElementById("tipo_unidad").textContent = obj.tipo_unidad;
			document.getElementById("btn_agregar").value = obj.id_prod;
			//para limpiar el input cada vez que se ingresa
			$("#cantidad").val("");
		},
	});
}

function agregar_producto() {
	let cantidad;

	if ($("#cantidad").val() < 1) {
		cantidad = 1;
	} else {
		cantidad = $("#cantidad").val();
	}

	$.ajax({
		url: base_url + "requerimiento/agregar_producto",
		datatype: "json",
		method: "post",
		data: {
			id_producto: $("#btn_agregar").val(),
			cantidad: cantidad,
			//los valores de la clave y descripcion se envian unicamente por valor visual
			clave: document.getElementById("clave").textContent,
			desc: document.getElementById("desc").textContent,
		},
		success: function (obj) {
			//alert(obj.mensaje);
			
				$("#agregar").modal("hide");
				alertify.success("Se ha agregado el producto");
		},
		error: function (obj) {
			alertify.error("Ha ocurrido un error");
		},
	});
}

function cargar_categorias() {
	$.ajax({
		url: base_url + "inventario/cargar_cat",
		datatype: "json",
		method: "get",
		success: function (obj) {
			obj.forEach(llenar_cat);
		},
	});
}

function llenar_cat(item, index) {
	$("#filtro").append(
		"<option value='" + esc(item.id_cat) + "'> " + esc(item.nombre) + "</option>"
	);
}
