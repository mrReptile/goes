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
		searching : false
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
	cargar_orden();
});

function cargar_datos() {
	$.ajax({
		url: base_url + "admin/inventario_admin/cargar_datos",
		datatype: "json",
		success: function (obj) {
			tabla.clear().draw();

			$.each(obj, function (i, elemento) {
				tabla.row
					.add([
						esc(elemento.clave),
						esc(elemento.descripcion),
						esc(elemento.saldo_actual),
						esc(elemento.tipo_unidad),
						'<button class="btn btn-success" data-toggle="modal" data-target="#agregar" onclick="agregar(' +
							escNum(elemento.id_prod) +
							')"><i class="fa-solid fa-plus"></i></button>',
					]);
			});
			tabla.draw(); // una sola vez, despues de agregar todas las filas
		}
	});
}

function cargar_orden(){
	
	$.ajax({
		url: base_url + "admin/orden_compra/cargar_orden_actual",
		datatype: "json",
		method: "post",
		data: { 
				id_producto: $("#btn_agregar").val(),
				cantidad: $("#cantidad").val()
			  },
		success: function (obj) {

			tabla2.clear().draw();

			$.each(obj, function (i, elemento) {
				tabla2.row
					.add([
						esc(elemento.clave),
						esc(elemento.desc),
						esc(elemento.cantidad),
						'<button class="btn btn-danger" onclick="eliminar('+
						escNum(elemento.id_producto) +
						')"><i class="fa fa-trash"></i></button>'
					]);
			});
			tabla2.draw(); // una sola vez, despues de agregar todas las filas

		}
	});

}

function agregar(id_producto) {

	$.ajax({
		url: base_url + "admin/inventario_admin/detalle_producto",
		datatype: "json",
		method: "post",
		data: { id_producto: id_producto },
		success: function (obj) {
			document.getElementById("clave").textContent = obj.clave;
			document.getElementById("desc").textContent = obj.descripcion;
			document.getElementById("btn_agregar").value = obj.id_prod;
			//para limpiar el input cada vez que se ingresa
			$("#cantidad").val("");
		},
	});
	
}

function agregar_producto() {

	$.ajax({
		url: base_url + "admin/orden_compra/agregar_producto",
		datatype: "json",
		method: "post",
		data: { 
				id_producto: $("#btn_agregar").val(),
				cantidad: $("#cantidad").val(),
				//los valores de la clave y descripcion se envian unicamente por valor visual
				clave: document.getElementById("clave").textContent,
				desc: document.getElementById("desc").textContent
			  },
		success: function (obj) {
			//ua vez que se haya guardado un producto se carga la tabla
			cargar_orden();
			$("#agregar").modal("hide");
		},
		error: function(obj){
			$("alert_error").show();
		}
	});

}

function eliminar(id_producto){

	$.ajax({
		url: base_url + "admin/orden_compra/eliminar_producto",
		datatype: "json",
		method: "post",
		data: { id_producto: id_producto },
		success: function () {
			cargar_orden();
		},
	});
	
}
