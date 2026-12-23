var tabla;

$(document).ready(function () {
	tabla = $("#tabla").DataTable({
		language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},

		info: false,
		ordering: false,
		paging: false, // lista con desplazamiento propio (.goes-list en goes-ui.css)
	});

	cargar_datos();
});

function cargar_datos() {
	$.ajax({
		url: base_url + "admin/inventario_admin/cargar_datos",
		datatype: "json",
		success: function (obj) {
			tabla.clear().draw();

			var pocos = $.grep(obj, function (elemento) {
				return elemento.activo === "si" && elemento.saldo_actual <= 5;
			});
			// Primero lo mas urgente
			pocos.sort(function (a, b) { return a.saldo_actual - b.saldo_actual; });

			$.each(pocos, function (i, elemento) {
				var agotado = elemento.saldo_actual <= 0 ? " is-zero" : "";
				tabla.row.add([
					esc(elemento.clave),
					esc(elemento.descripcion),
					'<span class="stock-badge' + agotado + '">' + esc(elemento.saldo_actual) + "</span>"
				]);
			});
			tabla.draw(); // una sola vez, despues de agregar todas las filas
		},
	});
}

// Estilo de las graficas: static/js/app/goes-charts.js
GoesCharts.cargar("chart", base_url + "admin/consulta_externo_admin/grafica_admvos", function (obj) {
	var d = obj[0] || {};
	GoesCharts.dona("chart", "Requerimientos administrativos", [
		{ clave: "recibido", nombre: "Recibidos", valor: d.recibido },
		{ clave: "revisado", nombre: "Revisados", valor: d.revisado },
		{ clave: "aprobado", nombre: "Aprobados", valor: d.aprobado },
		{ clave: "finalizado", nombre: "Finalizados", valor: d.finalizado },
		{ clave: "rechazado", nombre: "Rechazados", valor: d.rechazado }
	]);
});

GoesCharts.cargar("chart2", base_url + "admin/consulta_externo_admin/admvos_total", function (obj) {
	GoesCharts.barras("chart2", "Requerimientos administrativos por área", [
		{ clave: "recibido", nombre: "Recibido" },
		{ clave: "revisado", nombre: "Revisado" },
		{ clave: "aprobado", nombre: "Aprobado" },
		{ clave: "finalizado", nombre: "Finalizado" },
		{ clave: "rechazado", nombre: "Rechazado" }
	], obj.map(function (v) {
		return { nombre: v.area, valores: [v.recibido, v.revisado, v.aprobado, v.finalizado, v.rechazado] };
	}));
});

// Pestana Almacen: se dibuja al abrirla (oculta no tiene ancho para medir)
$("#link-almacen").one("shown.bs.tab", function () {
	tabla.columns.adjust();
	if (tabla.responsive) tabla.responsive.recalc();

	GoesCharts.cargar("myPieChart", base_url + "admin/requerimiento/cargar_grafica", function (obj) {
		var d = obj[0] || {};
		GoesCharts.dona("myPieChart", "Requerimientos de almacén", [
			{ clave: "completo", nombre: "Completos", valor: d.completo },
			{ clave: "pendiente", nombre: "Pendientes", valor: d.proceso }
		]);
	});
});
