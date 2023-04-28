<?php

defined('BASEPATH') OR exit ('No direct script access allowed');

class Inicio_admin extends CI_Controller {

    function __construct()
    {
        parent::__construct();
        $this->load->library('encryption');
        if(!$this->session->userdata('sesion_activa')){
			redirect('login');
		}
		if($this->session->tipo != 1){
			redirect($this->session->url);
		}
        
    }

    public function index(){
        $this->load->view('admin/admin_inicio_view');
    }
	
	public function ayuda(){
		$this->load->view('admin/ayuda_admin');
	}

}