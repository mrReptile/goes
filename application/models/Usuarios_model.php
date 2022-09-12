<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Usuarios_model extends CI_Model{

    public function cargarUsuarios(){
        $query = $this->db->query("CALL cargar_usuarios()");
        return $query->result();
    }

    public function detalleUsuario($id_usuario){

        $query = $this->db->query("CALL detalle_usuario( ? )", $id_usuario);

        return $query->row();
    }

    public function cargarDirecciones(){

        $query = $this->db->query("CALL ver_direcciones()");
        
        return $query->result();

    }

    public function cargarDependencias(){
        
        $query = $this->db->query( "CALL ver_dependencias()" );

        return $query->result();

    }

}