<?php

defined('BASEPATH') or exit('No direct access script allowed');

class Usuarios_sistema extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Usuarios_model');

        if (!$this->session->userdata('sesion_activa')) {
            redirect('login');
        }

        if ($this->session->userdata('tipo') != 3) {
            redirect($this->session->url);
        }
    }

    public function index()
    {
        $this->load->view('sistema/usuarios_view');
    }

    public function cargar_usuarios()
    {
        $obj = $this->Usuarios_model->cargarUsuarios();
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function detalle_usuario()
    {
        $id_usuario = $this->input->post("id_usuario");

        $obj = $this->Usuarios_model->detalleUsuario($id_usuario);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function modificar_usuario()
    {

        $id_empleado = $this->input->post("btn_alta");
        $numEmp = $this->input->post("num_modal");
        $idDireccion = $this->input->post("direccion_modal");
        $idDpto = $this->input->post("dpto_modal");
        $nombre = $this->input->post("nombre_modal");
        $apaterno = $this->input->post("apaterno_modal");
        $amaterno = $this->input->post("amaterno_modal");
        $puesto = $this->input->post("puesto_modal");
        $plaza = $this->input->post("plaza_modal");
        $correo = $this->input->post("correo_modal");

        $data = array(
            'id_empleado' => $id_empleado,
            'numEmp' => $numEmp,
            'idDireccion' => $idDireccion,
            'nombre' => $nombre,
            'apaterno' => $apaterno,
            'amaterno' => $amaterno,
            'idDepto' => $idDpto,
            'puesto' => $puesto,
            'plaza' => $plaza,
            'correo' => $correo
        );

        $update = $this->Usuarios_model->modificarUsuario($data);

        if ($update["resultado"]) {
            $this->session->set_flashdata("mensaje_usuario_1", $update["mensaje"]);
        } else {
            $this->session->set_flashdata("mensaje_usuario_2", $update["mensaje"]);
        }

        redirect('sistema/Usuarios_sistema');
    }

    public function baja_usuario()
    {
        $numEmp = $this->input->post("btn_baja");

        $obj = $this->Usuarios_model->bajaUsuario($numEmp);

        if ($obj["resultado"]) {
            $this->session->set_flashdata("mensaje_usuario_1", $obj["mensaje"]);
        } else {
            $this->session->set_flashdata("mensaje_usuario_2", $obj["mensaje"]);
        }

        redirect('sistema/Usuarios_sistema');
    }

    public function activar_usuario()
    {
        $numEmp = $this->input->post("btn_activar");

        $obj = $this->Usuarios_model->activarUsuario($numEmp);

        if ($obj["resultado"]) {
            $this->session->set_flashdata("mensaje_usuario_1", $obj["mensaje"]);
        } else {
            $this->session->set_flashdata("mensaje_usuario_2", $obj["mensaje"]);
        }

        redirect('sistema/Usuarios_sistema');
    }

    public function cargar_direcciones()
    {
        $obj = $this->Usuarios_model->cargarDirecciones();

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function cargar_dptos()
    {
        $idDireccion = $this->input->post("idDireccion");
        $obj = $this->Usuarios_model->cargarDptos($idDireccion);

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

    public function alta_usuario()
    {

        $config = array(
            'upload_path' => "static/assets/images/empleados",
            'allowed_types' => "gif|jpg|png|jpeg",
            'overwrite' => TRUE,
            'max_size' => "2048000", // Can be set to particular file size , here it is 2 MB(2048 Kb)
            'max_height' => "768",
            'max_width' => "1024"
        );

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('image_pfp')) {
            $data = array('upload_data' => $this->upload->data());
            $this->load->view('upload_success', $data);
        } else {
            $error = array('error' => $this->upload->display_errors());
            $this->load->view('custom_view', $error);
        }
    }
}
