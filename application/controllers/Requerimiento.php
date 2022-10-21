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

    public function ver_req(){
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

    public function cargar_requerimientos(){

        $id_empleado = $this->session->id_empleado; 
        $obj = $this->requerimiento_model->cargarRequerimientos($id_empleado);

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function agregar_producto()
    {
        $id_producto = $this->input->post("id_producto");
        $clave = $this->input->post("clave");
        $desc = $this->input->post("desc");
        $cantidad = $this->input->post("cantidad");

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

    public function guardar()
    {
        $this->form_validation->set_rules('obs', 'Obs', 'required');
        
        $obs = $this->input->post('obs');
        
        if($this->form_validation->run()){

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
            $this->session->set_flashdata("mensaje_error", "Existe un error en el formulario");
        }

        redirect('requerimiento');
    }

    public function eliminar_producto()
    {
        $id_producto = $this->input->post("id_producto");

        unset($_SESSION['cart_products'][$id_producto]);
    }

    public function eliminar_requerimiento(){
        unset($_SESSION['cart_products']);
    }

}