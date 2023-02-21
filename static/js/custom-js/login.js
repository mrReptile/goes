let contador = 0;

$(document).ready(function(){
    localStorage.clear();
});

function secreto(){
    contador = contador + 1;

    if(contador == 10){
        contador = 0;
        document.getElementById('s').style.display = '';
        setTimeout( function(){
            document.getElementById('s').style.display = 'none';
        }, 10000);
    }
}