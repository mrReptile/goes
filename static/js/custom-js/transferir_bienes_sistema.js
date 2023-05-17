var tabla;

$(document).ready(function(){
    tabla = $("#tabla").DataTable({
        "language" : {
			"url": "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        }
    });

    cargar_datos();
});

function cargar_datos(){
    $.ajax({
        url     : base_url + 'sistema/bienes_sistema/cargar_carrito',
        method  : 'get',
        success : function(obj){
            tabla.clear().draw();

            $.each(obj, function(i, elemento){
                tabla.row
                .add([
                    elemento.etiqueta,
                    elemento.descripcion,
                    '<button class="btn btn-danger" onclick="eliminar('+ elemento.id_bien +')"><i class="fa fa-x"></i></button>'
                ])
                .draw()
                .node();
            });

            habilitar();
        },
        error   : function(){
            alertify.error("Error en la conexión");
        }
    });
}

function eliminar(id_bien){
    $.ajax({
        url      : base_url + 'sistema/bienes_sistema/eliminar_bien',
        method   : 'post',
        datatype : 'json',
        data : {
            id_bien : id_bien
        },
        success  : function(obj){
            alertify.success("Se ha eliminado el bien");

            cargar_datos();
        },
        error    : function(){
            alertify.error("Error en la conexión");
        }
    });
}

function habilitar() {

	var info = tabla.page.info();
	total = info.recordsTotal;

	if (total > 0) {
		$("#btn_cancelar").removeAttr("disabled");
		$("#btn_guardar").removeAttr("disabled");
	} else {
		$("#btn_cancelar").attr("disabled", "disabled");
		$("#btn_guardar").attr("disabled", "disabled");
	}
}

function eliminar_requerimiento(){
    $.ajax({
        url     : base_url + 'sistema/bienes_sistema/eliminar_carrito',
        method  : 'get',
        success : function(){
            alertify.success("Se han eliminado los bienes");
            cargar_datos();
        },
        error   : function(){
            alertify.error("Error en la conexión");
        }
    });
}