var tabla;

$(document).ready(function(){
    tabla = $("#tabla").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
        serverSide: true,
        processing : true,
        order : [],
        ajax: {
            url : base_url + 'sistema/bienes_sistema/cargar_datos',
            type : 'GET'
        }
    });

});