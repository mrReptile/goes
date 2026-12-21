var tabla;

$(document).ready(function (){
    tabla = $("#tabla").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
		order: [[0, "desc"]],  
    });
    
    cargar_datos();
});

function cargar_datos(){
    $.ajax({
        url      : base_url + 'sistema/consulta_externo_sistema/cargar_historial_area',
        type     : 'get',
        datatype : 'json',
        success  : function(obj){
            tabla.clear().draw();

            $.each(obj, function(i, elemento){
                tabla.row
                .add([
                    esc(elemento.folio),
                    esc(elemento.solicitante),
                    esc(elemento.fecha_formato),
                    esc(elemento.estatus),
                    esc(elemento.tipo),
                    '<button class="btn btn-info" data-toggle="modal" data-target="#detalle" onclick="cargar_detalle('+ 
                        escNum(elemento.folio) 
                    +')"><i class="fa fa-eye"></i></button>'
                ]);
            });
            tabla.draw(); // una sola vez, despues de agregar todas las filas
        }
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