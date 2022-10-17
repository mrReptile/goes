var tabla;
var tabla_detalle;

$(document).ready(function(){
    tabla = $("#tabla").DataTable({
        "language": {
            "url": "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        }
    });

    tabla_detalle = $("#tabla_detalle").DataTable({
        "language": {
            "url": "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        },
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching" : false
    });
    
    cargar_datos();
});

function cargar_datos(){
    $.ajax({
        "url": base_url + 'inventario/cargar_datos',
        "datatype": 'json',
        "success": function(obj){
            tabla.clear().draw();

            $.each(obj, function (i, elemento) {
                tabla.row.add([
                    elemento.clave,
                    elemento.descripcion,
                    '<button class="btn btn-warning" data-toggle="modal" data-target="#agregar" onclick="agregar('+
                    elemento.id_prod +
                    ')"><i class="fa fa-plus"></i></button>'
                ]).draw().node();
            });
        }
    });
}

function agregar(id_producto){

    $.ajax({
		url: base_url + "inventario/detalle_producto",
		datatype: "json",
		method: "post",
		data: { id_producto: id_producto },
		success: function (obj) {
			document.getElementById("clave").innerHTML = obj.clave;
			document.getElementById("desc").innerHTML = obj.descripcion;
			document.getElementById("btn_agregar").value = obj.id_prod;
			//para limpiar el input cada vez que se ingresa
			$("#cantidad").val("");
		},
	});

}

function agregar_producto() {
    
	$.ajax({
		url: base_url + "requerimiento/agregar_producto",
		datatype: "json",
		method: "post",
		data: { 
				id_producto: $("#btn_agregar").val(),
				cantidad: $("#cantidad").val(),
				//los valores de la clave y descripcion se envian unicamente por valor visual
				clave: document.getElementById("clave").innerHTML,
				desc: document.getElementById("desc").innerHTML
			  },
		success: function (obj) {
            alert("Se ha agregado el producto");
			$("#agregar").modal("hide");
		},
		error: function(obj){
			$("alert_error").show();
		}
	});

}