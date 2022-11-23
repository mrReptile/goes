var tabla;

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
	cargar_grafica();
	//setInterval(cargar_grafica, 60000);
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
						.add([elemento.clave, elemento.descripcion, elemento.saldo_actual])
						.draw()
						.node();
				}
			});
		},
	});
}

function cargar_grafica() {

    $.ajax({
        "url"      : base_url + "admin/requerimiento/cargar_grafica",
        "datatype" : "json",
        "success"  : function(obj){

            mostrar(obj[0].completo, obj[0].proceso);

        }
    });

}

function mostrar(completo, proceso){
    	// Create the chart
	Highcharts.chart("container", {
		chart: {
			type: "pie",
		},
		title: {
			text: "Requerimientos",
		},
		subtitle: {
			text: "Visualiza los que se han autorizado y los que estan pendientes",
		},

		accessibility: {
			announceNewData: {
				enabled: true,
			},
		},

		plotOptions: {
			series: {
				dataLabels: {
					enabled: true,
					format: "{point.name}: {point.y}",
				},
			},
		},

		tooltip: {
			headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
			pointFormat:
				'<span style="color:{point.color}">{point.name}</span>: <b>{point.y}</b> en total <br/>',
		},

		series: [
			{
				name: "Requerimientos",
				colorByPoint: true,
				data: [
					{
						name: "Completos",
						y: parseInt(completo),
						drilldown: "Chrome",
					},
                    {
						name: "Pendientes",
						y: parseInt(proceso),
						drilldown: "Chrome",
					},
				],
			},
		],
	});
}
