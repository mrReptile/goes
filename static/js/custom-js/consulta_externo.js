var tabla;
var tabla_detalle;

$(document).ready(function(){
    tabla = $("#tabla").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
        order: [[0, 'desc']]
    });

    cargar_datos();
});

function cargar_datos(){
    $.ajax({
        url      : base_url + "consulta_externo/cargar_datos",
        type     : "get",
        datatype : "json",
        success  : function(obj){

            tabla.clear().draw();
            $.each(obj, function(i, elemento){
                
                tabla.row.add([
                    elemento.idExterno,
                    elemento.fecha_formato,
                    elemento.justificacion,
                    elemento.estatus,
                    elemento.tipo,
                    '<button class="btn btn-info" data-toggle="modal" data-target="#detalle" onclick="cargar_detalle('+ elemento.idExterno +')"><i class="fa fa-eye"></i></button>'
                ])
                .draw()
                .node();
            });
        } 
    });
}

function cargar_detalle(folio){
    $.ajax({
        url      : base_url + "consulta_externo/cargar_detalle",
        method   : "post",
        datatype : "json",
        data     : { folio : folio },
        success  : function(obj){
            document.getElementById("folio").innerHTML = obj.idExterno;
            document.getElementById("pres").innerHTML = obj.presupuesto;
            document.getElementById("jus").innerHTML = obj.justificacion;
			document.getElementById("fecha_enviado").innerHTML = obj.fecha_recibido;
			document.getElementById("obs").innerHTML = obj.obs;

            //esto ayuda a redirigir a un pdf si es de geq o fiprotur
            if(obj.tipo == 'FIPROTUR')
                document.getElementById("btn-pdf").href = base_url + "consulta_externo/pdf_fiprotur/" + obj.idExterno;
            else
                document.getElementById("btn-pdf").href = base_url + "consulta_externo/pdf_geq/" + obj.idExterno;

            if(obj.archivo !== 'NA'){
                document.getElementById('btn_archivo').style.display = '';
                document.getElementById("btn_archivo").href = base_url + "static/documentos/" + obj.archivo;
            }
            else{
                document.getElementById('btn_archivo').style.display = 'none';
                document.getElementById("btn_archivo").href = '';
            }
            
        }
    });
}