<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Bienes_model extends CI_Model{

    public function crearQuery(){
        $query = $this->db->query("CALL cargar_bienes()");
    } 

    public function crearDatatable(){
        $this->crearQuery();

        $query = $this->db->get();
        return $query->result();
    }

    public function getFilteredData(){
        $this->crearQuery();
        $query = $this->db->get();
        return $query->num_rows();
    }

}