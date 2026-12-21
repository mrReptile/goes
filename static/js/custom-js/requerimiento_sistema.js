var tabla;
var tabla_detalle;

$(document).ready(function(){
    tabla  = $("#tabla").DataTable({
        "language" : {
			"url": "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        }
    });

    tabla_detalle  = $("#tabla_detalle").DataTable({
        "language" : {
			"url": "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        },
        "searching" : false,
        "info"      : false,
        "paging"    : false,

    });

    cargar_datos();
});



function cargar_datos(){
    
    $.ajax({
        "url"      : base_url + "sistema/requerimiento/cargar_todos",
        "datatype" : "json",
        "success"   : function(obj){
            tabla.clear().draw();

            $.each(obj, function(i, elemento){
                tabla.row
                .add([
                    esc(elemento.id_req),
                    esc(elemento.Apaterno) + " " + esc(elemento.Amaterno) + " " +esc(elemento.Nombre),
                    esc(elemento.fecha),
                    esc(elemento.estatus),
                    '<button class="btn btn-info" data-toggle="modal" data-target="#detalle_req" onclick = ver_detalle('+
                    escNum(elemento.id_req) +
                    ')><i class="fa fa-eye"></i></button>'
                ]);
            });
            tabla.draw(); // una sola vez, despues de agregar todas las filas

        } 
    });

}

function ver_detalle(id_req){

    $.ajax({
        "url"      : base_url + "sistema/requerimiento/ver_detalle",
        "datatype" : "json",
        "method"   : "post",
        "data"     : { "id_req" : id_req },
        "success"  : function(obj){

            $("#id_req").val(obj[0].id_req);
            document.getElementById("folio").textContent = obj[0].id_req;
            document.getElementById("fecha").textContent = obj[0].fecha;
            document.getElementById("obs").textContent = obj[0].observacion;
            document.getElementById("estatus").textContent = obj[0].estatus;

            document.getElementById("btn-pdf").href = base_url + "sistema/Pdf/pdf_requerimiento/" + obj[0].id_req;

            tabla_detalle.clear().draw();
            $.each(obj, function(i, elemento){
                tabla_detalle.row.add([
                    esc(elemento.clave),
                    esc(elemento.descripcion),
                    esc(elemento.cantidad)
                ]);
            });
            tabla_detalle.draw(); // una sola vez, despues de agregar todas las filas
        }
    });

}



