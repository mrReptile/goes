<?php

class Inventario_model extends CI_Model {

    public function cargarDatos(){
        $query = $this->db->query("CALL inventario_activo()");
        return $query->result();
    }

}