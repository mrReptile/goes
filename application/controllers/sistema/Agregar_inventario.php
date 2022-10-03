<?php
defined('BASEPATH') or exit('NO direct access script allowed');

class Agregar_inventario extends CI_Controller{

    function __construct()
    {
        parent::__construct();

        $this->load->model("Inventario_model");

        //se carga la libreria para la validación del formulario
        $this->load->library('form_validation');

        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }
        if($this->session->userdata('tipo') != 3 ){
            redirect($this->session->url);
        }

    }

    public function index(){
        $this->load->view("sistema/agregar_inventario_view");
    }

    public function alta_producto(){

        //con las siguientes reglas se ayuda a que los campos sean requeridos antes de enviarse
        $this->form_validation->set_rules('clave', 'clave', 'required');
        $this->form_validation->set_rules('desc', 'desc', 'required');
        $this->form_validation->set_rules('categoria', 'categoria', 'required');
        $this->form_validation->set_rules('tipo_unidad', 'tipo_unidad', 'required');
        $this->form_validation->set_rules('cantidad', 'cantidad', 'required');

        if($this->form_validation->run()){
            
        }
        else{

            $this->session->set_flashdata("mensaje_alta_error", "Error en el formulario");
        }
        redirect("sistema/agregar_inventario");
    }

    public function cargar_cat(){
        $obj = $this->Inventario_model->cargarCat();

        $this->output->set_content_type('applicaton/json');
        $this->output->set_output(json_encode($obj));
    }

}