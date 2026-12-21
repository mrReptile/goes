var tabla;
var tabla_detalle;
var tabla_desc;

$(document).ready(function () {
	tabla = $("#tabla").DataTable({
		language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
		order: [[0, "asc"]],
	});

	tabla_detalle = $("#tabla_detalle").DataTable({
		language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
		paging: false,
		searching: false,
		info: false,
		order: false,
	});

	tabla_desc = $("#tabla_desc").DataTable({
		language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
		paging: false,
		searching: false,
		info: false,
		order: false,
	});

	cargar_datos();
});

function cargar_datos() {
	$.ajax({
		url: base_url + "consulta_externo/consulta_area",
		method: "get",
		success: function (obj) {
			tabla.clear().draw();
			$.each(obj, function (i, elemento) {
				if (elemento.estatus == "RECIBIDO") {
					tabla.row
						.add([
							esc(elemento.idExterno),
							esc(elemento.solicitante),
							esc(elemento.fecha_formato),
							'<button class="btn btn-info" data-toggle="modal" data-target="#detalle" onclick="cargar_detalle(' +
								escNum(elemento.idExterno) +
								')"><i class="fa fa-eye"></i></button>',
							'<button class="btn btn-success" onclick="revisar(' +
								escNum(elemento.idExterno) +
								')"><i class="fa fa-check"></i></button>',
							'<button class="btn btn-danger" data-toggle="modal" data-target="#rechazar_modal" onclick="detalle_rechazar(' +
								escNum(elemento.idExterno) +
								')"><i class="fa fa-x"></i></button>'
						]);
				} else if (elemento.estatus == "REVISADO") {
					tabla.row
						.add([
							esc(elemento.idExterno),
							esc(elemento.solicitante),
							esc(elemento.fecha_formato),
							'<button class="btn btn-info" data-toggle="modal" data-target="#detalle" onclick="cargar_detalle(' +
								escNum(elemento.idExterno) +
								')"><i class="fa fa-eye"></i></button>',
							'<button class="btn btn-success" data-toggle="modal" data-target="#aprobar-modal" onclick="agregar_cuenta(' +
								escNum(elemento.idExterno) +
								')"><i class="fa fa-check"></i></button>',
							'<button class="btn btn-danger" data-toggle="modal" data-target="#rechazar_modal" onclick="detalle_rechazar(' +
								escNum(elemento.idExterno) +
								')"><i class="fa fa-x"></i></button>',
						]);
				}
			});
			tabla.draw(); // una sola vez, despues de agregar todas las filas
		},
		error: function () {
			alertify.error("Ha ocurrido un error");
		},
	});
}

function cargar_detalle(folio) {
	$.ajax({
		url: base_url + "consulta_externo/cargar_detalle",
		method: "post",
		datatype: "json",
		data: { folio: folio },
		success: function (obj) {
			document.getElementById("folio").textContent = obj.idExterno;
			document.getElementById("pres").textContent = obj.presupuesto;
			document.getElementById("jus").textContent = obj.justificacion;
			document.getElementById("fecha_enviado").textContent = obj.fecha_recibido;
			document.getElementById("obs").textContent = obj.obs;

			//esto ayuda a redirigir a un pdf si es de geq o fiprotur
			if (obj.tipo == "FIPROTUR")
				document.getElementById("btn-pdf").href =
					base_url + "consulta_externo/pdf_fiprotur/" + obj.idExterno;
			else
				document.getElementById("btn-pdf").href =
					base_url + "consulta_externo/pdf_geq/" + obj.idExterno;

            //validacion de si hay archivo
			if (obj.archivo !== "NA") {
				document.getElementById( 'btn_archivo' ).style.display = '';
				document.getElementById("btn_archivo").href =
					base_url + "static/documentos/" + obj.archivo;
			} else {
				document.getElementById( 'btn_archivo' ).style.display = 'none';
				document.getElementById("btn_archivo").href = "";
			}
		},
	});
}

function detalle_rechazar(folio) {
	$.ajax({
		url: base_url + "consulta_externo/cargar_detalle",
		method: "post",
		datatype: "json",
		data: { folio: folio },
		success: function (obj) {
			document.getElementById("folio_rechazar").textContent = obj.idExterno;
			document.getElementById("solicita_rechazo").textContent =
				obj.nombre_empleado;
			document.form_rechazar.folio.value = obj.idExterno;
		},
	});
}

function revisar(folio) {
	$.ajax({
		url: base_url + "consulta_externo/revisar",
		method: "post",
		datatype: "json",
		data: { folio: folio },
		success: function (obj) {
			if (obj.resultado) alertify.success(obj.mensaje);
			else alertify.error(obj.mensaje);

			cargar_datos();
		},
		error: function (obj) {
			alertify.error("Error en la conexión");
		},
	});
}

function agregar_cuenta(folio) {
	// Cada aprobación empieza sin cuentas (no arrastrar las de otro folio)
	$.get(base_url + "consulta_externo/eliminar_monto").always(cargar_cuentas);
	$.ajax({
		url: base_url + "consulta_externo/cargar_detalle",
		method: "post",
		datatype: "json",
		data: { folio: folio },
		success: function (obj) {
			document.getElementById("folio_aprobar").textContent = obj.idExterno;
			document.getElementById("solicitante").textContent = obj.nombre_empleado;
			document.form_aprobar.folio.value = folio;

			tabla_desc.clear().draw();

			$.each(obj.descripcion, function(i ,elemento){
				tabla_desc.row.add([
					esc(elemento.descripcion)
				]);
			});
			tabla_desc.draw(); // una sola vez, despues de agregar todas las filas
		},
		error: function (obj) {
			alertify.error("Error en la conexión");
		},
	});
}

function agregar_monto() {
	$.ajax({
		url: base_url + "consulta_externo/agregar_monto",
		method: "post",
		datatype: "json",
		data: {
			cuenta: $("#cuenta").val(),
			monto: $("#monto").val(),
		},
		success: function () {
			$("#cuenta").val("");
			$("#monto").val("");
			cargar_cuentas();
		},
	});
}

function cargar_cuentas() {
	$.ajax({
		url: base_url + "consulta_externo/cargar_monto",
		method: "get",
		success: function (obj) {
			tabla_detalle.clear().draw();

			$.each(obj, function (i, elemento) {
				tabla_detalle.row.add([esc(elemento.cuenta), esc(elemento.monto)]);
			});
			tabla_detalle.draw(); // una sola vez, despues de agregar todas las filas
		},
		error: function () {
			alertify.error("Error en la conexión");
		},
	});
}

function eliminar_monto() {
	$.ajax({
		url: base_url + "consulta_externo/eliminar_monto",
		method: "get",
		success: function () {
			alertify.success("Se han eliminado las cuentas");
			cargar_cuentas();
		},
		error: function () {
			alertify.error("Error en la conexión");
		},
	});
}
