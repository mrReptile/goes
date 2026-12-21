var tabla;
google.charts.load("current", { packages: ["corechart", "table"] });
google.charts.setOnLoadCallback(drawChart);

$(document).ready(function () {
	tabla = $("#tabla").DataTable({
		language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},

		info: false,
		ordering: false,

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
				if (elemento.activo === "si" && elemento.saldo_actual <= 5) {
					tabla.row
						.add([esc(elemento.clave), esc(elemento.descripcion), esc(elemento.saldo_actual)]);
				}
			});
			tabla.draw(); // una sola vez, despues de agregar todas las filas
		},
	});
}

function drawChart() {

	$.ajax({
		url: base_url + "admin/requerimiento/cargar_grafica",
		datatype: "json",
		success: function (obj) {
			var completo = parseFloat(obj[0].completo);
			var proceso = parseFloat(obj[0].proceso);

			// Define the chart to be drawn.
			var data = new google.visualization.DataTable();
			data.addColumn("string", "Element");
			data.addColumn("number", "Value");
			data.addRows([
				["Completos", completo],
				["Pendientes", proceso]
			]);

			var options = {
				title: "Requerimientos de Almacen",
				width: null,
				chartArea: { width: "90%", height: "80%" },
				height: 500,
				is3D: true,
				colors: ["#00FF00", "#e74c3c"]
			};
			// Instantiate and draw the chart.
			var chart = new google.visualization.PieChart(
				document.getElementById("myPieChart")
			);
			chart.draw(data, options);
		}
	});

}