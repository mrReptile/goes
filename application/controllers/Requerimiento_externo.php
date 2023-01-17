<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Requerimiento_Externo extends CI_Controller{

    function __construct(){
        parent::__construct();
        
        $this->load->model('Externo_model');
        $this->load->library('form_validation');
        
        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }
        if($this->session->tipo != 2){
            redirect($this->session->url);
        }
    }

    public function index(){
        $this->load->view('requerimiento_externo_view');
    }

    public function enviar(){
        $this->form_validation->set_rules("pres", "pres", "required|numeric");
        $this->form_validation->set_rules("desc", "desc", "required");
        $this->form_validation->set_rules("jus", "jus", "required");

        $id_empleado = $this->session->id_empleado;
        $presupuesto = $this->input->post("pres");
        $descripcion = $this->input->post("desc");
        $justificacion = $this->input->post("jus");
        
        if($this->form_validation->run()){
            $data = array(
                'id_empleado'   => $id_empleado,
                'presupuesto'   => $presupuesto,
                'descripcion'   => $descripcion,
                'justificacion' => $justificacion
            );

            $obj = $this->Externo_model->enviar($data);

            if($obj["resultado"]){
                $this->session->set_flashdata("mensaje_uccess", "Se ha enviado el requerimiento por GEQ");
                redirect('Consulta_externo');
            }
            else{
                $this->session->set_flashdata("mensaje_error", "Se ha encontrado un error en la conexión");
                redirect('Consulta_externo');
            }
        }
        else{
            $this->session->set_flashdata("mensaje_error", "Error en el formulario, revise los datos");
        }
    }
}