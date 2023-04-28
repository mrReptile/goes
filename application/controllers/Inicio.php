<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inicio extends CI_Controller {

	function __construct(){
		parent::__construct();
		if(!$this->session->userdata('sesion_activa')){
			redirect('login');
		}
		if($this->session->tipo != 2){
			redirect($this->session->url);
		}
	}

	public function index()
	{
			$this->load->view('inicio_view.php');
	}
	
	public function ayuda(){
			$this->load->view('ayuda_view');
	}
	
}
