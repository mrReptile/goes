<?php
defined('BASEPATH') OR exit('No direct access script allowed');

class Requerimiento extends CI_Controller{
    
    function __construct()
    {
        parent::__construct();

        $this->load->library('form_validation');
        $this->load->model('requerimiento_model');

        if(!$this->session->userdata('sesion_activa')){ 
            redirect('login');
        }
        if($this->session->userdata('tipo')!= 2){
            redirect($this->session->url);
        }
    }

    public function index(){
        $this->load->view('requerimiento_view');
    }

    public function Mis_requerimientos(){
        $this->load->view('requerimientos_proceso_view');
    }

    public function cargar_req_actual()
    {
        if ($this->session->cart_products) {
            $obj = $this->session->cart_products;

            $this->output->set_content_type("application/json");
            $this->output->set_output(json_encode($obj));
        }
    }

    public function cargar_requerimientos()
    {

        $id_empleado = $this->session->id_empleado; 
        $obj = $this->requerimiento_model->cargarRequerimientos($id_empleado);

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function ver_detalle()
    {
        $id_req = $this->input->post('id_req', true);

        $obj = $this->requerimiento_model->verDetalle($id_req);
        
        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function agregar_producto()
    {
        $id_producto = $this->input->post("id_producto", true);
        $clave = $this->input->post("clave", true);
        $desc = $this->input->post("desc", true);
        $cantidad = $this->input->post("cantidad", true);

        $this->form_validation->set_rules("cantidad", "cantidad", "required|numeric|greater_than[0]");

        if ($this->form_validation->run()) {

            // Con la siguiente linea se guarda todo lo que ya hayan 
            // - guardado en el mismo, e la variable a la cual se le va a guardar
            $cart_products = $this->session->userdata('cart_products');

            // Se agrega el nuevo item de acuerdo al item
            $cart_products[$id_producto] = array(
                'id_producto' => $id_producto,
                'clave' => $clave,
                'desc' => $desc,
                'cantidad' => $cantidad
            );

            // se regresan los valores a la sesion
            $this->session->set_userdata('cart_products', $cart_products);

            $obj["datos"] = $cart_products;
            $obj["resultado"] = true;
            $this->session->set_flashdata("mensaje_success", "Se ha agregado el producto");
            
        }
        else {
            $obj["resultado"] = false;
            $this->session->set_flashdata("mensaje_error", "No se ha podido agregar el producto");
        } 
        
        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));

        redirect('inicio');
        return $obj;
    }

    public function guardar()
    {
        $obs = $this->input->post('obs', true);
		$token = $this->input->post("token");
        
        if(isset($_SESSION["cart_products"]) && $token === $_SESSION["token"]){

         
            ( empty(trim($obs)) ) ? $obs = "Ninguna" : $obs = $this->input->post('obs');

            $obj = $this->requerimiento_model->guardar($obs, $_SESSION['id_empleado'], $_SESSION['cart_products']);
            
            if($obj["resultado"]){
                $this->session->set_flashdata("mensaje_success", $obj["mensaje"]);
                unset($_SESSION["cart_products"]);
            }
            else{
                $this->session->set_flashdata("mensaje_error", $obj["mensaje"]);
            }
        }
        else{
            $this->session->set_flashdata("mensaje_error", "Ha ocurrido un error");
        }

        redirect('requerimiento/mis_requerimientos');
    }

    public function eliminar_producto()
    {
        $id_producto = $this->input->post("id_producto", true);

        unset($_SESSION['cart_products'][$id_producto]);
    }

    public function eliminar_requerimiento(){
        unset($_SESSION['cart_products']);
    }

}