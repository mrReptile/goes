/* ==========================================================================
   GOES Charts: gráficas de inicio del administrador con el estilo del rediseño.
   Usa Google Charts (loader.js en la vista). Colores, leyenda y tamaños aquí;
   los datos los pide cada página (inicio_admin.js).
   ========================================================================== */
window.GoesCharts = (function () {
	"use strict";

	// Un color fijo por estatus: el mismo en la dona y en las barras.
	var COLORES = {
		completo: "#0B6E69",
		pendiente: "#22A99E",
		recibido: "#0B6E69",
		revisado: "#22A99E",
		aprobado: "#F08A24",
		finalizado: "#E5197F",
		rechazado: "#1D5AA6"
	};
	var FUENTE = "Source Sans 3";
	var TINTA = "#364152";

	// SUM() regresa null cuando no hay registros
	function num(v) {
		var n = parseFloat(v);
		return isFinite(n) ? n : 0;
	}

	// Siempre con textContent: los nombres vienen de la base de datos
	function crear(tag, clase, texto) {
		var el = document.createElement(tag);
		if (clase) el.className = clase;
		if (texto !== undefined) el.textContent = texto;
		return el;
	}

	function mensaje(id, texto) {
		var el = document.getElementById(id);
		if (!el) return;
		el.innerHTML = "";
		el.appendChild(crear("p", "goes-chart__empty", texto));
	}

	function leyenda(series, clase) {
		var ul = crear("ul", "goes-chart__legend " + clase);
		series.forEach(function (s) {
			var li = crear("li");
			var color = crear("span", "goes-chart__key");
			color.style.background = COLORES[s.clave];
			li.appendChild(color);
			li.appendChild(crear("span", "", s.nombre));
			if (s.valor !== undefined) li.appendChild(crear("b", "", s.valor));
			ul.appendChild(li);
		});
		return ul;
	}

	// Vuelve a dibujar cuando cambia el ancho (ventana o menú colapsado)
	function alCambiarAncho(el, dibujar) {
		var ancho = el.clientWidth, espera;
		function revisar() {
			clearTimeout(espera);
			espera = setTimeout(function () {
				if (!el.clientWidth || el.clientWidth === ancho) return;
				ancho = el.clientWidth;
				dibujar();
			}, 150);
		}
		if (window.ResizeObserver) new ResizeObserver(revisar).observe(el);
		else window.addEventListener("resize", revisar);
	}

	// HTML para que el CSS le quite el ratón (pointer-events): si lo captura, parpadea
	function tooltip() {
		return { isHtml: true, textStyle: { fontName: FUENTE, fontSize: 14, color: TINTA } };
	}

	/* series: [{ clave, nombre, valor }] */
	function dona(id, titulo, series) {
		var el = document.getElementById(id);
		if (!el) return;
		series.forEach(function (s) { s.valor = num(s.valor); });
		var total = series.reduce(function (t, s) { return t + s.valor; }, 0);
		if (!total) return mensaje(id, "Sin datos: todavía no hay requerimientos.");

		el.innerHTML = "";
		el.appendChild(crear("div", "goes-chart__title", titulo));
		var cuerpo = crear("div", "goes-donut");
		var marco = crear("div", "goes-donut__plot");
		var lienzo = crear("div");
		var centro = crear("div", "goes-donut__center");
		centro.appendChild(crear("strong", "", total));
		centro.appendChild(crear("span", "", "total"));
		marco.appendChild(lienzo);
		marco.appendChild(centro);
		cuerpo.appendChild(marco);
		cuerpo.appendChild(leyenda(series, "goes-chart__legend--list"));
		el.appendChild(cuerpo);

		var datos = new google.visualization.DataTable();
		datos.addColumn("string", "Estatus");
		datos.addColumn("number", "Requerimientos");
		datos.addRows(series.map(function (s) { return [s.nombre, s.valor]; }));

		// Tamaño fijo (cabe en móvil): no hace falta redibujar
		new google.visualization.PieChart(lienzo).draw(datos, {
			width: 240,
			height: 240,
			pieHole: 0.58,
			chartArea: { left: 10, top: 10, width: 220, height: 220 },
			legend: "none",
			pieSliceText: "none",
			pieSliceBorderColor: "#FFFFFF",
			sliceVisibilityThreshold: 0,
			backgroundColor: "transparent",
			fontName: FUENTE,
			tooltip: tooltip(),
			colors: series.map(function (s) { return COLORES[s.clave]; })
		});
	}

	function tablaAccesible(titulo, series, filas) {
		var caja = crear("div", "sr-only");
		var tabla = crear("table");
		tabla.appendChild(crear("caption", "", titulo));
		var tr = crear("tr");
		["Área"].concat(series.map(function (s) { return s.nombre; })).forEach(function (t) {
			tr.appendChild(crear("th", "", t));
		});
		tabla.appendChild(tr);
		filas.forEach(function (f) {
			var fila = crear("tr");
			fila.appendChild(crear("th", "", f.nombre));
			f.valores.forEach(function (v) { fila.appendChild(crear("td", "", v)); });
			tabla.appendChild(fila);
		});
		caja.appendChild(tabla);
		return caja;
	}

	/* series: [{ clave, nombre }]   filas: [{ nombre, valores: [..mismo orden..] }] */
	function barras(id, titulo, series, filas) {
		var el = document.getElementById(id);
		if (!el) return;
		var mayor = 0;
		filas.forEach(function (f) {
			f.valores = f.valores.map(num);
			f.total = f.valores.reduce(function (a, b) { return a + b; }, 0);
			mayor = Math.max(mayor, f.total);
		});
		if (!mayor) return mensaje(id, "Sin datos: todavía no hay requerimientos.");

		el.innerHTML = "";
		el.appendChild(leyenda(series, "goes-chart__legend--row"));
		var lienzo = crear("div");
		lienzo.setAttribute("aria-hidden", "true");
		el.appendChild(lienzo);
		el.appendChild(tablaAccesible(titulo, series, filas));

		var datos = new google.visualization.DataTable();
		datos.addColumn("string", "Área");
		series.forEach(function (s) {
			datos.addColumn("number", s.nombre);
			datos.addColumn({ type: "string", role: "style" });
		});
		// Serie invisible: solo escribe el total al final de cada barra
		datos.addColumn("number", "Total");
		datos.addColumn({ type: "string", role: "annotation" });
		datos.addRows(filas.map(function (f) {
			var r = [f.nombre];
			f.valores.forEach(function (v) {
				r.push(v, v ? "stroke-color: #FFFFFF; stroke-width: 2" : null);
			});
			return r.concat([0, String(f.total)]);
		}));

		var opcionesSeries = {};
		opcionesSeries[series.length] = {
			color: "transparent",
			enableInteractivity: false,
			annotations: { textStyle: { color: TINTA, fontSize: 13, bold: true, auraColor: "none" }, stem: { color: "transparent", length: 4 } }
		};

		var grafica = new google.visualization.BarChart(lienzo);
		function dibujar() {
			var ancho = el.clientWidth;
			var izquierda = Math.min(180, Math.round(ancho * 0.34));
			var alto = filas.length * 36;
			grafica.draw(datos, {
				width: ancho,
				height: alto + 40,
				chartArea: { left: izquierda, top: 6, width: ancho - izquierda - 36, height: alto },
				legend: "none",
				isStacked: true,
				bar: { groupWidth: 24 },
				backgroundColor: "transparent",
				fontName: FUENTE,
				colors: series.map(function (s) { return COLORES[s.clave]; }),
				series: opcionesSeries,
				tooltip: tooltip(),
				hAxis: {
					minValue: 0,
					format: "0",
					viewWindow: { min: 0, max: Math.max(mayor, 4) },
					gridlines: { color: "#EEF1F4", count: 5 },
					minorGridlines: { count: 0 },
					baselineColor: "#C8CFD8",
					textStyle: { color: "#5D6878", fontSize: 12 }
				},
				vAxis: { textStyle: { color: TINTA, fontSize: 13 } }
			});
		}
		dibujar();
		alCambiarAncho(el, dibujar);
	}

	/* Espera a Google Charts y a los datos; si algo falla lo dice en la tarjeta */
	function cargar(id, url, listo) {
		if (!window.google || !google.charts) {
			return mensaje(id, "No se pudo cargar la gráfica. Revise la conexión a internet.");
		}
		google.charts.load("current", { packages: ["corechart"] });
		google.charts.setOnLoadCallback(function () {
			$.ajax({
				url: url,
				dataType: "json",
				success: listo,
				error: function () { mensaje(id, "No se pudieron cargar los datos de la gráfica."); }
			});
		});
	}

	return { cargar: cargar, dona: dona, barras: barras };
})();
