$(document).ready(function(){

    tabla_pendientes = $("#tabla_pendientes").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
        order: [[0, 'asc']],
		searching: false,
		paging: false,
		info: false,
		ordering: false
    });

    $.ajax({
        url : base_url + 'admin/consulta_externo_admin/consulta_area',
        type: 'get',
        datatype : 'json',
        success : function(obj){
            var is_modal_show = localStorage.getItem('alreadyShow');

            if(is_modal_show != 'alredy shown' && obj.length > 0){ // solo si hay pendientes
                document.getElementById("cantidad").textContent = 'Tienes ' + obj.length + ' requerimientos pendientes';
                $("#pendientes").modal('show');
                localStorage.setItem('alreadyShow','alredy shown');
            }

            tabla_pendientes.clear().draw();
			$.each(obj, function (i, elemento) {
				if (elemento.estatus == "RECIBIDO") {
					tabla_pendientes.row
						.add([
							esc(elemento.idExterno),
							esc(elemento.solicitante),
							esc(elemento.fecha_formato)
						]);
				} else if (elemento.estatus == "REVISADO") {
					tabla_pendientes.row
						.add([
							esc(elemento.idExterno),
							esc(elemento.solicitante),
							esc(elemento.fecha_formato)
						]);
				}
			});
			tabla_pendientes.draw(); // una sola vez, despues de agregar todas las filas
        }
    });

});