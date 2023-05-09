var tabla;

$(document).ready(function(){
    tabla = $("#tabla").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
        serverSide : true,
        processing : true,
        order      : [],
        ordering   : false,
        ajax: {
            url : base_url + 'sistema/bienes_sistema/cargar_datos',
            type : 'POST'
        }
    });
});

function ver_detalles(id_bien){
    $.ajax({
        url      : base_url + 'sistema/bienes_sistema/ver_detalles',
        method   : 'post',
        datatype : 'json',
        data     : { id_bien : id_bien },
        success  : function(obj){
            document.getElementById("factura").innerHTML = obj.factura;
            document.getElementById("fecha_factura").innerHTML = obj.fecha_factura;
            document.getElementById("proveedor").innerHTML = obj.proveedor;
            document.getElementById("etiqueta").innerHTML = obj.etiqueta;
            document.getElementById("resguardante").innerHTML = obj.resguardante;
            document.getElementById("modelo").innerHTML = obj.modelo;
            document.getElementById("desc").innerHTML = obj.descripcion;
            document.getElementById("obs").innerHTML = obj.observaciones;
            document.getElementById("comentarios").innerHTML = obj.comentarios;
        },
        error    : function(){
            alertify.error('Error en la conexión');
        } 
    });
}

function resguardo(id_bien){
    $.ajax({
        url      : base_url + 'sistema/bienes_sistema/ver_detalles',
        method   : 'post',
        datatype : 'json',
        data     : { id_bien : id_bien },
        success  : function(obj){
            document.getElementById("etiqueta_2").innerHTML = obj.etiqueta;
            document.getElementById("resguardante_2").innerHTML = obj.resguardante;
        }
    });
}