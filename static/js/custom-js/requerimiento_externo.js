var tabla;

$(document).ready(function(){
    $("#pres").on('keyup',function(){
        updateTextView($(this));
      });

      tabla = $("#tabla").DataTable({
        language: {
          url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
        },
        searching  : false,
        info       : false,
        paging     : false,
        ordering   : false,
        lengthMenu : [3, 5]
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
              elemento
            ])
            .draw()
            .node();
        });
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

  //en funcion unicamente del input de presupuesto
  function updateTextView(_obj){
    var num = getNumber(_obj.val());
    if(num==0){
      _obj.val('');
    }else{
      _obj.val(num.toLocaleString());
    }
  }
  function getNumber(_str){
    var arr = _str.split('');
    var out = new Array();
    for(var cnt=0;cnt<arr.length;cnt++){
      if(isNaN(arr[cnt])==false){
        out.push(arr[cnt]);
      }
    }
    return Number(out.join(''));
  }