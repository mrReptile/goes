var tabla;

$(document).ready(function(){
      tabla = $("#tabla").DataTable({
        language: {
          url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
        },
        searching  : false,
        info       : false,
        paging     : false,
        ordering   : false
      });

      cargar_proyectos();
      cargar_areas();
      cargar_datos();
});

function cargar_datos(){
  $.ajax({
    url     : base_url + 'sistema/externo_sistema/cargar_fiprotur_actual',
    method  : 'get',
    success : function(obj){
      tabla.clear().draw();

      $.each(obj, function(i, elemento){
        tabla.row
          .add([
            esc(elemento.contenido),
            '<button class="btn btn-warning" type="button" data-toggle="modal" data-target="#editar" onclick="editar('+ escNum(elemento.id) +')"><i class="fa fa-edit"></i></button>',
            '<button class="btn btn-danger" type="button" onclick="quitar('+ escNum(elemento.id) +')"><i class="fa fa-trash"></i></button>'
          ]);
      });
      tabla.draw(); // una sola vez, despues de agregar todas las filas
    }
  });
}

function quitar(id){
  $.ajax({ 
    url      : base_url + 'sistema/externo_sistema/quitar_fiprotur',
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
    url     : base_url + 'sistema/externo_sistema/cargar_areas',
    method  : 'get',
    success : function(result){
      result.forEach(llenar_areas);
    }
  });
}

function llenar_areas(item, index){
  $("#area").append(
    "<option value='"+ esc(item.idArea) +"'>" + esc(item.area) + ' (' + esc(item.responsable) + ') ' + "</option>"
  );
}

  function cargar_proyectos(){
    $.ajax({
      url     : base_url + 'sistema/externo_sistema/cargar_proyectos',
      method  : 'get',
      success : function(obj){
        obj.forEach(llenar_proyecto);      
      } 
    });
  }

  function llenar_proyecto(item, index){
    $("#proyecto").append(
      "<option value='"+ esc(item.idServicio) +"'>" + esc(item.proyecto) + "</option>"
    );
  }

  function agregar_descripcion(){
    $.ajax({
      url      : base_url + 'sistema/externo_sistema/agregar_descripcion_fiprotur',
      method   : 'post',
      dataType : 'json',
      data     : { 
        desc : $("#desc").val()
      },
      success : function(obj){
        if(obj.resultado)
          alertify.success("Se ha agregado una descripción");
        else
          alertify.error("Se debe agregar texto en la descripción");
        
        $("#desc").val('');
        $("#agregar").modal("hide");
        cargar_datos();
      },
      error   : function(){
        alertify.error("Ha ocurrido un error");
      }
    });
  }

  function eliminar(){
    $.ajax({
      url      : base_url + 'sistema/externo_sistema/eliminar_fiprotur',
      method   : 'get',
      success  : function(obj){
        if(obj.result)
          alertify.success(obj.mensaje);
        else
          alertify.error(obj.mensaje);
        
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


  function editar(id_desc){
    $.ajax({
      url      : base_url + 'sistema/externo_sistema/cargar_descripcion_fiprotur',
      data     : { id_desc : id_desc },
      dataType : 'json',
      method   : 'post',
      success  : function(obj){
        document.getElementById("editar_desc").value = obj.contenido;
        document.getElementById("id_fiprotur").value = id_desc;
      },
      error    : function(){
        alertify.error("Ha ocurrido un error");
      }
    });
  }

  function editar_descripcion(){
    $.ajax({
      url      : base_url + 'sistema/externo_sistema/editar_descripcion_fiprotur',
      data     : { 
        id_desc     : document.getElementById("id_fiprotur").value,
        descripcion : document.getElementById("editar_desc").value
      },
      dataType : 'json',
      method   : 'post',
      success  : function(obj){
        alertify.success("Se ha actualizado la descripción");
        $("#editar").modal('hide');
        cargar_datos();
      },
      error    : function(){
        alertify.error("Ha ocurrido un error");
      }
    });
  }