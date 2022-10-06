<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventario_inactivo extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Inventario_model');
        
        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }
        if($this->session->userdata('tipo') != 1){
            redirect( $this->session->url );
        }
        
    }

    public function index()
    {
        $this->load->view('admin/inventario_inactivo_view');
    }

    public function cargar_datos()
    {
        $obj = $this->Inventario_model->cargarDatos();
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function detalle_producto(){
        $id_producto = $this->input->post("id_producto");

        $obj = $this->Inventario_model->detalleProducto($id_producto);
      
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));

        
    }

    public function cargar_cat(){
        $obj = $this->Inventario_model->cargarCat();
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function modificar_producto(){

        $id_producto = $this->input->post("btn");
        $clave = $this->input->post("clave_modal");
        $categoria = $this->input->post("categoria_modal");
        $descripcion = $this->input->post("desc_modal");
        $unidad = $this->input->post("unidad_modal");
        $saldo = $this->input->post("saldo_modal");
        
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
            $this->session->set_flashdata("mensaje_success", $obj["mensaje"]);
        }
        redirect('admin/inventario_inactivo');
    }

    public function activar_producto(){
        $id_prod = $this->input->post("btn_activar");

        $obj = $this->Inventario_model->activarProducto($id_prod);

        if($obj["resultado"]){
            $this->session->set_flashdata('mensaje_success', $obj["mensaje"]);
        }
        else{
            $this->session->set_flashdata('mensaje_error', $obj["mensaje"]);
        }

        redirect('admin/Inventario_admin');
    }

}