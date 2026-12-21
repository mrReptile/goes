<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Consulta_externo extends MY_Controller
{

    function __construct()
    {
        parent::__construct();

        $this->load->model('Externo_model');
        $this->load->library('form_validation');

        if (!$this->session->userdata('sesion_activa')) {
            redirect('login');
        }
        if ($this->session->userdata('tipo') != 2) {
            redirect($this->session->url);
        }
    }

    /* ---------------- Control de acceso por folio ---------------- */

    private function folio_valido($folio)
    {
        return is_scalar($folio) && ctype_digit((string) $folio);
    }

    // Puede consultar el folio: lo solicito, es de su area, lo tiene en sus
    // bandejas (pendientes / historial) o es el area 9 (finaliza todos)
    private function puede_ver($folio)
    {
        if (!$this->folio_valido($folio)) {
            return false;
        }

        $datos = $this->Externo_model->datosAcceso($folio);
        if (!$datos) {
            return false;
        }

        if ((string) $datos->idEmpleado === (string) $_SESSION["id_empleado"]) return true;
        if ((string) $datos->idArea === (string) $_SESSION["idArea"]) return true;
        if ($_SESSION["idArea"] == 9) return true;

        return $this->Externo_model->enPendientesArea($_SESSION["idArea"], $folio)
            || $this->Externo_model->enHistorialArea($_SESSION["idArea"], $folio);
    }

    // El folio esta en la bandeja "Pendientes" del area con el estatus indicado
    private function en_pendientes($folio, $estatus)
    {
        return $this->folio_valido($folio)
            && $_SESSION["idArea"] != 8
            && $this->Externo_model->enPendientesArea($_SESSION["idArea"], $folio, $estatus);
    }

    private function es_area_final()
    {
        return $_SESSION["idArea"] == 9;
    }

    private function json_sin_permiso()
    {
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode(array(
            "resultado" => false,
            "mensaje"   => "No tiene permiso para este requerimiento"
        )));
    }

    public function index()
    {
        $this->load->view('consulta_externo_view');
    }

    public function cargar_datos()
    {
        $id_empleado = $this->session->id_empleado;
        $obj = $this->Externo_model->cargarDatos($id_empleado);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function cargar_detalle()
    {
        $folio = $this->input->post("folio", true);

        if (!$this->puede_ver($folio)) {
            return $this->json_sin_permiso();
        }

        $obj = $this->Externo_model->CargarDetalle($folio);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function pdf_fiprotur($id_externo = null)
    {
        if ($this->puede_ver($id_externo)) {
            $obj = $this->Externo_model->verDetallePdf($id_externo);

            if ($obj["resultado"]) {
                $data["obj"] = $obj["data"];
                $data["cuentas"] = $obj["cuentas"];
                $this->load->view("pdf_fiprotur_view", $data);
            } else {
                redirect("errors");
            }
        } else {
            redirect("Errors");
        }
    }

    public function pdf_geq($id_externo = null)
    {
        if ($this->puede_ver($id_externo)) {
            $obj = $this->Externo_model->verDetallePdf($id_externo);

            if ($obj["resultado"]) {
                $data["obj"] = $obj["data"];
                $data["cuentas"] = $obj["cuentas"];
                $this->load->view("pdf_geq_view", $data);
            } else {
                redirect("errors");
            }
        } else {
            redirect("Errors");
        }
    }

    public function externo_area()
    {
        $this->load->view('externo_area_view');
    }

    public function consulta_rechazado()
    {
        $this->load->view('rechazado_area_view');
    }

    public function cargar_rechazado()
    {
        $id_empleado = $this->session->id_empleado;
        $obj = $this->Externo_model->cargarRechazado($id_empleado);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function reenviar()
    {

        //esta funcion se hace para que se puedan obtener los campos de la tabla
        //ya que son los unicos que se manejan con id numerico
        foreach ($_POST as $key => $value) {
            if (is_numeric($key)) {
                if (!isset($value) || trim($value) == '') {
                    $descripcion[$key] = "Sin descripción";
                } else {
                    $descripcion[$key] = array(
                        "id" => $key,
                        "desc" => $value
                    );
                }
            }
        }

        $this->form_validation->set_rules('folio', 'folio', 'required|numeric');
        $this->form_validation->set_rules('area', 'area', 'required|numeric');
        $this->form_validation->set_rules('pres_editar', 'pres_editar', 'required');
        $this->form_validation->set_rules('jus_editar', 'jus_editar', 'required');
        $this->form_validation->set_rules('nombreC_editar', 'nombreC_editar', 'required');
        $this->form_validation->set_rules('numeroC_editar', 'numeroC_editar', 'required');
		$this->form_validation->set_rules("token", "token", "required");

		$token = $this->input->post("token");
        $folio = $this->input->post("folio", true);
        $area = $this->input->post("area", true);
        $presupuesto = $this->input->post("pres_editar", true);
        $justificacion = $this->input->post("jus_editar", true);
        $nombreC = $this->input->post("nombreC_editar", true);
        $numeroC = $this->input->post("numeroC_editar", true);

        // Solo se puede reenviar un requerimiento propio que fue rechazado
        if (!$this->folio_valido($folio) || !$this->Externo_model->enRechazadosEmpleado($_SESSION["id_empleado"], $folio)) {
            $this->session->set_flashdata("mensaje_error", "No tiene permiso para reenviar este requerimiento");
            redirect('consulta_externo');
        }
        $estatus = 'RECIBIDO';
        $file_name = 'NA';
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

        if ($_FILES['archivo']['error'] !== 4) {
            if ($this->upload->do_upload('archivo')) {
                $upload_data = $this->upload->data();
                $file_name = $upload_data['file_name'];
            } else {
                $validacion_archivo = false;
            }
        }

        if ($this->form_validation->run() && $validacion_archivo && $token === $_SESSION["token"]) {

            $data = array(
                'folio'         => $folio,
                'area'          => $area,
                'presupuesto'   => $presupuesto,
                'justificacion' => $justificacion,
                'estatus'       => $estatus,
                'nombreC'       => $nombreC,
                'numeroC'       => $numeroC,
                'archivo'       => $file_name
            );

            $obj = $this->Externo_model->reEnviar($data, $descripcion);

            if ($obj["resultado"]) {
                $this->session->set_flashdata("mensaje_success", $obj["mensaje"]);
            } else {
                $this->session->set_flashdata("mensaje_error", $obj["mensaje"]);
            }
        } else {
            $this->session->set_flashdata("mensaje_error", "Error en el formulario, verifique los campos");
        }

        redirect('consulta_externo');
    }

    public function reenviar_fiprotur()
    {
        //esta funcion se hace para que se puedan obtener los campos de la tabla
        //ya que son los unicos que se manejan con id numerico
        foreach ($_POST as $key => $value) {
            if (is_numeric($key)) {
                if (!isset($value) || trim($value) == '') {
                    $descripcion[$key] = "Sin descripción";
                } else {
                    $descripcion[$key] = array(
                        "id" => $key,
                        "desc" => $value
                    );
                }
            }
        }

        $this->form_validation->set_rules('folio_fiprotur', 'folio_fiprotur', 'required|numeric');
        $this->form_validation->set_rules('area_fiprotur', 'area_fiprotur', 'required|numeric');
        $this->form_validation->set_rules('proyectos', 'proyectos', 'required|numeric');
        $this->form_validation->set_rules('pres_editar_fiprotur', 'pres_editar_fiprotur', 'required');
        $this->form_validation->set_rules('jus_editar_fiprotur', 'jus_editar_fiprotur', 'required');
        $this->form_validation->set_rules('nombreC_editar_fiprotur', 'nombreC_editar_fiprotur', 'required');
        $this->form_validation->set_rules('numeroC_editar_fiprotur', 'numeroC_editar_fiprotur', 'required');
		$this->form_validation->set_rules("token", "token", "required");

		$token = $this->input->post("token");
        $folio = $this->input->post("folio_fiprotur", true);
        $area = $this->input->post("area_fiprotur", true);
        $proyecto = $this->input->post("proyectos", true);
        $presupuesto = $this->input->post("pres_editar_fiprotur", true);
        $justificacion = $this->input->post("jus_editar_fiprotur", true);
        $nombreC = $this->input->post("nombreC_editar_fiprotur", true);
        $numeroC = $this->input->post("numeroC_editar_fiprotur", true);

        // Solo se puede reenviar un requerimiento propio que fue rechazado
        if (!$this->folio_valido($folio) || !$this->Externo_model->enRechazadosEmpleado($_SESSION["id_empleado"], $folio)) {
            $this->session->set_flashdata("mensaje_error", "No tiene permiso para reenviar este requerimiento");
            redirect('consulta_externo');
        }
        $estatus = 'RECIBIDO';
        $file_name = 'NA';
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

        if ($_FILES['archivo_fiprotur']['error'] !== 4) {
            if ($this->upload->do_upload('archivo_fiprotur')) {
                $upload_data = $this->upload->data();
                $file_name = $upload_data['file_name'];
            } else {
                $validacion_archivo = false;
            }
        }

        if ($this->form_validation->run() && $validacion_archivo && $token === $_SESSION["token"]) {

            $data = array(
                'folio'         => $folio,
                'area'          => $area,
                'proyecto'      => $proyecto,
                'presupuesto'   => $presupuesto,
                'justificacion' => $justificacion,
                'estatus'       => $estatus,
                'nombreC'       => $nombreC,
                'numeroC'       => $numeroC,
                'archivo'       => $file_name
            );

            $obj = $this->Externo_model->reEnviarFiprotur($data, $descripcion);

            if ($obj["resultado"]) {
                $this->session->set_flashdata("mensaje_success", $obj["mensaje"]);
            } else {
                $this->session->set_flashdata("mensaje_error", $obj["mensaje"]);
            }
        } else {
            $this->session->set_flashdata("mensaje_error", "Error en el formulario, verifique los campos");
        }

        redirect('consulta_externo');
    }

    public function consulta_area()
    {
        $obj = $this->Externo_model->consultaArea($_SESSION["idArea"]);

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function rechazar_externo()
    {
        $folio = $this->input->post("folio", true);
        $obs = $this->input->post("obs");
		$token = $this->input->post("token");

        if (!isset($obs) || trim($obs) == '') {
            $this->session->set_flashdata("mensaje_error", "Error al rechazar, se debe agregar una observación");
        } else {
			
			if(!$this->en_pendientes($folio, array('RECIBIDO', 'REVISADO'))){
				$this->session->set_flashdata("mensaje_error", "No tiene permiso para rechazar este requerimiento");
			}
			else if($token === $_SESSION["token"]){
				$obj = $this->Externo_model->rechazarExterno($folio, $obs);
				
				if ($obj["resultado"])
					$this->session->set_flashdata("mensaje_success", $obj["mensaje"]);
				else
					$this->session->set_flashdata("mensaje_error", $obj["mensaje"]);
			}
			else{
				$this->session->set_flashdata("mensaje_error", 'Error en el formulario de rechazar');
			}
        }

        redirect('consulta_externo/externo_area');
    }

    public function revisar()
    {
        $folio = $this->input->post("folio", true);

        if (!$this->en_pendientes($folio, 'RECIBIDO')) {
            return $this->json_sin_permiso();
        }

        $obj = $this->Externo_model->revisarExterno($folio);

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function aprobar()
    {

        $this->form_validation->set_rules('folio', 'folio', 'required|numeric');

        $folio = $this->input->post("folio", true);

        if (!$this->en_pendientes($folio, 'REVISADO')) {
            $this->session->set_flashdata("mensaje_error", "No tiene permiso para aprobar este requerimiento");
            redirect('consulta_externo/externo_area');
        }

        if ($this->form_validation->run() && !empty($_SESSION["cuenta_monto"])) {
            $obj = $this->Externo_model->aprobarExterno($folio, $_SESSION["cuenta_monto"]);

            if ($obj["resultado"]) {
                $this->session->set_flashdata("mensaje_success", $obj["mensaje"]);
                unset($_SESSION["cuenta_monto"]); // las cuentas ya se guardaron con este folio
            }
            else
                $this->session->set_flashdata("mensaje_error", $obj["mensaje"]);
        } else {
            $this->session->set_flashdata("mensaje_error", "Error, agregue una cuenta para aprobar el requerimiento");
        }

        redirect('consulta_externo/externo_area');
    }

    public function agregar_monto()
    {
        $cuenta = $this->input->post("cuenta", true);
        $monto = $this->input->post("monto", true);

        if (!isset($cuenta) || trim($cuenta) == '') {
            $cuenta = "sin cuenta";
        }
        if (!isset($monto) || trim($monto) == '') {
            $monto = 0;
        }

        $datos = array(
            'cuenta' => $cuenta,
            'monto' => $monto
        );

        // Con la siguiente linea se guarda todo los que ya se hayan 
        // - guardado en el mismo, y la variable a la cual se le va a guardar
        $cuenta_monto = $this->session->userdata('cuenta_monto');

        // Se agrega el nuevo item de acuerdo al item
        $cuenta_monto[] = $datos;

        // se regresan los valores a la sesion
        $this->session->set_userdata('cuenta_monto', $cuenta_monto);

        $obj["datos"] = $cuenta_monto;
        $obj["resultado"] = true;


        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));

        return $obj;
    }

    public function cargar_monto()
    {
        if ($this->session->cuenta_monto) {
            $obj = $this->session->cuenta_monto;

            $this->output->set_content_type("application/json");
            $this->output->set_output(json_encode($obj));
        }
    }

    public function eliminar_monto()
    {
        unset($_SESSION["cuenta_monto"]);
    }

    public function finalizar(){
        if (!$this->es_area_final()) {
            redirect('consulta_externo');
        }
        $this->load->view('finalizar_view');
    }

    public function cargar_todos(){
        if (!$this->es_area_final()) {
            return $this->json_sin_permiso();
        }
        $obj = $this->Externo_model->cargarTodos();

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function aprobacion_final(){
        $folio = $this->input->post("folio", true);

        $datos = $this->folio_valido($folio) ? $this->Externo_model->datosAcceso($folio) : null;
        if (!$this->es_area_final() || !$datos || $datos->estatus !== 'APROBADO') {
            return $this->json_sin_permiso();
        }

        $obj = $this->Externo_model->aprobacionFinal($folio);

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function historial_area(){
        $this->load->view('completo_view');
    }

    public function cargar_historial_area(){
        $obj = $this->Externo_model->cargarHistorialArea($_SESSION["idArea"]);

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

        if(!isset($descripcion) || trim($descripcion) == ''){
            $obj["result"] = false;
            $obj["mensaje"] = "Se debe agregar texto en la descripción";
        }
        else{
            $_SESSION['geq_desc'][$id_desc] = array(
                "id" => $id_desc,
                "contenido" =>$descripcion
            );
            
            $obj["result"] = true;
            $obj["mensaje"] = "Se ha cambiado la descripción";
        }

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
