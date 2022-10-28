<?php
defined('BASEPATH') OR exit('NO direct script access allowed');

class Requerimiento extends CI_Controller{

    function __construct()
    {
        parent::__construct();

        $this->load->model('Requerimiento_model');

        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }

        if($this->session->userdata('tipo') != 1){
            redirect($this->session->url);
        }
    }

    public function index(){
        $this->load->view('admin/requerimiento_view');
    }

    public function pendientes(){
        $this->load->view("admin/req_pendientes_view");
    }

    public function cargar_todos(){
        $obj = $this->Requerimiento_model->cargarTodos();

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));

        return $obj;
    }

    public function ver_detalle()
    {
        $id_req = $this->input->post('id_req');

        $obj = $this->Requerimiento_model->verDetalle($id_req);
        
        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));

        return $obj;
    }

}