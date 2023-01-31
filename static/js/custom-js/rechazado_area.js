var tabla;
var tabla_detalle;
var tabla_editar;

$(document).ready(function(){
    tabla = $("#tabla").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
        order: [[0, 'desc']]
    });

    tabla_detalle = $("#tabla_detalle").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
        paging: false,
        searching: false,
        info: false,
        order: false
    });

    tabla_editar = $("#tabla_editar").DataTable({
        language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
        paging: false,
        searching: false,
        info: false,
        order: false
    });

    cargar_datos();
    cargar_areas();
});

function cargar_datos(){
    $.ajax({
        url     : base_url + 'consulta_externo/cargar_rechazado',
        method  : 'get',
        success : function(obj){
            tabla.clear().draw();
            $.each(obj, function(i, elemento){
                if(elemento.tipo == 'FIPROTUR'){
                    tabla.row.add([
                        elemento.idExterno,
                        elemento.fecha_recibido,
                        elemento.estatus,
                        '<button class="btn btn-info" data-toggle="modal" data-target="#detalle" onclick="cargar_detalle('+ elemento.idExterno +')"><i class="fa fa-eye"></i></button>',
                        '<button class="btn btn-warning" data-toggle="modal" data-target="#editar_modal_fiprotur" onclick="editar_modal('+elemento.idExterno+')"><i class="fa fa-edit"></i></button>',
                    ])
                    .draw()
                    .node();
                }
                if(elemento.tipo == 'GEQ'){
                    tabla.row.add([
                        elemento.idExterno,
                        elemento.fecha_recibido,
                        elemento.estatus,
                        '<button class="btn btn-info" data-toggle="modal" data-target="#detalle" onclick="cargar_detalle('+ elemento.idExterno +')"><i class="fa fa-eye"></i></button>',
                        '<button class="btn btn-warning" data-toggle="modal" data-target="#editar_modal_geq" onclick="editar_modal('+elemento.idExterno+')"><i class="fa fa-edit"></i></button>',
                    ])
                    .draw()
                    .node();
                }
                    
            });
        },
        error : function(){
            alertify.error("Ha ocurrido un error");
        }
    });
}

function cargar_detalle(folio){
    $.ajax({
        url      : base_url + "consulta_externo/cargar_detalle",
        method   : "post",
        datatype : "json",
        data     : { folio : folio },
        success  : function(obj){
            document.getElementById("folio").innerHTML = obj.idExterno;
            document.getElementById("pres").innerHTML = obj.presupuesto;

            //esto ayuda a redirigir a un pdf si es de geq o fiprotur
            if(obj.tipo == 'FIPROTUR')
                document.getElementById("btn-pdf").href = base_url + "consulta_externo/pdf_fiprotur/" + obj.idExterno;
            else
                document.getElementById("btn-pdf").href = base_url + "consulta_externo/pdf_geq/" + obj.idExterno;
        }
    });
}

function cargar_areas(){
    $.ajax({
      url     : base_url + 'requerimiento_externo/cargar_areas',
      method  : 'get',
      success : function(result){
        result.forEach(llenar_areas);
      }
    });
  }

  function llenar_areas(item, index){
    $("#area").append(
      "<option value='"+ item.idArea +"'>" + item.area + "</option>"
    );
  }


function editar_modal(folio){
    $.ajax({
        url      : base_url + "consulta_externo/cargar_detalle",
        method   : "post",
        datatype : "json",
        data     : { folio : folio },
        success  : function(obj){
            console.log(obj);
            tabla_editar.clear().draw();
            document.getElementById("folio_editar").innerHTML = obj.idExterno;
            document.form_editar_geq.folio.value = obj.idExterno;
            document.getElementById("area").value = obj.idArea;
            $("#pres_editar").val(obj.presupuesto);
            $("#jus_editar").val(obj.justificacion);
            $("#nombreC_editar").val(obj.nombre_contacto);
            $("#numeroC_editar").val(obj.numero_contacto);

            $.each(obj.descripcion, function(i, elemento){
                tabla_editar.row.add([
                    '<textarea id="' + elemento.idDescripcion + '" name="' + elemento.idDescripcion + '" class="form-control modal-text" required>' + elemento.descripcion + '</textarea>'
                ])
                .draw()
                .node();
            });
        }
    });
}