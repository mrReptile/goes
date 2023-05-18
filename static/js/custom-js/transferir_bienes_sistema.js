var tabla;
var empleados;
var nuevo_empleado;

$(document).ready(function(){

    empleados = $("#empleados").DataTable({
        "language" : {
			"url": "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        },
        info : false,
        pageLength : 5,
        ajax : {
            url     : base_url + 'sistema/usuarios_sistema/cargar_usuarios',
            method  : 'get',
            success : function(obj){
                empleados.clear().draw();

                $.each(obj, function(i, elemento){
                    empleados.row
                    .add([
                        elemento.NumEmp,
                        elemento.Nombre + ' ' + elemento.Apaterno + ' ' + elemento.Amaterno,
                        '<button class="btn btn-warning" onclick="agregar_empleado('+ elemento.idEmpleado + ', ' + elemento.NumEmp + ', ' + '\'' + elemento.Nombre + ' ' + elemento.Apaterno + ' ' + elemento.Amaterno + '\')"><i class="fa fa-plus"></i></button>'
                    ])
                    .draw()
                    .node();
                });
            },
            error   : function(){
                alertify.error("Error en la conexión");
            } 
        }
    });

    nuevo_empleado = $("#nuevo_empleado").DataTable({
        "language" : {
			"url": "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        },
        info   : false,
        searching : false,
        paging : false,
        ordering  : false 
    });

    tabla = $("#tabla").DataTable({
        "language" : {
			"url": "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        }
    });

    cargar_datos();
    cargar_empleado();
});

function cargar_datos(){
    $.ajax({
        url     : base_url + 'sistema/bienes_sistema/cargar_carrito',
        method  : 'get',
        success : function(obj){
            tabla.clear().draw();

            $.each(obj, function(i, elemento){
                tabla.row
                .add([
                    elemento.etiqueta,
                    elemento.descripcion,
                    '<button class="btn btn-danger" onclick="eliminar('+ elemento.id_bien +')"><i class="fa fa-x"></i></button>'
                ])
                .draw()
                .node();
            });

            habilitar();
        },
        error   : function(){
            alertify.error("Error en la conexión");
        }
    });
}

function eliminar(id_bien){
    $.ajax({
        url      : base_url + 'sistema/bienes_sistema/eliminar_bien',
        method   : 'post',
        datatype : 'json',
        data : {
            id_bien : id_bien
        },
        success  : function(obj){
            alertify.success("Se ha eliminado el bien");

            cargar_datos();
        },
        error    : function(){
            alertify.error("Error en la conexión");
        }
    });
}

function habilitar() {

	var info = tabla.page.info();
	total = info.recordsTotal;

	if (total > 0) {
		$("#btn_cancelar").removeAttr("disabled");
		$("#btn_guardar").removeAttr("disabled");
	} else {
		$("#btn_cancelar").attr("disabled", "disabled");
		$("#btn_guardar").attr("disabled", "disabled");
	}
}

function eliminar_requerimiento(){
    $.ajax({
        url     : base_url + 'sistema/bienes_sistema/eliminar_carrito',
        method  : 'get',
        success : function(){
            alertify.success("Se han eliminado los bienes");
            cargar_datos();
        },
        error   : function(){
            alertify.error("Error en la conexión");
        }
    });
}

function agregar_empleado(idEmpleado, numEmp, nombre){
    $.ajax({
        url      : base_url + 'sistema/bienes_sistema/agregar_empleado',
        method   : 'post',
        datatype : 'json',
        data     : { 
            idEmpleado : idEmpleado,
            numEmp     : numEmp,
            nombre     : nombre       
        },
        success  : function(obj){
            if(obj.resultado)
                alertify.success(obj.mensaje);
            else
                alertify.error(obj.mensaje);

            cargar_empleado();
        },
        error    : function(){
            alertify.error("Error en la conexión");
        }
    });
}

function cargar_empleado(){
    $.ajax({
        url     : base_url + 'sistema/bienes_sistema/cargar_empleado',
        method  : 'get',
        success : function(obj){
            nuevo_empleado.clear().draw();

            $.each(obj, function(i, elemento){
                console.log(elemento);
                nuevo_empleado.row
                .add([
                    elemento.numEmp,
                    elemento.nombre,
                    '<button class="btn btn-danger" onclick="eliminar_empleado()"><i class="fa fa-trash"></i></button>'
                ])
                .draw()
                .node();
            });
        },
        error   : function(){
            alertify.error("Error en la conexión");
        } 
    });
}

function eliminar_empleado(){
    $.ajax({
        url     : base_url + 'sistema/bienes_sistema/eliminar_empleado',
        method  : 'get',
        success : function(){
            alertify.success("Se ha eliminado el empleado");
            cargar_empleado();
        },
        error   : function(){
            alertify.success("Error en la conexión");
        } 
    });
}