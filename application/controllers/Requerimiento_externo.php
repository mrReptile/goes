<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Requerimiento_Externo extends CI_Controller
{

    function __construct()
    {
        parent::__construct();

        $this->load->model('Externo_model');
        $this->load->library('form_validation');

        if (!$this->session->userdata('sesion_activa')) {
            redirect('login');
        }
        if ($this->session->tipo != 2) {
            redirect($this->session->url);
        }
    }

    public function index()
    {
        $this->load->view('requerimiento_externo_view');
    }

    public function fiprotur()
    {
        $this->load->view('req_fiprotur_view');
    }

    public function enviar()
    {
        $this->form_validation->set_rules("pres", "pres", "required");
        $this->form_validation->set_rules("desc", "desc", "required");
        $this->form_validation->set_rules("jus", "jus", "required");
        $this->form_validation->set_rules("nombreC", "nombreC", "required");
        $this->form_validation->set_rules("numeroC", "numeroC", "required");

        $id_empleado = $this->session->id_empleado;
        $presupuesto = $this->input->post("pres");
        $descripcion = $this->input->post("desc");
        $justificacion = $this->input->post("jus");
        $nombreC = $this->input->post("nombreC");
        $numeroC = $this->input->post("numeroC");
        $presupuestoInt = intval($presupuesto);

        if ($this->form_validation->run()) {
            $data = array(
                'id_empleado'   => $id_empleado,
                'presupuesto'   => $presupuestoInt,
                'descripcion'   => $descripcion,
                'justificacion' => $justificacion,
                'nombreC'       => $nombreC,
                'numeroC'       => $numeroC
            );

            $obj = $this->Externo_model->enviar($data);

            if ($obj["resultado"]) {
                $this->session->set_flashdata("mensaje_uccess", "Se ha enviado el requerimiento por GEQ");
                redirect('Consulta_externo');
            } else {
                $this->session->set_flashdata("mensaje_error", "Se ha encontrado un error en la conexión");
                redirect('Consulta_externo');
            }
        } else {
            redirect(Inicio);
        }
    }

    public function enviar_fiprotur()
    {
        $this->form_validation->set_rules("pres", "pres", "required");
        $this->form_validation->set_rules("proyecto", "proyecto", "required");
        $this->form_validation->set_rules("reunion", "reunion", "required");
        $this->form_validation->set_rules("desc", "desc", "required");
        $this->form_validation->set_rules("jus", "jus", "required");
        $this->form_validation->set_rules("nombreC", "nombreC", "required");
        $this->form_validation->set_rules("numeroC", "numeroC", "required");

        $id_empleado = $this->session->id_empleado;
        $presupuesto = $this->input->post("pres");
        $proyecto = $this->input->post("proyecto");
        $reunion = $this->input->post("reunion");
        $descripcion = $this->input->post("desc");
        $justificacion = $this->input->post("jus");
        $nombreC = $this->input->post("nombreC");
        $numeroC = $this->input->post("numeroC");
        $presupuestoInt = intval($presupuesto);

        if ($this->form_validation->run()) {
            $data = array(
                'id_empleado'   => $id_empleado,
                'presupuesto'   => $presupuestoInt,
                'proyecto'      => $proyecto,
                'reunion'       => $reunion,
                'descripcion'   => $descripcion,
                'justificacion' => $justificacion,
                'nombreC'       => $nombreC,
                'numeroC'       => $numeroC
            );

            $obj = $this->Externo_model->enviarFiprotur($data);

            if ($obj["resultado"]) {
                $this->session->set_flashdata("mensaje_uccess", "Se ha enviado el requerimiento por GEQ");
                redirect('Consulta_externo');
            } else {
                $this->session->set_flashdata("mensaje_error", "Se ha encontrado un error en la conexión");
                redirect('Consulta_externo');
            }
        } else {
            redirect(Inicio);
        }
    }

    public function cargar_proyectos()
    {
        $obj = $this->Externo_model->cargarProyectos();

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }
}
