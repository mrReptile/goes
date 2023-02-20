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
        $id_usuario = $this->input->post("id_usuario", true);

        $obj = $this->Usuarios_model->detalleUsuario($id_usuario);

        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($obj));
    }

    public function modificar_usuario()
    {
        $imagen = $this->input->post("image_name", true);
        $id_empleado = $this->input->post("btn_alta", true);
        $numEmp = $this->input->post("num_modal", true);
        $idDireccion = $this->input->post("direccion_modal", true);
        $idDpto = $this->input->post("dpto_modal", true);
        $nombre = $this->input->post("nombre_modal", true);
        $apaterno = $this->input->post("apaterno_modal", true);
        $amaterno = $this->input->post("amaterno_modal", true);
        $puesto = $this->input->post("puesto_modal", true);
        $plaza = $this->input->post("plaza_modal", true);
        $nivel_usuario = $this->input->post("nivel_usuario", true);
        $correo = $this->input->post("correo_modal", true);
        $area = $this->input->post("area_usuario", true);

        if($imagen == "" || $imagen == null){

            $nombre_imagen = "no-foto";

        }
        else{
            $nombre_imagen = $numEmp;
            $config = array(
                'upload_path' => "./static/images/empleados",
                'allowed_types' => "gif|jpg|png|jpeg",
                'overwrite' => TRUE,
                'max_size' => "2048000",
                'max_height' => "1080",
                'max_width' => "1080",
                'file_name' => $numEmp. ".jpg",
            );
    
            $this->load->library('upload', $config);
    
            if ($this->upload->do_upload('image_pfp')) {
                
            } else {
                $this->session->set_flashdata("mensaje_alta_error", "la imagen debe ser menor a 2mb y con resolución inferior a 1080 x 1080");
            }

        }

        $data = array(
            'id_empleado' => $id_empleado,
            'numEmp'      => $numEmp,
            'idDireccion' => $idDireccion,
            'nombre'      => $nombre,
            'apaterno'    => $apaterno,
            'amaterno'    => $amaterno,
            'idDepto'     => $idDpto,
            'puesto'      => $puesto,
            'foto'        => $nombre_imagen,
            'plaza'       => $plaza,
            'usuario'     => $nivel_usuario,
            'correo'      => $correo,
            'area'        => $area
        );

        $update = $this->Usuarios_model->modificarUsuario($data);

        if ($update["resultado"]) {
            $this->session->set_flashdata("mensaje_usuario_1", $update["mensaje"] . ": " . $nombre . " " . $apaterno);
        } else {
            $this->session->set_flashdata("mensaje_usuario_2", $update["mensaje"]);
        }

        redirect('sistema/Usuarios_sistema', 'refresh');
    }

    public function baja_usuario()
    {
        $numEmp = $this->input->post("btn_baja", true);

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
        $numEmp = $this->input->post("btn_activar", true);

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
        $idDireccion = $this->input->post("idDireccion", true);
        $obj = $this->Usuarios_model->cargarDptos($idDireccion);

        $this->output->set_content_type("application/json");
        $this->output->set_output(json_encode($obj));
    }

}
