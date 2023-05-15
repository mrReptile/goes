<?php

defined('BASEPATH') OR exit ('No direct script access allowed');

class Bienes_sistema extends CI_Controller{

    function __construct()
    {
        parent::__construct();

        $this->load->model('Bienes_model');
        $this->load->library('form_validation');

        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }
        if($this->session->tipo != 3){
			redirect($this->session->url);
		}
    }

    public function index(){
        $this->load->view('sistema/bienes_sistema_view');
    }

    public function cargar_datos(){
        $fetch = $this->Bienes_model->makeDatatable();

        $data = array();
        foreach($fetch as $row){
            $sub_array = array();
            $sub_array[] = $row->etiqueta;
            $sub_array[] = $row->descripcion;
            $sub_array[] = $row->serie;
            $sub_array[] = $row->fabricante;
            $sub_array[] = $row->modelo;
            $sub_array[] = $row->comentarios;
            $sub_array[] = '<button class="btn btn-info" data-toggle="modal" data-target="#detalle" onclick="ver_detalles('. $row->id_bien .')"><i class="fa fa-eye"></i></button>';
            $sub_array[] = '<button class="btn btn-warning" data-toggle="modal" data-target="#editar" onclick="editar('. $row->id_bien .')"><i class="fa fa-edit"></i></button>';
            $sub_array[] = '<button class="btn btn-primary" data-toggle="modal" data-target="#mover" onclick="resguardo('. $row->id_bien .')"><i class="fa fa-right-left"></i></button>';

            $data[] = $sub_array;
        }

        $output = array(
            "draw" => intval($_POST["draw"]),
            "recordsTotal" => $this->Bienes_model->getAllData(),
            "recordsFiltered" => $this->Bienes_model->getFilteredData(),
            "data" => $data
        );
        
        echo json_encode($output);
    }

    public function ver_detalles(){
        $id_bien = $this->input->post('id_bien');
        $obj = $this->Bienes_model->verDetalles($id_bien);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function cambio_bien(){
        $id_bien = $this->input->post('id_bien');
        $idEmpleado = $this->input->post('idEmpleado');
        $idEmpleado_old = $this->input->post('idEmpleado_old');
        $observaciones = $this->input->post('observaciones');
        
        if(!isset($obs) || trim($obs) == '' ){
            $observaciones = "Sin observaciones";
        }

        $obj = $this->Bienes_model->cambioBien($id_bien, $idEmpleado, $idEmpleado_old, $observaciones);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function cambio_resguardo(){
        $this->load->view('sistema/cambio_sistema_view');
    }

    public function bienes_empleado(){
        $idEmpleado = $this->input->post('idEmpleado');

        $obj = $this->Bienes_model->bienesEmpleado($idEmpleado);

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function historial_resguardo(){
        $this->load->view('sistema/historial_resguardo_view');
    }

    public function cargar_historial(){
        $obj = $this->Bienes_model->cargarHistorial();

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }
}