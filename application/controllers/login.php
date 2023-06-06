<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
		$this->load->library('form_validation');
        $this->load->model('Login_model');
        if ($this->session->userdata('sesion_activa')) {
            redirect($this->session->url);
        }
    }

    public function index()
    {
        $this->load->view('login_view');
        //$this->load->view('infophp');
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
            $this->session->set_userdata('de_nombre', $iniciar_sesion["de_nombre"]);
            $this->session->set_userdata('de_clave', $iniciar_sesion["de_clave"]);
            $this->session->set_userdata('idArea', $iniciar_sesion["idArea"]);
			$this->session->set_userdata('Nuevo', $iniciar_sesion["Nuevo"]);
            $this->session->set_userdata('sesion_activa', true);
			$this->session->set_userdata('token', bin2hex(random_bytes(32)));
			
			if($_SESSION["Nuevo"] == 1){
				//se cierra la sesion para volver a entrar al login y despues 
				//llama a la funcion de cambiar password
				$this->session->set_userdata('sesion_activa', false);
				$this->session->set_userdata('url', 'login/cambiar_password');
				
				redirect($this->session->url);
			}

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
	
	public function cambiar_password(){ 
		$this->session->set_flashdata('mensaje_info', 'mensaje');
		if( isset($_SESSION['id_empleado']) && !$_SESSION['sesion_activa']){
			$this->load->view('cambiar_password_view');
			
		}
		else{
			redirect('login');
		}	
	}
	
	public function nuevo_password(){
		
		$this->form_validation->set_rules("password", "password", "required");
		$this->form_validation->set_rules("token", "token", "required");
		
		$password = $this->input->post('password', true);
		$token = $this->input->post("token", true);
		$enc = password_hash($password, PASSWORD_DEFAULT);
		
		if($this->form_validation->run() && $token === $_SESSION["token"]){
			$obj = $this->Login_model->nuevoPassword($enc, $_SESSION["id_empleado"]);
			
			if($obj["resultado"]){
				$this->session->set_flashdata('mensaje_success', $obj["mensaje"]);
			
				redirect('logout');
			}		
			else{
				$this->session->set_flashdata('mensaje', $obj["mensaje"]);
				redirect('login/cambiar_password');
			}
		}
		else{
			$this->session->set_flashdata('mensaje', 'Error en el formulario');
			redirect('login/cambiar_password');
		}
		
	}


}
