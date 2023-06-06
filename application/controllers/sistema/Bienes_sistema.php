<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Bienes_sistema extends CI_Controller
{

    function __construct()
    {
        parent::__construct();

        $this->load->model('Bienes_model');
        $this->load->library('form_validation');

        if (!$this->session->userdata('sesion_activa')) {
            redirect('login');
        }
        if ($this->session->tipo != 3) {
            redirect($this->session->url);
        }
    }

    public function index()
    {
        $this->load->view('sistema/bienes_sistema_view');
    }

    public function cargar_datos()
    {
        $fetch = $this->Bienes_model->makeDatatable();

        $data = array();
        foreach ($fetch as $row) {
            $sub_array = array();
            $sub_array[] = $row->etiqueta;
            $sub_array[] = $row->descripcion;
            $sub_array[] = $row->serie;
            $sub_array[] = $row->fabricante;
            $sub_array[] = $row->modelo;
            $sub_array[] = $row->comentarios;
            $sub_array[] = '<button class="btn btn-info" data-toggle="modal" data-target="#detalle" onclick="ver_detalles(' . $row->id_bien . ')"><i class="fa fa-eye"></i></button>';
            $sub_array[] = '<button class="btn btn-warning" data-toggle="modal" data-target="#editar" onclick="editar(' . $row->id_bien . ')"><i class="fa fa-edit"></i></button>';
            $sub_array[] = '<button class="btn btn-success" onclick="agregar_carrito(' . $row->id_bien . "," . $row->etiqueta . ", " . $row->idEmpleado . ", " . '\'' . $row->descripcion . '\')"><i class="fa fa-plus"></i></button>';

            $data[] = $sub_array;
        }

        $output = array(
            "draw" => intval($_POST["draw"]),
            "recordsTotal" => $this->Bienes_model->getAllData(),
            "recordsFiltered" => $this->Bienes_model->getFilteredData(),
            "data" => $data
        );

        echo json_encode($output);
    }

    public function ver_detalles()
    {
        $id_bien = $this->input->post('id_bien');
        $obj = $this->Bienes_model->verDetalles($id_bien);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function bienes_empleado()
    {
        $idEmpleado = $this->input->post('idEmpleado');

        $obj = $this->Bienes_model->bienesEmpleado($idEmpleado);

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function historial_resguardo()
    {
        $this->load->view('sistema/historial_resguardo_view');
    }

    public function cargar_historial()
    {
        $obj = $this->Bienes_model->cargarHistorial();

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function carrito_bienes()
    {
        $this->load->view('sistema/transferir_sistema_view.php');
    }

    public function agregar_carrito()
    {
        $id_bien = $this->input->post("id_bien", true);
        $etiqueta = $this->input->post("etiqueta", true);
        $idEmpleado = $this->input->post("idEmpleado", true);
        $descripcion = $this->input->post("descripcion", true);

        $this->form_validation->set_rules("id_bien", "id_bien", "required|numeric");

        if ($this->form_validation->run()) {
            $carrito_bienes = $this->session->userdata('carrito_bienes');

            if(empty($_SESSION["empleado_select"])){
                $this->session->set_userdata("empleado_select", $idEmpleado);
            }

            if($_SESSION["empleado_select"] === $idEmpleado){

                $carrito_bienes[$id_bien] = array(
                    'id_bien'     => $id_bien,
                    'etiqueta'    => $etiqueta,
                    'idEmpleado'  => $idEmpleado,
                    'descripcion' => $descripcion
                );
    
                $this->session->set_userdata('carrito_bienes', $carrito_bienes);
    
                $obj["datos"] = $carrito_bienes;
                $obj["resultado"] = true;
                $obj["mensaje"] = "Se ha agregado el bien";

            }
            else{
                $obj["resultado"] = false;
                $obj["mensaje"] = "Los bienes deben corresponder al mismo resguardante";
            }

        }
        else {
            $obj["resultado"] = false;
            $obj["mensaje"] = "Error al agregar el bien";
        }

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function cargar_carrito()
    {
        if ($this->session->carrito_bienes) {
            $obj = $this->session->carrito_bienes;

            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode($obj));
        }
    }

    public function eliminar_bien()
    {
        $id_bien = $this->input->post("id_bien", true);

        unset($_SESSION['carrito_bienes'][$id_bien]);
        
        if(empty($_SESSION["carrito_bienes"]) && !empty($_SESSION["nuevo_resguardo"]))
            unset($_SESSION['nuevo_resguardo']);

        if(empty($_SESSION["carrito_bienes"]) && !empty($_SESSION["empleado_select"])){
            unset($_SESSION["empleado_select"]);
        }
    }

    public function eliminar_carrito()
    {
        unset($_SESSION['carrito_bienes']);
        unset($_SESSION['empleado_select']);

        if(!empty($_SESSION["nuevo_resguardo"])){
            unset($_SESSION['nuevo_resguardo']);
        }
    }

    public function agregar_empleado()
    {
        $idEmpleado = $this->input->post('idEmpleado', true);
        $numEmp = $this->input->post('numEmp', true);
        $nombre = $this->input->post('nombre', true);

        $this->form_validation->set_rules('idEmpleado', 'idEmpleado', 'required|numeric');

        if ($this->form_validation->run()) {

            //se guarda en un index de 0, para que se pueda remplazar 
            //de esta forma solo se selecciona un empleado
            $nuevo_resguardo[0] = array(
                'idEmpleado' => $idEmpleado,
                'numEmp'     => $numEmp,
                'nombre'     => $nombre
            );

            $this->session->set_userdata('nuevo_resguardo', $nuevo_resguardo);
            $obj["mensaje"] = "Se ha agregado un empleado";
            $obj["resultado"] = true;
        } else {
            $obj["resultado"] = false;
            $obj["mensaje"] = "Ha ocurrido un error";
        }

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function cargar_empleado()
    {
        if ($this->session->nuevo_resguardo) {
            $obj = $this->session->nuevo_resguardo;

            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode($obj));
        }
    }

    public function eliminar_empleado()
    {
        if ($this->session->nuevo_resguardo) {
            unset($_SESSION["nuevo_resguardo"]);
        }
    }

    public function transferir_bienes()
    {
        $obs = $this->input->post('observaciones', true);

        if (isset($_SESSION["carrito_bienes"]) && isset($_SESSION["nuevo_resguardo"])) {

            if (!isset($obs) || trim($obs) == '') {
                $obs = "Sin observaciones";
            }

            $obj = $this->Bienes_model->transferirBienes($obs, $_SESSION["nuevo_resguardo"], $_SESSION["carrito_bienes"]);

            if ($obj["result"]){
                $this->session->set_flashdata("mensaje_success", $obj["mensaje"]);
                unset($_SESSION["carrito_bienes"]);
                unset($_SESSION["nuevo_resguardo"]);
                unset($_SESSION["empleado_select"]);
            }
            else
                $this->session->set_flashdata("mensaje_error", $obj["mensaje"]);

        } else {
            $this->session->set_flashdata("mensaje_error", "Error en el formulario, se debe seleccionar un resguardo nuevo");
        }

        redirect('sistema/bienes_sistema/carrito_bienes');
    }

    public function cambio_resguardo()
    {
        $this->load->view('sistema/cambio_sistema_view');
    }

    public function agregar_empleado_completo()
    {
        $idEmpleado = $this->input->post('idEmpleado', true);
        $numEmp = $this->input->post('numEmp', true);
        $nombre = $this->input->post('nombre', true);

        $this->form_validation->set_rules('idEmpleado', 'idEmpleado', 'required|numeric');

        if ($this->form_validation->run()) {

            //se guarda en un index de 0, para que se pueda remplazar 
            //de esta forma solo se selecciona un empleado
            $nuevo_resguardo_completo[0] = array(
                'idEmpleado' => $idEmpleado,
                'numEmp'     => $numEmp,
                'nombre'     => $nombre
            );

            $this->session->set_userdata('nuevo_resguardo_completo', $nuevo_resguardo_completo);
            $obj["mensaje"] = "Se ha agregado un empleado";
            $obj["resultado"] = true;
        } else {
            $obj["resultado"] = false;
            $obj["mensaje"] = "Ha ocurrido un error";
        }

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }
    
    public function cargar_empleado_completo()
    {
        if ($this->session->nuevo_resguardo_completo){
            $obj = $this->session->nuevo_resguardo_completo;

            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode($obj));
        }
    }

    public function eliminar_empleado_completo()
    {
        if ($this->session->nuevo_resguardo_completo) {
            unset($_SESSION["nuevo_resguardo_completo"]);
        }
    }

    public function detalle_historial(){
        $id_historial = $this->input->post("id_historial");
        $obj = $this->Bienes_model->detalleHistorial($id_historial);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function detalle_pdf($id_historial = null){
        if($id_historial || is_numeric($id_historial)){
            $obj = $this->Bienes_model->detallePdf($id_historial);

            if($obj["resultado"]){
                $data["obj"] = $obj["datos"];
                $this->load->view("plantillas/pdf_historial_view", $data);
            }
            else{
                redirect("Errors");
            }
        }
        else{
            redirect("Errors");
        }
    }

    public function transferir_bienes_completo(){
        $obs = $this->input->post("observaciones", true);
        $empleado_anterior = $this->input->post("empleado_anterior", true);
        
        $this->form_validation->set_rules("empleado_anterior", "empleado_anterior", "required|numeric");

        if($this->form_validation->run() && isset($_SESSION["nuevo_resguardo_completo"])){

            if(!isset($obs) || trim($obs) == '')
                $obs = "Sin observaciones";

            $obj = $this->Bienes_model->transferirBienesCompletos($_SESSION["nuevo_resguardo_completo"], $empleado_anterior, $obs);
            
            if($obj["result"]){
                $this->session->set_flashdata("mensaje_success", "Se ha cambiado el resguardo");
                unset($_SESSION["nuevo_resguardo_completo"]);
            }
            else{
                $this->session->set_flashdata("mensaje_error", $obj["mensaje"]);
                unset($_SESSION["nuevo_resguardo_completo"]);
            }
        }
        else{
            $this->session->set_flashdata("mensaje_error", "Error, no se ha seleccionado un nuevo resguardo");
            unset($_SESSION["nuevo_resguardo_completo"]);
        }

        redirect('sistema/bienes_sistema/historial_resguardo');
    }

    public function pdf_bienes($idEmpleado = null){
        if($idEmpleado || is_numeric($idEmpleado)){
            $obj = $this->Bienes_model->bienesPdf($idEmpleado);

            if($obj["result"]){
                $data["obj"] = $obj["data"];
                
                $this->load->view("plantillas/pdf_bienes", $data);
            }
            else{
                redirect('Errors');
            }
        }
        else{
            redirect('Errors');
        }
    }
    
}
