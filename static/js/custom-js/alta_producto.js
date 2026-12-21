$(document).ready(function(){
    categorias();
});

function categorias(){
$.ajax({
    url : base_url + 'sistema/agregar_inventario/cargar_cat',
    datatype : 'json',
    method : 'get',
    success: function(obj){
        obj.forEach( llenar_cat );
    }

});
}

function llenar_cat(item){
    $("#categoria").append(
        "<option value = " + esc(item.id_cat) + "> " + esc(item.nombre) + "</option>"
    );
}