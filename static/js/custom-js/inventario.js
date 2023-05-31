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
				$.each(obj, function (i, elemento) {
					tabla.row
						.add([
							elemento.descripcion,
							elemento.nombre_cat,
							elemento.tipo_unidad,
							'<button class="btn btn-warning" data-toggle="modal" data-target="#agregar" onclick="agregar(' +
								elemento.id_prod +
								')"><i class="fa fa-plus"></i></button>',
						])
						.draw()
						.node();
				});

				return obj;
			},
			complete: function(){
				cargar_categorias();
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
								elemento.descripcion,
								elemento.nombre_cat,
								elemento.tipo_unidad,
								'<button class="btn btn-warning" data-toggle="modal" data-target="#agregar" onclick="agregar(' +
									elemento.id_prod +
									')"><i class="fa fa-plus"></i></button>',
							])
							.draw()
							.node();
				});
			}

			$.each(obj, function (i, elemento) {
				if (elemento.activo == "si" && elemento.id_cat == id_cat) {
					tabla.row
						.add([
							elemento.descripcion,
							elemento.nombre_cat,
							elemento.tipo_unidad,
							'<button class="btn btn-warning" data-toggle="modal" data-target="#agregar" onclick="agregar(' +
								elemento.id_prod +
								')"><i class="fa fa-plus"></i></button>',
						])
						.draw()
						.node();
				}
			});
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
			document.getElementById("clave").innerHTML = obj.clave;
			document.getElementById("desc").innerHTML = obj.descripcion;
			document.getElementById("tipo_unidad").innerHTML = obj.tipo_unidad;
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
			clave: document.getElementById("clave").innerHTML,
			desc: document.getElementById("desc").innerHTML,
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
		"<option value='" + item.id_cat + "'> " + item.nombre + "</option>"
	);
}
