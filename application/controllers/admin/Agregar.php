<?php
defined('BASEPATH') OR exit('No direct scripts access allowed');

class Agregar extends MY_Controller{

    function __construct(){
        parent::__construct();

        $this->load->model("Inventario_model");
        $this->load->library("form_validation");

        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }
        if($this->session->tipo != 1){
			redirect($this->session->url);
		}
    } 

    public function index()
    {
        $this->load->view('admin/agregar_view');
    }

    public function alta_producto(){

        $this->form_validation->set_rules('num_orden', 'Num_orden', 'required');
        $this->form_validation->set_rules('clave', 'Clave', 'required');
        $this->form_validation->set_rules('desc', 'Desc', 'required');
        $this->form_validation->set_rules('categoria', 'Categoria', 'required');
        $this->form_validation->set_rules('tipo_unidad', 'Unidad', 'required');
        $this->form_validation->set_rules('cantidad', 'Cantidad', 'required|numeric');
		$this->form_validation->set_rules("token", "token", "required");

		$token = $this->input->post("token");
        $num_orden = $this->input->post('num_orden', true);
        $clave = $this->input->post('clave', true);
        $desc = $this->input->post('desc', true);
        $categoria = $this->input->post('categoria', true);
        $tipo_unidad = $this->input->post('tipo_unidad', true);
        $cantidad = $this->input->post('cantidad', true);

        if($this->form_validation->run() && $token === $_SESSION["token"]){

            $data = array(
                'num_orden' => $num_orden, 
                'clave' => $clave,
                'desc' => $desc,
                'categoria' => $categoria,
                'tipo_unidad' => $tipo_unidad,
                'cantidad' => $cantidad
            );

            $obj = $this->Inventario_model->altaProducto($data);

            if($obj["resultado"]){
                $this->session->set_flashdata('mensaje_success', $obj["mensaje"]);
            }
            else{
                $this->session->set_flashdata('mensaje_error', $obj["mensaje"]);
            }

        }
        else{
            $this->session->set_flashdata('mensaje_error', 'Error, se debe de llenar el formulario completo');
        }

        redirect('admin/inventario_admin');
    }

    public function cargar_cat(){
        $obj = $this->Inventario_model->cargarCat();

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

}