<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventario extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Inventario_model');
        
        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }
        if($this->session->userdata('tipo')!= 2){
            redirect($this->session->url);
        }
        
    }

    public function index()
    {
        $this->load->view('inventario_view');
    }

    public function cargar_datos()
    {
        $obj = $this->Inventario_model->cargarDatos();
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }
}