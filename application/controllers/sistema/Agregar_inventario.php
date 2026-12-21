<?php
defined('BASEPATH') or exit('NO direct access script allowed');

class Agregar_inventario extends MY_Controller{

    function __construct()
    {
        parent::__construct();

        $this->load->model("Inventario_model");

        //se carga la libreria para la validación del formulario
        $this->load->library('form_validation');

        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }
        if($this->session->userdata('tipo') != 3 ){
            redirect($this->session->url);
        }

    }

    public function index(){
        $this->load->view("sistema/agregar_inventario_view");
    }

    public function alta_producto(){

        //con las siguientes reglas se ayuda a que los campos sean requeridos antes de enviarse
        //para mayor documentacion sobre esto: https://codeigniter.com/userguide3/libraries/form_validation.html
        $this->form_validation->set_rules('num_orden', 'num_orden', 'required|numeric');
        $this->form_validation->set_rules('clave', 'clave', 'required');
        $this->form_validation->set_rules('desc', 'desc', 'required');
        $this->form_validation->set_rules('categoria', 'categoria', 'required');
        $this->form_validation->set_rules('tipo_unidad', 'tipo_unidad', 'required');
        $this->form_validation->set_rules('cantidad', 'cantidad', 'required|numeric');
		$this->form_validation->set_rules("token", "token", "required");

		$token = $this->input->post("token", true);
        $num_orden = $this->input->post("num_orden", true);
        $clave = $this->input->post("clave", true);
        $desc = $this->input->post("desc", true);
        $categoria = $this->input->post("categoria", true);
        $tipo_unidad = $this->input->post("tipo_unidad", true);
        $cantidad = $this->input->post("cantidad", true);

        //ahora se valida las reglas que se han escrito arriba se ejercen
        //de lo contrario mostra el mensaje de que hay un error en el formulario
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
                $this->session->set_flashdata("mensaje_alta_correcto", $obj["mensaje"]);
            }else{
                $this->session->set_flashdata("mensaje_alta_error", $obj["mensaje"]);
            }

        }
        else{

            $this->session->set_flashdata("mensaje_alta_error", "Error en el formulario, faavor de llenar todos los campos");
        }

        redirect("sistema/agregar_inventario");
    }

    public function cargar_cat(){
        $obj = $this->Inventario_model->cargarCat();

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

}