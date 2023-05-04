<?php

defined('BASEPATH') OR exit ('No direct script access allowed');

class Bienes_sistema extends CI_Controller{

    function __construct()
    {
        parent::__construct();

        $this->load->model('Bienes_model');
        $this->load->library('form_validation');

        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }
        if($this->session->tipo != 3){
			redirect($this->session->url);
		}
    }

    public function index(){
        $this->load->view('sistema/bienes_sistema_view');
    }

    public function cargar_datos(){
        $fecth = $this->Bienes_model->crearDatatable();

        $data = array();
        foreach($fetch as $row){
            $sub_array = array();
            $sub_array[] = $row->etiqueta;
            $sub_array[] = $row->descripcion;
            $sub_array[] = $row->serie;
            $sub_array[] = $row->fabricante;
            $sub_array[] = $row->modelo;
            $sub_array[] = $row->comentarios;
        }
    }
}