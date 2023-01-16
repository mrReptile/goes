<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Requerimiento_Externo extends CI_Controller{

    function __construct(){
        parent::__construct();
        
        $this->load->library('form_validation');
        
        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }
        if($this->session->tipo != 2){
            redirect($this->session->url);
        }
    }

    public function index(){
        $this->load->view('requerimiento_externo_view');
    }

}