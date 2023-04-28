var tabla;

$(document).ready(function(){
    // $("#pres").on('keyup',function(){
    //     updateTextView($(this));
    //   });

      tabla = $("#tabla").DataTable({
        language: {
          url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
        },
        searching  : false,
        info       : false,
        paging     : false,
        ordering   : false
      });

      cargar_areas();
      cargar_datos();
});

  function cargar_datos(){
    $.ajax({
      url     : base_url + 'requerimiento_externo/cargar_geq_actual',
      method  : 'get',
      success : function(obj){
        tabla.clear().draw();

        $.each(obj, function(i, elemento){
          tabla.row
            .add([
              elemento.contenido,
              '<button class="btn btn-danger" type="button" onclick="quitar('+ elemento.id +')"><i class="fa fa-trash"></i></button>'
            ])
            .draw()
            .node();
        });
      }
    });
  }

  function quitar(id){
    $.ajax({ 
      url      : base_url + 'requerimiento_externo/quitar_geq',
      method   : 'post',
      dataType : 'json',
      data     : { id : id },
      success  : function(obj){
        alertify.success('Se ha eliminado una descripción');
        cargar_datos();
      },
      error    : function(){
        alertify.error('Ha ocurrido un error');
        cargar_datos();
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
      "<option value='"+ item.idArea +"'>" + item.area + ' (' + item.responsable + ') ' + "</option>"
    );
  }

  function agregar_descripcion(){
    $.ajax({
      url      : base_url + 'requerimiento_externo/agregar_descripcion_geq',
      method   : 'post',
      dataType : 'json',
      data     : { 
        desc : $("#desc").val()
      },
      success : function(){
       alertify.success("Se ha agregado una descripción");
       $("#desc").val('');
       $("#agregar").modal("hide");
       cargar_datos();
      }
    });
  }

  function eliminar(){
    $.ajax({
      url      : base_url + 'requerimiento_externo/eliminar_geq',
      method   : 'get',
      success  : function(){
        alertify.success("Se han eliminado las descripciones");
        cargar_datos();
      },
      error: function(){
        alertify.error("Ha ocurrido un error");
      }
    });
  }

  function borrar_archivo(){

    if(document.getElementById("archivo").value != ""){
      document.getElementById("archivo").value = "";
      alertify.success("Se ha eliminado el archivo");
    }
    else
      alertify.error("No hay archivo para borrar");
  }