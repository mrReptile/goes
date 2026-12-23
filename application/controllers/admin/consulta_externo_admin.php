<?php

defined('BASEPATH') OR exit ('No direct script access allowed');

class consulta_externo_admin extends MY_Controller{

    function __construct()
    {
        parent::__construct();

        $this->load->model('Externo_model');
        $this->load->library('form_validation');

        if(!$this->session->userdata('sesion_activa')){
            redirect('login');
        }
        if($this->session->tipo != 1){
			redirect($this->session->url);
		}
    }

    public function index(){
        $this->load->view('admin/historial_view');
    }

    public function consulta_rechazado(){
        $this->load->view('admin/rechazado_admin_view');
    }

    public function cargar_datos(){
        $id_empleado = $this->session->id_empleado;
        $obj = $this->Externo_model->cargarDatos($id_empleado);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    // Todos los requerimientos de todas las areas (solo consulta)
    public function todos(){
        $this->load->view('admin/todos_admin_view');
    }

    public function cargar_todos(){
        $obj = $this->Externo_model->cargarTodos();

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function cargar_rechazado()
    {
        $id_empleado = $this->session->id_empleado;
        $obj = $this->Externo_model->cargarRechazado($id_empleado);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function cargar_detalle(){
        $folio = $this->input->post("folio", true);
        $obj = $this->Externo_model->CargarDetalle($folio);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function pdf_fiprotur($id_externo = null)
    {
        if ($id_externo || is_numeric($id_externo)) {
            $obj = $this->Externo_model->verDetallePdf($id_externo);

            if ($obj["resultado"]) {
                $data["obj"] = $obj["data"];
                $data["cuentas"] = $obj["cuentas"];
                $this->load->view("pdf_fiprotur_view", $data);
            }
            else {
                redirect("errors");
            }
        } else {
            redirect("Errors");
        }
    }

    public function pdf_geq($id_externo = null)
    {
        if ($id_externo || is_numeric($id_externo)) {
            $obj = $this->Externo_model->verDetallePdf($id_externo);

            if ($obj["resultado"]){
                $data["obj"] = $obj["data"];
                $data["cuentas"] = $obj["cuentas"];
                $this->load->view("pdf_geq_view", $data);
            }
            else {
                redirect("errors");
            }
        } else {
            redirect("Errors");
        }
    }

    public function externo_area(){
        $this->load->view('admin/externo_area_admin_view');
    }

    public function consulta_area(){
        $obj = $this->Externo_model->consultaArea($_SESSION["idArea"]);

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function rechazar_externo()
    {
        $folio = $this->input->post("folio", true);
        $obs = $this->input->post("obs", true);
		$token = $this->input->post("token", true);

        if (!isset($obs) || trim($obs) == '') {
            $this->session->set_flashdata("mensaje_error", "Error al rechazar, se debe agregar una observación");
        } else {
			if($token === $_SESSION["token"]){
				$obj = $this->Externo_model->rechazarExterno($folio, $obs);

				if ($obj["resultado"])
					$this->session->set_flashdata("mensaje_success", $obj["mensaje"]);
				else
					$this->session->set_flashdata("mensaje_error", $obj["mensaje"]);
			}
			else{
				$this->session->set_flashdata("mensaje_error", 'Error en el formulario de observación');
			}
            
        }

        redirect('admin/consulta_externo_admin/externo_area');
    }

    public function revisar(){

        $folio = $this->input->post("folio", true);

        $obj = $this->Externo_model->revisarExterno($folio);

        $this->output->set_content_type("application/json");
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

		$token = $this->input->post("token", true);
        $folio = $this->input->post("folio", true);
        $area = $this->input->post("area", true);
        $presupuesto = $this->input->post("pres_editar", true);
        $justificacion = $this->input->post("jus_editar", true);
        $nombreC = $this->input->post("nombreC_editar", true);
        $numeroC = $this->input->post("numeroC_editar", true);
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

        redirect('admin/consulta_externo_admin');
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
		
		$token = $this->input->post("token", true);
        $folio = $this->input->post("folio_fiprotur", true);
        $area = $this->input->post("area_fiprotur", true);
        $proyecto = $this->input->post("proyectos", true);
        $presupuesto = $this->input->post("pres_editar_fiprotur", true);
        $justificacion = $this->input->post("jus_editar_fiprotur", true);
        $nombreC = $this->input->post("nombreC_editar_fiprotur", true);
        $numeroC = $this->input->post("numeroC_editar_fiprotur", true);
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

        redirect('admin/consulta_externo_admin');
    }

    // Graficas de inicio: solo el administrador
    public function grafica_admvos(){
        $obj = $this->Externo_model->graficaAdmvos();

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function admvos_total(){
        $obj = $this->Externo_model->admvosTotal();

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function historial_area(){
        $this->load->view('admin/completo_admin_view');
    }

    public function cargar_historial_area(){
        $obj = $this->Externo_model->cargarHistorialArea($_SESSION["idArea"]);

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }


}