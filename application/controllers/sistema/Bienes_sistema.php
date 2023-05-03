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
        $obj = $this->Bienes_model->cargarDatos();

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }
}