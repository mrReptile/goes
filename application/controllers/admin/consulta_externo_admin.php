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

    public function consulta_rechazado(){
        $this->load->view('admin/rechazado_admin_view');
    }

    public function cargar_datos(){
        $id_empleado = $this->session->id_empleado;
        $obj = $this->Externo_model->cargarDatos($id_empleado);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function cargar_rechazado()
    {
        $id_empleado = $this->session->id_empleado;
        $obj = $this->Externo_model->cargarRechazado($id_empleado);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function cargar_detalle(){
        $folio = $this->input->post("folio");
        $obj = $this->Externo_model->CargarDetalle($folio);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function pdf_fiprotur($id_externo = null)
    {
        if ($id_externo || is_numeric($id_externo)) {
            $obj = $this->Externo_model->verDetallePdf($id_externo);

            if ($obj["resultado"]) {
                $data["obj"] = $obj["data"];
                $data["cuentas"] = $obj["cuentas"];
                $this->load->view("pdf_fiprotur_view", $data);
            }
            else {
                redirect("errors");
            }
        } else {
            redirect("Errors");
        }
    }

    public function pdf_geq($id_externo = null)
    {
        if ($id_externo || is_numeric($id_externo)) {
            $obj = $this->Externo_model->verDetallePdf($id_externo);

            if ($obj["resultado"]){
                $data["obj"] = $obj["data"];
                $data["cuentas"] = $obj["cuentas"];
                $this->load->view("pdf_geq_view", $data);
            }
            else {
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

    public function rechazar_externo()
    {
        $folio = $this->input->post("folio");
        $obs = $this->input->post("obs");

        if (!isset($obs) || trim($obs) == '') {
            $this->session->set_flashdata("mensaje_error", "Error al rechazar, se debe agregar una observación");
        } else {
            $obj = $this->Externo_model->rechazarExterno($folio, $obs);

            if ($obj["resultado"])
                $this->session->set_flashdata("mensaje_success", $obj["mensaje"]);
            else
                $this->session->set_flashdata("mensaje_error", $obj["mensaje"]);
        }

        redirect('admin/consulta_externo_admin/externo_area');
    }

    public function revisar(){

        $folio = $this->input->post("folio");

        $obj = $this->Externo_model->revisarExterno($folio);

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

}