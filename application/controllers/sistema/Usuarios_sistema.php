<?php

defined('BASEPATH') OR exit ('No direct access script allowed');

class Usuarios_sistema extends CI_Controller{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Usuarios_model');
        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }

        if($this->session->userdata('tipo') != 3){
            redirect($this->session->url);
        }
    }

    public function index(){
        $this->load->view('sistema/usuarios_view');
    }

    public function cargar_usuarios(){
        $obj = $this->Usuarios_model->cargarUsuarios();
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function detalle_usuario(){
        $id_usuario = $this->input->post("id_usuario");

        $obj = $this->Usuarios_model->detalleUsuario($id_usuario);

        $this->output->set_content_type('application/json');
        $this->output->set_output( json_encode($obj) );

    }

    public function cargar_direcciones(){
        $obj = $this->Usuarios_model->cargarDirecciones();

        $this->output->set_content_type("application/json");
        $this->output->set_output( json_encode($obj) );
    }

    public function cargar_dependencias(){
        $obj = $this->Usuarios_model->cargarDependencias();

        $this->output->set_content_type("application/json");
        $this->output->set_output( json_encode($obj) );
    }

}