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
        $this->form_validation->set_rules("jus", "jus", "required");
        $this->form_validation->set_rules("nombreC", "nombreC", "required");
        $this->form_validation->set_rules("numeroC", "numeroC", "required");
        $this->form_validation->set_rules("area", "area", "required|numeric");

        $id_empleado = $this->session->id_empleado;
        $presupuesto = $this->input->post("pres");
        $justificacion = $this->input->post("jus");
        $nombreC = $this->input->post("nombreC");
        $numeroC = $this->input->post("numeroC");
        $presupuestoInt = intval($presupuesto);
        $area = $this->input->post("area");

        if ($this->form_validation->run()) {
            $data = array(
                'id_empleado'   => $id_empleado,
                'presupuesto'   => $presupuestoInt,
                'justificacion' => $justificacion,
                'nombreC'       => $nombreC,
                'numeroC'       => $numeroC,
                'area'          => $area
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

    public function cargar_proyectos(){
        $obj = $this->Externo_model->cargarProyectos();

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function cargar_areas(){
        $obj = $this->Externo_model->cargarAreas();

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function agregar_descripcion_geq(){
        $this->form_validation->set_rules("desc", "desc", "required");
        $descripcion = $this->input->post("desc");

        if ($this->form_validation->run()) {

            // Con la siguiente linea se guarda todo los que ya se hayan 
            // - guardado en el mismo, y la variable a la cual se le va a guardar
            $geq_desc = $this->session->userdata('geq_desc');

            // Se agrega el nuevo item de acuerdo al item
            $geq_desc[$id_producto] = array(
                'id_producto' => $id_producto,
                'clave' => $clave,
                'desc' => $desc,
                'cantidad' => $cantidad
            );

            // se regresan los valores a la sesion
            $this->session->set_userdata('geq_desc', $geq_desc);

            $obj["datos"] = $cart_products;
            $obj["resultado"] = true;
            $this->session->set_flashdata("mensaje_success", "Se ha agregado el producto");
            
        }
        else {
            $obj["resultado"] = false;
            $this->session->set_flashdata("mensaje_error", "No se ha podido agregar el producto");
        } 
        
        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));

        redirect('inicio');
        return $obj;
    }
}
