var tabla;

$(document).ready(function () {
	tabla = $("#tabla").DataTable({
		language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
		order: [[0, "desc"]],
	});

	cargar_datos();
});

function cargar_datos() {
	$.ajax({
		url: base_url + "sistema/consulta_externo_sistema/consulta_area",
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
							'<button class="btn btn-danger"><i class="fa fa-x"></i></button>',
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
		url: base_url + "sistema/consulta_externo_sistema/cargar_detalle",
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
					base_url +
					"sistema/consulta_externo_sistema/pdf_fiprotur/" +
					obj.idExterno;
			else
				document.getElementById("btn-pdf").href =
					base_url + "sistema/consulta_externo_sistema/pdf_geq/" + obj.idExterno;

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
		url: base_url + "sistema/consulta_externo_sistema/cargar_detalle",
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
		url: base_url + "sistema/consulta_externo_sistema/revisar",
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
	$.ajax({
		url: base_url + "sistema/consulta_externo_sistema/cargar_detalle",
		method: "post",
		datatype: "json",
		data: { folio: folio },
		success: function (obj) {
			document.getElementById("folio_aprobar").textContent = obj.idExterno;
			document.getElementById("solicitante").textContent = obj.nombre_empleado;
			document.form_aprobar.folio.value = folio;
		},
		error: function (obj) {
			alertify.error("Error en la conexión");
		},
	});
}
