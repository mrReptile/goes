<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Login_model');
        if ($this->session->userdata('sesion_activa')) {
            redirect($this->session->url);
        }
    }

    public function index()
    {
        $this->load->view('login_view');
    }

    public function iniciar_sesion()
    {
        $correo = $this->input->post("correo", true);
        $contrasenia = $this->input->post("contrasenia", true);

        $iniciar_sesion = $this->Login_model->iniciarSesion($correo, $contrasenia);

        if ($iniciar_sesion["login"]) {
            $this->session->set_userdata('id_empleado', $iniciar_sesion["idEmpleado"]);
            $this->session->set_userdata('NumEmp', $iniciar_sesion["NumEmp"]);
            $this->session->set_userdata('Nombre', $iniciar_sesion["Nombre"]);
            $this->session->set_userdata('Apaterno', $iniciar_sesion["Apaterno"]);
            $this->session->set_userdata('Amaterno', $iniciar_sesion["Amaterno"]);
            $this->session->set_userdata('tipo', $iniciar_sesion["tipo"]);
            $this->session->set_userdata('foto', $iniciar_sesion["foto"]);
            $this->session->set_userdata('dir_nombre', $iniciar_sesion["dir_nombre"]);
            $this->session->set_userdata('dir_clave', $iniciar_sesion["dir_clave"]);
            $this->session->set_userdata('idArea', $iniciar_sesion["idArea"]);
            $this->session->set_userdata('sesion_activa', true);

            if( $iniciar_sesion["tipo"] == 1 ){
                $this->session->set_userdata('url', 'admin/inicio_admin');
                redirect($this->session->url);
            }
            else if( $iniciar_sesion["tipo"] == 2 ){
                $this->session->set_userdata('url', 'consulta_externo');
                redirect($this->session->url);
            }
            else if( $iniciar_sesion["tipo"] == 3 ){
                $this->session->set_userdata('url', 'sistema/inicio_sistema');
                redirect($this->session->url);
            }

        } else {
            $this->session->set_flashdata('mensaje', $iniciar_sesion["mensaje"]);
            redirect("login");
        }
    }


}
