<?php
defined('BASEPATH') OR exit('No direct scripts access allowed');

class Agregar extends CI_Controller{

    function __construct(){
        parent::__construct();

        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }
        if($this->session->tipo != 1){
			redirect($this->session->url);
		}
    }

    public function index()
    {
        $this->load->view('admin/agregar_view');
    }

}