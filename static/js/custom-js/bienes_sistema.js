var tabla;

$(document).ready(function(){
    tabla = $("#tabla").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		}
    });

    cargar_datos();
});

function cargar_datos(){
    $.ajax({
        url      : base_url + 'sistema/bienes_sistema/cargar_datos',
        method   : 'get',
        dataType : 'json',
        success  : function(obj){
            tabla.clear().draw();

            $.each(obj, function(i, elemento){
                tabla.row
                .add([
                    elemento.etiqueta,
                    elemento.descripcion,
                    elemento.serie,
                    elemento.fabricante,
                    elemento.modelo,
                    elemento.comentarios
                ])
                .draw()
                .node();
            });
        },
        error : function(obj){
            alertify.error("Error al recuperar los datos");
        } 
    });
}