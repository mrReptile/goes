var tabla;

$(document).ready(function(){
    tabla = $("#tabla").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
        ajax: {
            url     : base_url + 'sistema/bienes_sistema/cargar_historial',
            method  : 'get',
            success : function(obj){
                alertify.success("Correcto");
            },
            error   : function(obj){
                alertify.error("Error en la conexión");
            }
        }
    });
});