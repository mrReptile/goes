<?php

defined('BASEPATH') or exit('NO direct script access allowed');

class externo_sistema extends MY_Controller{

    function __construct(){
        parent::__construct();

        $this->load->model('Externo_model');
        $this->load->library('form_validation');

        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }
        if($this->session->tipo != 3){
			redirect($this->session->url);
		}
    }

    public function index(){
        $this->load->view('sistema/geq_sistema_view');
    }

    public function fiprotur(){
        $this->load->view('sistema/fiprotur_sistema_view');
    }

    public function enviar_geq()
    {
        $this->form_validation->set_rules("pres", "pres", "required|numeric");
        $this->form_validation->set_rules("jus", "jus", "required");
        $this->form_validation->set_rules("nombreC", "nombreC", "required");
        $this->form_validation->set_rules("numeroC", "numeroC", "required");
        $this->form_validation->set_rules("area", "area", "required|numeric");
		$this->form_validation->set_rules("token", "token", "required");

		$token = $this->input->post("token", true);
        $id_empleado = $this->session->id_empleado;
        $presupuesto = $this->input->post("pres", true);
        $justificacion = $this->input->post("jus", true);
        $nombreC = $this->input->post("nombreC", true);
        $numeroC = $this->input->post("numeroC", true);
        $presupuestoInt = intval($presupuesto);
        $area = $this->input->post("area", true);
        $file_name = 'NA';
        $estatus = 'RECIBIDO';
        $validacion_archivo = true;

        if ($area == 4)
            $estatus = 'REVISADO';

        $config = array(
            'upload_path' => "./static/documentos",
            'allowed_types' => "doc|docx|xls|xlsx|ppt|pptx|csv|pdf",
            'overwrite' => TRUE,
            'max_size' => "0",
            'file_name' => $_SESSION["NumEmp"] . '_' . time()
        );

        $this->load->library('upload', $config);

        $con_descripciones = !empty($_SESSION["geq_desc"]);
        $token_valido = $token === $_SESSION["token"];
        $formulario_valido = $this->form_validation->run() && $con_descripciones && $token_valido;

        // El archivo solo se guarda si lo demas esta bien
        if ($formulario_valido && isset($_FILES['archivo']) && $_FILES['archivo']['error'] !== 4) {

            if ($this->upload->do_upload('archivo')) {
                $upload_data = $this->upload->data();
                $file_name = $upload_data['file_name'];
            } else {
                $validacion_archivo = false;
            }
        }

        if ($formulario_valido && $validacion_archivo) {
            $data = array(
                'id_empleado'   => $id_empleado,
                'presupuesto'   => $presupuestoInt,
                'justificacion' => $justificacion,
                'estatus'       => $estatus,
                'nombreC'       => $nombreC,
                'numeroC'       => $numeroC,
                'area'          => $area,
                'archivo'       => $file_name
            );

            $obj = $this->Externo_model->enviarGeq($data, $_SESSION["geq_desc"]);

            if ($obj["resultado"]) {
                $this->session->set_flashdata("mensaje_success", "Se ha enviado el requerimiento por GEQ");
                unset($_SESSION["geq_desc"]);
                if ($this->responder_formulario(true, "", "sistema/consulta_externo_sistema")) {
                    return;
                }
                redirect('sistema/consulta_externo_sistema');
            } else {
                if ($this->responder_formulario(false, "Ha ocurrido un error al enviar el requerimiento")) {
                    return;
                }
                $this->session->set_flashdata("mensaje_error", "Ha ocurrido un error al enviar el requerimiento");
                redirect('sistema/consulta_externo_sistema');
            }
        } else {
            $mensaje = "Error en el formulario, favor de llenar los campos con los formatos correctos.";
            $errores = $this->errores_formulario($con_descripciones, $validacion_archivo);
            if ($this->responder_formulario(false, $mensaje, "", $errores)) {
                return;
            }
            $this->session->set_flashdata("mensaje_error", $mensaje);
            redirect('sistema/externo_sistema');
        }
    }

    public function enviar_fiprotur()
    {
        $this->form_validation->set_rules("pres", "pres", "required|numeric");
        $this->form_validation->set_rules("jus", "jus", "required");
        $this->form_validation->set_rules("nombreC", "nombreC", "required");
        $this->form_validation->set_rules("numeroC", "numeroC", "required");
        $this->form_validation->set_rules("reunion", "reunion", "required");
        $this->form_validation->set_rules("proyecto", "proyecto", "required");
        $this->form_validation->set_rules("area", "area", "required|numeric");
		$this->form_validation->set_rules("token", "token", "required");

		$token = $this->input->post("token", true);
        $id_empleado = $this->session->id_empleado;
        $presupuesto = $this->input->post("pres", true);
        $justificacion = $this->input->post("jus", true);
        $nombreC = $this->input->post("nombreC", true);
        $numeroC = $this->input->post("numeroC", true);
        $reunion = $this->input->post("reunion", true);
        $proyecto = $this->input->post("proyecto", true);
        $area = $this->input->post("area", true);
        $file_name = 'NA';
        $estatus = 'RECIBIDO';
        $validacion_archivo = true;

        if ($area == 4)
            $estatus = 'REVISADO';

        $config = array(
            'upload_path' => "./static/documentos",
            'allowed_types' => "doc|docx|xls|xlsx|ppt|pptx|csv|pdf",
            'overwrite' => TRUE,
            'max_size' => "0",
            'file_name' => $_SESSION["NumEmp"] . '_' . time()
        );

        $this->load->library('upload', $config);

        $con_descripciones = !empty($_SESSION["fiprotur_desc"]);
        $token_valido = $token === $_SESSION["token"];
        $formulario_valido = $this->form_validation->run() && $con_descripciones && $token_valido;

        // El archivo solo se guarda si lo demas esta bien
        if ($formulario_valido && isset($_FILES['archivo']) && $_FILES['archivo']['error'] !== 4) {
            if ($this->upload->do_upload('archivo')) {
                $upload_data = $this->upload->data();
                $file_name = $upload_data['file_name'];
            } else {
                $validacion_archivo = false;
            }
        }

        if ($formulario_valido && $validacion_archivo) {
            $data = array(
                'id_empleado'   => $id_empleado,
                'presupuesto'   => $presupuesto,
                'justificacion' => $justificacion,
                'estatus'       => $estatus,
                'nombreC'       => $nombreC,
                'numeroC'       => $numeroC,
                'reunion'       => $reunion,
                'proyecto'      => $proyecto,
                'area'          => $area,
                'archivo'       => $file_name
            );

            $obj = $this->Externo_model->enviarFiprotur($data, $_SESSION["fiprotur_desc"]);

            if ($obj["resultado"]) {
                $this->session->set_flashdata("mensaje_success", $obj["mensaje"]);
                unset($_SESSION["fiprotur_desc"]);
                if ($this->responder_formulario(true, "", "sistema/consulta_externo_sistema")) {
                    return;
                }
                redirect('sistema/consulta_externo_sistema');
            } else {
                if ($this->responder_formulario(false, $obj["mensaje"])) {
                    return;
                }
                $this->session->set_flashdata("mensaje_error", $obj["mensaje"]);
                redirect('sistema/consulta_externo_sistema');
            }
        } else {
            $mensaje = "Error en el formulario, favor de llenar los campos con los formatos correctos.";
            $errores = $this->errores_formulario($con_descripciones, $validacion_archivo);
            if ($this->responder_formulario(false, $mensaje, "", $errores)) {
                return;
            }
            $this->session->set_flashdata("mensaje_error", $mensaje);
            redirect('sistema/externo_sistema/fiprotur');
        }
    }

    public function cargar_proyectos(){
        $obj = $this->Externo_model->cargarProyectos();

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function cargar_areas(){
        $obj = $this->Externo_model->cargarAreas();

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function agregar_descripcion_geq(){
        $descripcion = $this->input->post("desc", true);

        if(!isset($descripcion) || trim($descripcion) == ''){
            $obj["resultado"] = false;
        }
        else{
            // Con la siguiente linea se guarda todo los que ya se hayan 
            // - guardado en el mismo, y la variable a la cual se le va a guardar
            $geq_desc = $this->session->userdata('geq_desc');

            // Se agrega el nuevo item de acuerdo al item
            // $geq_desc[] = $descripcion;

            $id = time();
            $geq_desc[$id] = array(
                'id' => $id,
                'contenido' => $descripcion
            );
        
            // se regresan los valores a la sesion
            $this->session->set_userdata('geq_desc', $geq_desc);

            $obj["datos"] = $geq_desc;
            $obj["resultado"] = true;
        }

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));

        return $obj;
    }

    public function cargar_geq_actual(){
        if ($this->session->geq_desc) {
            $obj = $this->session->geq_desc;

            $this->output->set_content_type("application/json");
            $this->output->set_output(json_encode($obj));
        }
    }

    public function quitar_geq(){
        $id = $this->input->post("id", true);

        unset($_SESSION['geq_desc'][$id]);

        $obj["resultado"] = true;

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function eliminar_geq(){
        if(isset($_SESSION["geq_desc"])){
            unset($_SESSION["geq_desc"]);
            $obj["result"] = true;
            $obj["mensaje"] = "Se han eliminado las descripciones";
        }
        else{
            $obj["result"] = false;
            $obj["mensaje"] = "No hay descripciones a eliminar";
        }

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function agregar_descripcion_fiprotur(){

        $descripcion = $this->input->post("desc", true);

        if(!isset($descripcion) ||  trim($descripcion) == ''){
            $obj["resultado"] = false; 
        }
        else{
            // Con la siguiente linea se guarda todo los que ya se hayan 
            // - guardado en el mismo, y la variable a la cual se le va a guardar
            $fiprotur_desc = $this->session->userdata('fiprotur_desc');

            // Se agrega el nuevo item de acuerdo al item
            // $fiprotur_desc[] = $descripcion;

            $id = time();
            $fiprotur_desc[$id] = array(
                "id" => $id,
                "contenido" => $descripcion
            );

            // se regresan los valores a la sesion
            $this->session->set_userdata('fiprotur_desc', $fiprotur_desc);

            $obj["datos"] = $fiprotur_desc;
            $obj["resultado"] = true;
        }

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));

        return $obj;
    }

    public function cargar_fiprotur_actual(){
        if ($this->session->fiprotur_desc) {
            $obj = $this->session->fiprotur_desc;

            $this->output->set_content_type("application/json");
            $this->output->set_output(json_encode($obj));
        }
    }

    public function quitar_fiprotur()
    {
        $id = $this->input->post("id", true);

        unset($_SESSION['fiprotur_desc'][$id]);

        $obj["resultado"] = true;

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function eliminar_fiprotur(){
        if(isset($_SESSION["fiprotur_desc"])){
            unset($_SESSION["fiprotur_desc"]);
            $obj["result"] = true;
            $obj["mensaje"] = "Se han eliminado las descripciones";
        }
        else{
            $obj["result"] = false;
            $obj["mensaje"] = "No hay  descripciones a eliminar";
        }

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function cargar_descripcion_geq(){
        $id_desc = $this->input->post("id_desc", true);

        $obj = $_SESSION['geq_desc'][$id_desc];

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function editar_descripcion_geq(){
        $id_desc = $this->input->post("id_desc", true);
        $descripcion = $this->input->post("descripcion", true);

        $_SESSION['geq_desc'][$id_desc] = array(
            "id" => $id_desc,
            "contenido" =>$descripcion
        );

        $obj["mensaje"] = "Se ha cambiado la descripción";

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function cargar_descripcion_fiprotur(){
        $id_desc = $this->input->post("id_desc", true);

        $obj = $_SESSION['fiprotur_desc'][$id_desc];

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function editar_descripcion_fiprotur(){
        $id_desc = $this->input->post("id_desc", true);
        $descripcion = $this->input->post("descripcion", true);

        $_SESSION['fiprotur_desc'][$id_desc] = array(
            "id" => $id_desc,
            "contenido" =>$descripcion
        );

        $obj["mensaje"] = "Se ha cambiado la descripción";

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

}