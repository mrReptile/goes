<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Orden_compra extends CI_Controller{

    function __construct()
    {
        parent::__construct();

        $this->load->model("orden_compra_model");
    }

    public function index(){
        $this->load->view("admin/orden_compra_view");
    }

}