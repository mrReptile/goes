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

    public function cargar_pendientes(){
        $obj = $this->Requerimiento_model->cargarPendientes();

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function ver_detalle(){
        $id_req = $this->input->post('id_req', true);

        $obj = $this->Requerimiento_model->verDetalle($id_req);
        
        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));

        return $obj;
    }

    public function actualizar_cantidad(){
        $id_req   = $this->input->post("id_req", true);
        $id_prod  = $this->input->post("id_prod", true);
        $cantidad = $this->input->post("cantidad", true);

        $obj = $this->Requerimiento_model->actualizarCantidad($id_req, $id_prod, $cantidad);
        
        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function aceptar_requerimiento(){
        $id_req = $this->input->post("id_req", true);

        $obj = $this->Requerimiento_model->aceptarRequerimiento($id_req);

        if($obj["resultado"]){
            $this->session->set_flashdata("mensaje_success", $obj["mensaje"]);
        }
        else{
            $this->session->set_flashdata("mensaje_error", $obj["mensaje"]);
        }
        
        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function cargar_grafica(){
        $obj = $this->Requerimiento_model->cargarGrafica();

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));

    }

}