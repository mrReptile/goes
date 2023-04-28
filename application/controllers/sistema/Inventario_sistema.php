<?php

defined('BASEPATH') OR exit ('No direct script access allowed');

class Inventario_sistema extends CI_Controller{

    function __construct()
    {
        parent::__construct();

        $this->load->model('Inventario_model');
        
        //las siguiente libreria se carga para la validacion del formulario
        $this->load->library('form_validation');

        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }

        if($this->session->userdata('tipo') != 3){
            redirect($this->session->url);
        }
    }

    public function index()
    {
        $this->load->view("sistema/inventario_sistema_view");
    }
    
    public function cargar_datos()
    {
        $obj = $this->Inventario_model->cargarDatos();
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function detalle_producto(){
        $id_producto = $this->input->post("id_producto", true);
        
        $obj = $this->Inventario_model->detalleProducto($id_producto);
        $this->output->set_content_type('application/json');
        $this->output->set_output( json_encode($obj) );
    }

    public function cargar_cat(){
        $obj = $this->Inventario_model->cargarCat();
        $this->output->set_content_type('application/json');
        $this->output->set_output( json_encode($obj) );
    }

    public function modificar_producto(){

        //se establecen las reglas sobre el formulario 
        $this->form_validation->set_rules('btn', 'Btn', 'required');
        $this->form_validation->set_rules('clave_modal', 'Clave', 'required');
        $this->form_validation->set_rules('categoria_modal', 'Categoria', 'required');
        $this->form_validation->set_rules('desc_modal', 'Desc', 'required');
        $this->form_validation->set_rules('unidad_modal', 'Unidad', 'required');
        $this->form_validation->set_rules('saldo_modal', 'Saldo', 'required|numeric');
		$this->form_validation->set_rules("token", "token", "required");

        //se obtienen los datos del formulario
		$token = $this->input->post("token", true);
        $id_producto = $this->input->post("btn", true);
        $clave = $this->input->post("clave_modal", true);
        $categoria = $this->input->post("categoria_modal", true);
        $descripcion = $this->input->post("desc_modal", true);
        $unidad = $this->input->post("unidad_modal", true);
        $saldo = $this->input->post("saldo_modal", true);

        if($this->form_validation->run() && $token === $_SESSION["token"]){

            $data = array(
                'id_prod'     => $id_producto,
                'clave'       => $clave,
                'descripcion' => $descripcion,
                'unidad'      => $unidad,
                'saldo'       => $saldo,
                'categoria'   => $categoria,
            );
    
            $obj = $this->Inventario_model->modificarProducto($data);
            
            if( !$obj["resultado"] ){
                $this->session->set_flashdata("mensaje_error", $obj["mensaje"]);
            }
            else{
                $this->session->set_flashdata("mensaje_success", $obj["mensaje"] . " con clave: " . $clave);
            }
        }
        else{
            $this->session->set_flashdata("mensaje_error", "Error en el formulario, debe de completar todos los campos");
        }
        
        redirect('sistema/inventario_sistema');
    }

    public function baja_producto(){
        $id_prod = $this->input->post("btn_baja", true);

        $obj = $this->Inventario_model->bajaProducto($id_prod);
        
        if($obj["resultado"]){
            $this->session->set_flashdata("mensaje_success", $obj["mensaje"]);
        }
        else{
            $this->session->set_flashdata("mensaje_error", $obj["mensaje"]);
        }

        redirect('sistema/inventario_sistema');
    }


}