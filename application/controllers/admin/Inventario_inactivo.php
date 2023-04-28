<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventario_inactivo extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Inventario_model');
        $this->load->library('form_validation');
        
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
        $obj = $this->Inventario_model->cargarInactivos();
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function detalle_producto(){
        $id_producto = $this->input->post("id_producto", true);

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

        //reglas de validación del formato
        $this->form_validation->set_rules("btn", "Btn", "required");
        $this->form_validation->set_rules("clave_modal", "Clave", "required");
        $this->form_validation->set_rules("categoria_modal", "Categoria", "required");
        $this->form_validation->set_rules("desc_modal", "desc_modal", "required");
        $this->form_validation->set_rules("unidad_modal", "Unidad", "required");
        $this->form_validation->set_rules("saldo_modal", "saldo_modal", "required|numeric");
		$this->form_validation->set_rules("token", "token", "required");

		$token = $this->input->post("token");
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
                $this->session->set_flashdata("mensaje_success", $obj["mensaje"]);
            }

        }
        else{
            $this->session->set_userdata("mensaje_error", "Error en el formulario, revise los datos que ingreso");
        }
        


        redirect('admin/inventario_inactivo');
    }

    public function activar_producto(){
        $id_prod = $this->input->post("btn_activar", true);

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