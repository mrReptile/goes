<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Orden_compra extends CI_Controller
{

    function __construct()
    {
        parent::__construct();

        $this->load->model("orden_compra_model");
        $this->load->library("form_validation");

        if (!$this->session->userdata('sesion_activa')) {
            redirect('login');
        }
        if ($this->session->userdata('tipo') != 3) {
            redirect($this->session->url);
        }
    }

    public function index()
    {
        $this->load->view("sistema/orden_compra_view");
    }

    public function ordenes(){
        $this->load->view("sistema/ordenes_view");
    }

    public function cargar_ordenes(){
        $obj = $this->orden_compra_model->cargarOrdenes();

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));

        return $obj;
    }

    public function agregar_producto()
    {
        $id_producto = $this->input->post("id_producto", true);
        $clave = $this->input->post("clave", true);
        $desc = $this->input->post("desc", true);
        $cantidad = $this->input->post("cantidad", true);

        $this->form_validation->set_rules("cantidad", "cantidad", "required|numeric");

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

            $this->output->set_content_type("application/json");
            $this->output->set_output(json_encode($obj));
            
        } 
        
    }

    public function eliminar_producto()
    {
        $id_producto = $this->input->post("id_producto", true);

        unset($_SESSION['cart_products'][$id_producto]);
    }

    public function cargar_orden_actual()
    {

        if ($this->session->cart_products) {
            $obj = $this->session->cart_products;

            $this->output->set_content_type("application/json");
            $this->output->set_output(json_encode($obj));
        }
    }

    public function guardar_orden(){

        $this->form_validation->set_rules('num_orden', 'Num_orden', 'required|numeric');
		$this->form_validation->set_rules("token", "token", "required");

		$token = $this->input->post("token", true);
        $num_orden = $this->input->post("num_orden", true);

        if($this->form_validation->run() && $token === $_SESSION["token"]){

            $obj = $this->orden_compra_model->guardarOrden($num_orden, $_SESSION["cart_products"]);

            if( $obj["resultado"] ){
                $this->session->set_flashdata("mensaje_success", $obj["mensaje"]);
                unset($_SESSION["cart_products"]);
            }
            else{
                $this->session->set_flashdata("mensaje_error", $obj["mensaje"]);
            }

        }
        else{
            $this->session->set_flashdata("mensaje_error", "Existe un error en el formulario, favor de revisar los datos");
        }

        redirect('sistema/orden_compra');
    }

    public function ver_detalle(){
        $num_orden = $this->input->post("num_orden", true);

        $obj = $this->orden_compra_model->verDetalle($num_orden);

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));

        return $obj;
    }
}
