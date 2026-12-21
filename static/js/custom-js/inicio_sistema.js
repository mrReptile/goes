google.charts.load("current", { packages: ["corechart", "table"] });
google.charts.setOnLoadCallback(drawChart);
google.charts.setOnLoadCallback(drawChart2);

function drawChart() {

	$.ajax({
		url: base_url + "sistema/consulta_externo_sistema/grafica_admvos",
		datatype: "json",
		success: function (obj) {
			var recibido = parseFloat(obj[0].recibido);
			var revisado = parseFloat(obj[0].revisado);
			var aprobado = parseFloat(obj[0].aprobado);
			var finalizado = parseFloat(obj[0].finalizado);
			var rechazado = parseFloat(obj[0].rechazado);

			// Define the chart to be drawn.
			var data = new google.visualization.DataTable();
			data.addColumn("string", "Element");
			data.addColumn("number", "Value");
			data.addRows([
				["recibidos", recibido],
				["revisados", revisado],
				["aprobados", aprobado],
				["finalizado", finalizado],
				["rechazado", rechazado]
			]);

			var options = {
				title: "Requerimientos Administrativos",
				width: null,
				height: 600,
				is3D: true,
				colors: ["#808080", "#89CFF0", "#FFD700", "#00FF00", "#e74c3c"]
			};
			// Instantiate and draw the chart.
			var chart = new google.visualization.PieChart(
				document.getElementById("chart")
			);
			chart.draw(data, options);

		}
	});
}

function drawChart2() {
	$.ajax({
		url: base_url + "sistema/consulta_externo_sistema/admvos_total",
		dataType: "json",
		success: function (obj) {
			var row = [['Area', 'Recibido', 'Revisado', 'Aprobado', 'Rechazado', 'Finalizado']];

			var arreglo = [];

			$.each(obj, function (key, value) {
				//columns.push(value.area);
				row.push([value.area, parseInt(value.recibido), parseInt(value.revisado), parseInt(value.aprobado), parseInt(value.rechazado), parseInt(value.finalizado)]);
			});

			// Define the chart to be drawn.
			var data = google.visualization.arrayToDataTable(row);
		
			  var options = {
				width: null,
				height: 600,
				legend: { position: 'top', maxLines: 6},
				bar: { groupWidth: '75%' },
				isStacked: true,
				colors: ["#808080", "#89CFF0", "#FFD700", "#e74c3c", "#00FF00"],
			  };
			// Instantiate and draw the chart.
			var chart = new google.visualization.BarChart(
				document.getElementById("chart2")
			);
			chart.draw(data, options);
		},
	});
}