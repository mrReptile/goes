<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Consulta_externo extends CI_Controller{

    function __construct()
    {
        parent::__construct();

        $this->load->model('Externo_model');
    }

    public function index(){
        $this->load->view('Consulta_externo_view');
    }

    public function cargar_datos(){
        $id_empleado = $this->session->id_empleado;
        $obj = $this->Externo_model->cargarDatos($id_empleado);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function cargar_detalle(){
        $folio = $this->input->post("folio");
        $obj = $this->Externo_model->CargarDetalle($folio);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

}