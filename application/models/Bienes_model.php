<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Bienes_model extends CI_Model{

    public function cargarDatos(){
        $columns = array(
            array( 'db' => 'etiqueta', 'dt' => 0 ),
            array( 'db' => 'descripcion', 'dt' => 1),
            array( 'db' => 'serie', 'dt' => 2 ),
            array( 'db' => 'fabricante', 'dt' => 3 ),
            array( 'db' => 'modelo', 'dt' => 4 ),
            array( 'db' => 'comentarios', 'dt' => 5 )
        );
    }

}