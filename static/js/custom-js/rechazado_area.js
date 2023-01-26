var tabla;
var tabla_detalle;

$(document).ready(function(){
    tabla = $("#tabla").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
        order: [[0, 'desc']]
    });

    tabla_detalle = $("#tabla_detalle").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
        paging: false,
        searching: false,
        info: false,
        order: false
    });

    cargar_datos();
});

function cargar_datos(){
    $.ajax({
        url     : base_url + 'consulta_externo/cargar_rechazado',
        method  : 'get',
        success : function(obj){
            tabla.clear().draw();
            $.each(obj, function(i, elemento){
                    tabla.row.add([
                        elemento.idExterno,
                        elemento.fecha_recibido,
                        elemento.estatus,
                        '<button class="btn btn-info" data-toggle="modal" data-target="#detalle" onclick="cargar_detalle('+ elemento.idExterno +')"><i class="fa fa-eye"></i></button>',
                        '<button class="btn btn-warning" data-toggle="modal" data-target="#editar_modal" onclick="editar_modal('+elemento.idExterno+')"><i class="fa fa-edit"></i></button>',
                    ])
                    .draw()
                    .node();
            });
        },
        error : function(){
            alertify.error("Ha ocurrido un error");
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

            //esto ayuda a redirigir a un pdf si es de geq o fiprotur
            if(obj.tipo == 'FIPROTUR')
                document.getElementById("btn-pdf").href = base_url + "consulta_externo/pdf_fiprotur/" + obj.idExterno;
            else
                document.getElementById("btn-pdf").href = base_url + "consulta_externo/pdf_geq/" + obj.idExterno;
        }
    });
}

function editar_modal(folio){
    $.ajax({
        url      : base_url + "consulta_externo/cargar_detalle",
        method   : "post",
        datatype : "json",
        data     : { folio : folio },
        success  : function(obj){
            document.getElementById("folio_editar").innerHTML = obj.idExterno;
        }
    });
}