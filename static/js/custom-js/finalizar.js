var tabla;
var tabla_detalle;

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
		url: base_url + "consulta_externo/cargar_todos",
		type: "get",
		datatype: "json",
		success: function (obj) {
			tabla.clear().draw();

			$.each(obj, function (i, elemento) {
                if(elemento.estatus === 'APROBADO'){
                    tabla.row
					.add([
						esc(elemento.idExterno),
						esc(elemento.nombre_completo),
						esc(elemento.fecha_recibido),
						esc(elemento.estatus),
						esc(elemento.tipo),
						'<button class="btn btn-info" data-toggle="modal" data-target="#detalle" onclick="cargar_detalle(' +
							escNum(elemento.idExterno) +
							')"><i class="fa fa-eye"></i></button>',
                        '<button class="btn btn-success" onclick="aprobacion_final('+ 
                            escNum(elemento.idExterno) +
                            ')"><i class="fa fa-check"></i></button>'
					]);
                }
				
			});
			tabla.draw(); // una sola vez, despues de agregar todas las filas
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
					base_url +
					"consulta_externo/pdf_fiprotur/" +
					obj.idExterno;
			else
				document.getElementById("btn-pdf").href =
					base_url + "consulta_externo/pdf_geq/" + obj.idExterno;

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

function aprobacion_final(folio){
    $.ajax({
        url      : base_url + 'consulta_externo/aprobacion_final',
        method   : 'post',
        datatype : 'json',
        data     : { folio : folio },
        success  : function(obj){
            if(obj.resultado)
                alertify.success(obj.mensaje);
            else
                alertify.error(obj.mensaje)
        cargar_datos();
        },
        error    : function(){
            alertify.error('Ha ocurrido un error');
        }
    });
}
