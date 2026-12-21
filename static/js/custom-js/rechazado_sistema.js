var tabla;
var tabla_editar;
var tabla_editar_fiprotur;

$(document).ready(function () {
	tabla = $("#tabla").DataTable({
		language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
		order: [[0, "desc"]],
	});

	tabla_editar = $("#tabla_editar").DataTable({
		language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
		paging: false,
		searching: false,
		info: false,
		order: false,
	});

	tabla_editar_fiprotur = $("#tabla_editar_fiprotur").DataTable({
		language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
		paging: false,
		searching: false,
		info: false,
		order: false,
	});

	cargar_datos();
	cargar_areas();
	cargar_proyectos();
});

function cargar_datos() {
	$.ajax({
		url: base_url + "sistema/consulta_externo_sistema/cargar_rechazado",
		method: "get",
		success: function (obj) {
			tabla.clear().draw();
			$.each(obj, function (i, elemento) {
				if (elemento.tipo == "FIPROTUR") {
					tabla.row
						.add([
							esc(elemento.idExterno),
							esc(elemento.fecha_formato),
							esc(elemento.estatus),
							'<button class="btn btn-info" data-toggle="modal" data-target="#detalle" onclick="cargar_detalle(' +
								escNum(elemento.idExterno) +
								')"><i class="fa fa-eye"></i></button>',
							'<button class="btn btn-warning" data-toggle="modal" data-target="#editar_modal_fiprotur" onclick="editar_modal_fiprotur(' +
								escNum(elemento.idExterno) +
								')"><i class="fa fa-edit"></i></button>',
						]);
				}
				if (elemento.tipo == "GEQ") {
					tabla.row
						.add([
							esc(elemento.idExterno),
							esc(elemento.fecha_formato),
							esc(elemento.estatus),
							'<button class="btn btn-info" data-toggle="modal" data-target="#detalle" onclick="cargar_detalle(' +
								escNum(elemento.idExterno) +
								')"><i class="fa fa-eye"></i></button>',
							'<button class="btn btn-warning" data-toggle="modal" data-target="#editar_modal_geq" onclick="editar_modal(' +
								escNum(elemento.idExterno) +
								')"><i class="fa fa-edit"></i></button>',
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

			if (obj.archivo !== "NA") {
				document.getElementById("btn_archivo").style.display = "";
				document.getElementById("btn_archivo").href =
					base_url + "static/documentos/" + obj.archivo;
			} else {
				document.getElementById("btn_archivo").style.display = "none";
				document.getElementById("btn_archivo").href = "";
			}
		},
	});
}

function cargar_areas() {
	$.ajax({
		url: base_url + "sistema/externo_sistema/cargar_areas",
		method: "get",
		success: function (result) {
			result.forEach(llenar_areas);
		},
	});
}

function llenar_areas(item, index) {
	$("#area").append(
		"<option value='" + esc(item.idArea) + "'>" + esc(item.area) + ' (' + esc(item.responsable) + ') ' + "</option>"
	);
	$("#area_fiprotur").append(
		"<option value='" + esc(item.idArea) + "'>" + esc(item.area) + ' (' + esc(item.responsable) + ') ' + "</option>"
	);
}

function cargar_proyectos() {
	$.ajax({
		url: base_url + "sistema/externo_sistema/cargar_proyectos",
		method: "get",
		success: function (result) {
			result.forEach(llenar_proyectos);
		},
	});
}

function llenar_proyectos(item, index) {
	$("#proyectos").append(
		"<option value='" + esc(item.idServicio) + "'>" + esc(item.proyecto) + "</option>"
	);
}

function editar_modal(folio) {
	$.ajax({
		url: base_url + "sistema/consulta_externo_sistema/cargar_detalle",
		method: "post",
		datatype: "json",
		data: { folio: folio },
		success: function (obj) {
			tabla_editar.clear().draw();
			document.getElementById("folio_editar").textContent = obj.idExterno;
			document.form_editar_geq.folio.value = obj.idExterno;
			document.getElementById("area").value = obj.idArea;
			$("#pres_editar").val(obj.presupuesto);
			$("#jus_editar").val(obj.justificacion);
			$("#nombreC_editar").val(obj.nombre_contacto);
			$("#numeroC_editar").val(obj.numero_contacto);

			$.each(obj.descripcion, function (i, elemento) {
				tabla_editar.row
					.add([
						'<textarea id="' +
							esc(elemento.idDescripcion) +
							'" name="' +
							esc(elemento.idDescripcion) +
							'" class="form-control modal-text" required>' +
							esc(elemento.descripcion) +
							"</textarea>",
					]);
			});
			tabla_editar.draw(); // una sola vez, despues de agregar todas las filas
		},
	});
}

function editar_modal_fiprotur(folio) {
	$.ajax({
		url: base_url + "sistema/consulta_externo_sistema/cargar_detalle",
		method: "post",
		datatype: "json",
		data: { folio: folio },
		success: function (obj) {
			tabla_editar_fiprotur.clear().draw();

			document.getElementById("folio_editar_fiprotur").textContent =
				obj.idExterno;
			document.form_editar_fiprotur.folio_fiprotur.value = obj.idExterno;
			document.getElementById("area_fiprotur").value = obj.idArea;
			document.getElementById("proyectos").value = obj.idServicio;
			$("#pres_editar_fiprotur").val(obj.presupuesto);
			$("#jus_editar_fiprotur").val(obj.justificacion);
			$("#nombreC_editar_fiprotur").val(obj.nombre_contacto);
			$("#numeroC_editar_fiprotur").val(obj.numero_contacto);

			$.each(obj.descripcion, function (i, elemento) {
				tabla_editar_fiprotur.row
					.add([
						'<textarea id="' +
							esc(elemento.idDescripcion) +
							'" name="' +
							esc(elemento.idDescripcion) +
							'" class="form-control modal-text" required>' +
							esc(elemento.descripcion) +
							"</textarea>",
					]);
			});
			tabla_editar_fiprotur.draw(); // una sola vez, despues de agregar todas las filas
		},
	});
}

function borrar_archivo() {
	if (document.getElementById("archivo").value != "") {
		document.getElementById("archivo").value = "";
		alertify.success("Se ha eliminado el archivo");
	} 
	else 
		alertify.error("No hay archivo para borrar");
}

function borrar_archivo_fiprotur() {
	if (document.getElementById("archivo_fiprotur").value != "") {
		document.getElementById("archivo_fiprotur").value = "";
		alertify.success("Se ha eliminado el archivo");
	} 
	else 
		alertify.error("No hay archivo para borrar");
}
