var tabla;

$(document).ready(function(){
    
    tabla = $("#tabla").DataTable({
        "language" : {
            "url" : "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        },

        info      : false,
        ordering  : false,
 
        searching : false
    });

    cargar_datos();
});

function cargar_datos(){
    $.ajax({
        "url"      : base_url + "admin/inventario_admin/cargar_datos",
        "datatype" : "json",
        "success"  : function(obj){
            tabla.clear().draw();

            $.each(obj, function(i, elemento){
                if(elemento.activo === "si" && elemento.saldo_actual <= 10){
                    tabla.row
                    .add([
                        elemento.clave,
                        elemento.descripcion,
                        elemento.saldo_actual
                    ])
                    .draw()
                    .node();
                }

            });
        }
    });
}