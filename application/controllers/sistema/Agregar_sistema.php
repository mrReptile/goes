<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Agregar_sistema extends CI_Controller{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Agregar_model');
        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }

        if($this->session->userdata('tipo') != 3){
            redirect($this->session->url);
        }

    }

    public function index(){
        $this->load->view('sistema/agregar_sistema_view');
    }

    public function alta_usuario()
    {
        $imagen = $this->input->post("image_name");
        $noEmpleado = $this->input->post("no_empleado");
        $direccion = $this->input->post("direccion");
        $depto = $this->input->post("depto");
        $nombre = $this->input->post("nombre");
        $apaterno = $this->input->post("apaterno");
        $amaterno = $this->input->post("amaterno");
        $puesto = $this->input->post("puesto");
        $plaza = $this->input->post("plaza");
        $nivel_usuario = $this->input->post("nivel_usuario");
        $correo = $this->input->post("correo");

        if($imagen == "" || $imagen == null){

            $imagen = "no-foto.jpg";

        }
        else{

            $config = array(
                'upload_path' => "./static/assets/images/empleados",
                'allowed_types' => "gif|jpg|png|jpeg",
                'overwrite' => TRUE,
                'max_size' => "2048000",
                'max_height' => "1080",
                'max_width' => "1080"
            );
    
            $this->load->library('upload', $config);
    
            if ($this->upload->do_upload('image_pfp')) {
                //$this->load->view('agregar_sistema_view');
            } else {
                $this->session->set_flashdata("mensaje_alta_error", "la imagen debe ser menor a 2mb y con resolución inferior a 1080 x 1080");
                $this->load->view('sistema/agregar_sistema_view');
            }

        }

        $data = array(
            "numEmp" => $noEmpleado,
            "direccion" => $direccion,
            "nombre" => $nombre,
            "apaterno" => $apaterno,
            "amaterno" => $amaterno,
            "depto" => $depto,
            "puesto" => $puesto,
            "imagen" => $imagen, 
            "plaza" => $plaza,
            "usuario" => $nivel_usuario,
            "correo" => $correo  
        );

        $alta_usuario = $this->Agregar_model->alta_usuario($data);
        
        if($alta_usuario["resultado"]){
            $this->session->set_flashdata("mensaje_alta_correcto", $alta_usuario["mensaje"]);
            redirect('sistema/agregar_sistema_view');
        }
        else{
            $this->session->set_flashdata("mensaje_alta_error", $alta_usuario["mensaje"]);
            redirect('sistema/agrega_sistema_view');
        }
    }

}