<?php

defined('BASEPATH') OR exit ('No direct script access allowed');

class consulta_externo_admin extends CI_Controller{

    function __construct()
    {
        parent::__construct();

        $this->load->model('Externo_model');
        $this->load->library('form_validation');

        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }
        if($this->session->tipo != 1){
			redirect($this->session->url);
		}
    }

    public function index(){
        $this->load->view('admin/historial_view');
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

    public function pdf_fiprotur($id_externo = null){
        if ($id_externo || is_numeric($id_externo)) {
            $obj = $this->Externo_model->verDetallePdf($id_externo);

            if ($obj["resultado"]){

                $data["obj"] = $obj["data"];
                $this->load->view("pdf_fiprotur_view", $data);
            }
            else{
                // se guarda dentro de un arreglo para que llegue igual.
                redirect("errors");
            }
        } else {
            redirect("Errors");
        }
    }

    public function pdf_geq($id_externo = null){
        if ($id_externo || is_numeric($id_externo)) {
            $obj = $this->Externo_model->verDetallePdf($id_externo);

            if ($obj["resultado"]){

                $data["obj"] = $obj["data"];
                $this->load->view("pdf_geq_view", $data);
            }
            else{
                // se guarda dentro de un arreglo para que llegue igual.
                redirect("errors");
            }
        } else {
            redirect("Errors");
        }
    }

    public function externo_area(){
        $this->load->view('admin/externo_area_admin_view');
    }

    public function consulta_area(){
        $obj = $this->Externo_model->consultaArea($_SESSION["idArea"]);

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function revisar(){

        $folio = $this->input->post("folio");

        $obj = $this->Externo_model->revisarExterno($folio);

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

}