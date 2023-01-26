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
        url     : base_url + 'consulta_externo/consulta_area',
        method  : 'get',
        success : function(obj){
            tabla.clear().draw();
            $.each(obj, function(i, elemento){
                if(elemento.estatus == 'RECIBIDO' && elemento.idArea != 4){
                    tabla.row.add([
                        elemento.idExterno,
                        elemento.solicitante,
                        elemento.fecha_recibido,
                        '<button class="btn btn-info" data-toggle="modal" data-target="#detalle" onclick="cargar_detalle('+ elemento.idExterno +')"><i class="fa fa-eye"></i></button>',
                        '<button class="btn btn-success" onclick="revisar('+elemento.idExterno+')"><i class="fa fa-check"></i></button>',
                        '<button class="btn btn-danger" data-toggle="modal" data-target="#rechazar_modal" onclick="detalle_rechazar('+ elemento.idExterno +')"><i class="fa fa-x"></i></button>'
                    ])
                    .draw()
                    .node();
                }
                else if(elemento.estatus == 'REVISADO' || elemento.idArea == 4 && elemento.estatus == 'RECIBIDO'){
                    tabla.row.add([
                        elemento.idExterno,
                        elemento.solicitante,
                        elemento.fecha_recibido,
                        '<button class="btn btn-info" data-toggle="modal" data-target="#detalle" onclick="cargar_detalle('+ elemento.idExterno +')"><i class="fa fa-eye"></i></button>',
                        '<button class="btn btn-success" data-toggle="modal" data-target="#aprobar-modal" onclick="agregar_cuenta('+elemento.idExterno+')"><i class="fa fa-check"></i></button>',
                        '<button class="btn btn-danger" data-toggle="modal" data-target="#rechazar_modal" onclick="detalle_rechazar('+ elemento.idExterno +')"><i class="fa fa-x"></i></button>'
                    ])
                    .draw()
                    .node();
                }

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

function detalle_rechazar(folio){
    $.ajax({
        url      : base_url + "consulta_externo/cargar_detalle",
        method   : "post",
        datatype : "json",
        data     : { folio : folio },
        success  : function(obj){
            document.getElementById("folio_rechazar").innerHTML = obj.idExterno;
            document.getElementById("solicita_rechazo").innerHTML = obj.nombre_empleado;
            document.form_rechazar.folio.value = obj.idExterno;
        }
    });
}

function revisar(folio){
    $.ajax({
        url      : base_url + "consulta_externo/revisar",
        method   : 'post',
        datatype : 'json',
        data     : { folio : folio },
        success  : function(obj){
            if(obj.resultado)
                alertify.success(obj.mensaje);
            else
                alertify.error(obj.mensaje);

            cargar_datos();
        },
        error    : function(obj){
            alertify.error("Error en la conexión");
        } 
    });
}

function agregar_cuenta(folio){
    $.ajax({
        url      : base_url + 'consulta_externo/cargar_detalle',
        method   : 'post',
        datatype : 'json',
        data     : { folio : folio },
        success  : function(obj){
                document.getElementById("folio_aprobar").innerHTML = obj.idExterno;
                document.getElementById("solicitante").innerHTML = obj.nombre_empleado;
                document.form_aprobar.folio.value = folio;
        },
        error    : function(obj){
            alertify.error("Error en la conexión");
        } 
    });
}

function agregar_monto(){
    $.ajax({
        url      : base_url + 'consulta_externo/agregar_monto',
        method   : 'post',
        datatype : 'json',
        data     : {
            cuenta: $("#cuenta").val(),
            monto: $("#monto").val()
        },
        success  : function(){
            $("#cuenta").val('');
            $("#monto").val('');
            cargar_cuentas();
        } 
    });
}

function cargar_cuentas(){
    $.ajax({
        url     : base_url + 'consulta_externo/cargar_monto',
        method  : 'get',
        success : function(obj){
            tabla_detalle.clear().draw();

            $.each(obj, function(i, elemento){
                tabla_detalle.row.add([
                    elemento.cuenta,
                    elemento.monto
                ])
                .draw()
                .node();
            });
        },
        error   : function(){
            alertify.error("Error en la conexión");
        }
    });
}

function eliminar_monto(){
    $.ajax({
        url     : base_url + 'consulta_externo/eliminar_monto',
        method  : 'get',
        success : function(){
            alertify.success("Se han eliminado las cuentas");
            cargar_cuentas();
        },
        error   : function(){
            alertify.error("Error en la conexión");
        } 
    });
}

