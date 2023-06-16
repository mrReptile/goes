<?php

defined('BASEPATH') or exit('No direct access script allowed');

class Usuarios_admin extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Usuarios_model');

        if (!$this->session->userdata('sesion_activa')) {
            redirect('login');
        }

        if ($this->session->userdata('tipo') != 1) {
            redirect($this->session->url);
        }
    }

    public function cargar_usuarios()
    {
        $obj = $this->Usuarios_model->cargarUsuarios();
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function detalle_usuario()
    {
        $id_usuario = $this->input->post("id_usuario", true);

        $obj = $this->Usuarios_model->detalleUsuario($id_usuario);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }
    
    public function cargar_direcciones()
    {
        $obj = $this->Usuarios_model->cargarDirecciones();

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function cargar_dptos()
    {
        $idDireccion = $this->input->post("idDireccion", true);
        $obj = $this->Usuarios_model->cargarDptos($idDireccion);

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

}
