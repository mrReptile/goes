var tabla;
var tabla_detalle;

$(document).ready(function(){
    tabla = $("#tabla").DataTable({
        "language" : {
            "url" : "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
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

    cargar_usuarios();
});

function cargar_usuarios(){
    $.ajax({
        "url": base_url + 'sistema/Usuarios_sistema/cargar_usuarios',
        "datatype" : "json",
        "success": function(obj) {

            tabla.clear().draw();

            $.each(obj, function (i, elemento){
                if(elemento.activo == "n"){
                    tabla.row.add([
                        elemento.NumEmp,
                        elemento.Nombre,
                        elemento.Apaterno,
                        elemento.Amaterno,
                        '<button class="btn btn-danger"><i class="fa-solid fa-x"></i></button>',
                        '<button class="btn btn-warning" data-toggle="modal" data-target="#editar" onclick="cargar_detalles('+ elemento.idEmpleado +')"><i class="fa-solid fa-edit"></i></button>',
                    ]).draw().node(); 
                }
                else if(elemento.activo == "s"){
                    tabla.row.add([
                        elemento.NumEmp,
                        elemento.Nombre,
                        elemento.Apaterno,
                        elemento.Amaterno,
                        '<button class="btn btn-success"><i class="fa-solid fa-check"></i></button>',
                        '<button class="btn btn-warning" data-toggle="modal" data-target="#editar" onclick="cargar_detalles('+ elemento.idEmpleado +')"><i class="fa-solid fa-edit"></i></button>',
                    ]).draw().node(); 
                }

            });
            // una vez cargados los datos, se manda a llenar los selects que tenga el modal
            cargar_dependecias();
            cargar_direcciones();
        }
    });
}

function cargar_detalles(id_usuario){
    
    $.ajax({
        url: base_url + "sistema/usuarios_sistema/detalle_usuario",
        datatype: "json",
        method: "post",
        data: { "id_usuario" : id_usuario },
        success: function(obj){
            
            $("#num_modal").val(obj.NumEmp);
            $("#nombre_modal").val(obj.Nombre);
            $("#apaterno_modal").val(obj.Apaterno);
            $("#amaterno_modal").val(obj.Amaterno);
            $("#puesto_modal").val(obj.puesto);
            $("#correo_modal").val(obj.email);

            document.getElementById("dependencia_modal").value = obj.idDependencia;
            document.getElementById("direccion_modal").value = obj.idDireccion;
        }

    });
    
}

function cargar_dependecias(){
    $.ajax({
        url: base_url + "sistema/usuarios_sistema/cargar_dependencias",
        datatype: "json",
        method: "get",
        success: function(obj){
            obj.forEach(llenar_dependencias);
        }
    });
}

function llenar_dependencias(item){
    $("#dependencia_modal").append(
        '<option value="'+ item.idDependencia +'">'+ item.Nombre +'</option>'
    );
}

function cargar_direcciones(){
    $.ajax({
        url: base_url + "sistema/usuarios_sistema/cargar_direcciones",
        datatype: "json",
        method : "get",
        success: function(obj){
            obj.forEach(llenar_direcciones); 
        }
    });
}

function llenar_direcciones(item, index){
    $("#direccion_modal").append( 
        '<option value='+ item.idDireccion +'>'+ item.Nombre +'</option>'
     );
}