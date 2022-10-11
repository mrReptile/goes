<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Orden_compra extends CI_Controller
{

    function __construct()
    {
        parent::__construct();

        $this->load->model("orden_compra_model");
        $this->load->library("form_validation");
    }

    public function index()
    {
        $this->load->view("admin/orden_compra_view");
    }

    public function agregar_producto()
    {
        $id_producto = $this->input->post("id_producto");
        $clave = $this->input->post("clave");
        $desc = $this->input->post("desc");
        $cantidad = $this->input->post("cantidad");

        $this->form_validation->set_rules("cantidad", "cantidad", "required|numeric");

        if($this->form_validation->run()){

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

        // And put it back into the session
        $this->session->set_userdata('cart_products', $cart_products);

        $obj["datos"] = $cart_products;

        $this->output->set_content_type( "application/json" );
        $this->output->set_output(json_encode($obj));
        $this->session->set_flashdata("mensaje_success", "Se ha agregado el producto");

        return $obj;

        }
        else{
            $this->session->set_flashdata("mensaje_error", "Error: revise los datos del formulario");
        }


    }

    public function eliminar_producto(){
        $id_producto = $this->input->post("id_producto");

        unset($_SESSION['cart_products'][$id_producto]);
    }

    public function cargar_orden(){

        if( $this->session->cart_products ){
            $obj = $this->session->cart_products;

            $this->output->set_content_type( "application/json" );
            $this->output->set_output(json_encode($obj));
        }

    }
}
