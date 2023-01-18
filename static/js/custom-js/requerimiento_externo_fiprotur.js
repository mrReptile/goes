$(document).ready(function(){
    $("#pres").on('keyup',function(){
        updateTextView($(this));
      });

      cargar_proyectos();
});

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

  function cargar_proyectos(){
    $.ajax({
      url     : base_url + 'Requerimiento_externo/cargar_proyectos',
      method  : 'get',
      success : function(obj){
        obj.forEach(llenar_proyecto);      
      } 
    });
  }

  function llenar_proyecto(item, index){
    $("#proyecto").append(
      "<option value='"+ item.idServicio +"'>" + item.proyecto + "</option>"
    );
  }