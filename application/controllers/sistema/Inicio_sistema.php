<?php

defined('BASEPATH') OR exit ('No direct script access allowed');

class Inicio_sistema extends CI_Controller{

    function __construct()
    {
        parent::__construct();
        
        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }

        if($this->session->userdata('tipo') != 3){
            redirect($this->session->url);
        }

    }

    public function index(){
        $this->load->view('sistema/inicio_sistema_view');
    }
	
	public function ayuda(){
		$this->load->view('sistema/ayuda_sistema');
	}

    public function info(){
        $this->load->view('sistema/info');
    }

}