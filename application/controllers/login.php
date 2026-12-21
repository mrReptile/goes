<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
    // Limite de intentos fallidos (se guardan en application/cache, no en la BD)
    const MAX_FALLOS_CORREO = 5;    // por correo
    const MAX_FALLOS_IP     = 30;   // por IP (varias cuentas desde el mismo equipo)
    const VENTANA_SEGUNDOS  = 900;  // 15 minutos desde el ultimo fallo

    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('Login_model');
        $this->load->driver('cache', array('adapter' => 'file'));

        if ($this->session->userdata('sesion_activa')) {
            redirect($this->session->url);
        }
    }

    public function index()
    {
        $this->load->view('login_view');
    }

    public function iniciar_sesion()
    {
        $correo = $this->input->post("correo", true);
        $contrasenia = $this->input->post("contrasenia", true);

        if (!is_string($correo) || !is_string($contrasenia) || trim($correo) === '' || $contrasenia === '') {
            $this->session->set_flashdata('mensaje', 'Error en correo o contraseña');
            redirect("login");
        }

        $clave_correo = 'login_fallos_correo_' . sha1(strtolower(trim($correo)));
        $clave_ip     = 'login_fallos_ip_' . sha1($this->input->ip_address());

        if ($this->fallos($clave_correo) >= self::MAX_FALLOS_CORREO || $this->fallos($clave_ip) >= self::MAX_FALLOS_IP) {
            log_message('error', 'Login bloqueado por intentos fallidos desde ' . $this->input->ip_address());
            $this->session->set_flashdata('mensaje', 'Demasiados intentos fallidos. Espere 15 minutos e intente de nuevo.');
            redirect("login");
        }

        $iniciar_sesion = $this->Login_model->iniciarSesion($correo, $contrasenia);

        if (!$iniciar_sesion["login"]) {
            $this->registrar_fallo($clave_correo);
            $this->registrar_fallo($clave_ip);
            $this->session->set_flashdata('mensaje', $iniciar_sesion["mensaje"]);
            redirect("login");
        }

        $this->cache->delete($clave_correo);

        // Nuevo ID de sesion al iniciar: un ID obtenido antes del login ya no sirve
        $this->session->sess_regenerate(TRUE);

        $this->session->set_userdata('id_empleado', $iniciar_sesion["idEmpleado"]);
        $this->session->set_userdata('NumEmp', $iniciar_sesion["NumEmp"]);
        $this->session->set_userdata('Nombre', $iniciar_sesion["Nombre"]);
        $this->session->set_userdata('Apaterno', $iniciar_sesion["Apaterno"]);
        $this->session->set_userdata('Amaterno', $iniciar_sesion["Amaterno"]);
        $this->session->set_userdata('tipo', $iniciar_sesion["tipo"]);
        $this->session->set_userdata('foto', $iniciar_sesion["foto"]);
        $this->session->set_userdata('dir_nombre', $iniciar_sesion["dir_nombre"]);
        $this->session->set_userdata('dir_clave', $iniciar_sesion["dir_clave"]);
        $this->session->set_userdata('de_nombre', $iniciar_sesion["de_nombre"]);
        $this->session->set_userdata('de_clave', $iniciar_sesion["de_clave"]);
        $this->session->set_userdata('idArea', $iniciar_sesion["idArea"]);
        $this->session->set_userdata('Nuevo', $iniciar_sesion["Nuevo"]);
        $this->session->set_userdata('sesion_activa', true);
        $this->session->set_userdata('token', bin2hex(random_bytes(32)));

        if ($_SESSION["Nuevo"] == 1) {
            //se cierra la sesion para volver a entrar al login y despues
            //llama a la funcion de cambiar password
            $this->session->set_userdata('sesion_activa', false);
            $this->session->set_userdata('url', 'login/cambiar_password');

            redirect($this->session->url);
        }

        if ($iniciar_sesion["tipo"] == 1) {
            $this->session->set_userdata('url', 'admin/inicio_admin');
        } else if ($iniciar_sesion["tipo"] == 2) {
            $this->session->set_userdata('url', 'consulta_externo');
        } else if ($iniciar_sesion["tipo"] == 3) {
            $this->session->set_userdata('url', 'sistema/inicio_sistema');
        } else {
            // Tipo de usuario desconocido: no se deja la sesion abierta
            $this->session->sess_destroy();
            redirect('login');
        }

        redirect($this->session->url);
    }

    public function cambiar_password()
    {
        $this->session->set_flashdata('mensaje_info', 'mensaje');
        if (isset($_SESSION['id_empleado']) && !$_SESSION['sesion_activa']) {
            $this->load->view('cambiar_password_view');
        } else {
            redirect('login');
        }
    }

    public function nuevo_password()
    {
        if (!isset($_SESSION['id_empleado'], $_SESSION['token']) || !empty($_SESSION['sesion_activa'])) {
            redirect('login');
        }

        $this->form_validation->set_rules("password", "contraseña", "required|min_length[8]|max_length[72]");
        $this->form_validation->set_rules("password_confirmar", "confirmación", "required|matches[password]");
        $this->form_validation->set_rules("token", "token", "required");

        $password = $this->input->post('password', true);
        $token = $this->input->post("token", true);

        if (!is_string($token) || !hash_equals($_SESSION["token"], $token)) {
            $this->session->set_flashdata('mensaje', 'Error en el formulario, recargue la página');
            redirect('login/cambiar_password');
        }

        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('mensaje', 'La contraseña debe tener al menos 8 caracteres y ambas deben coincidir');
            redirect('login/cambiar_password');
        }

        $obj = $this->Login_model->nuevoPassword(password_hash($password, PASSWORD_DEFAULT), $_SESSION["id_empleado"]);

        if (!$obj["resultado"]) {
            $this->session->set_flashdata('mensaje', $obj["mensaje"]);
            redirect('login/cambiar_password');
        }

        // Se limpia la sesion pero se conserva el mensaje para la pantalla de login
        // (antes se perdia porque logout destruye la sesion completa)
        $this->session->unset_userdata(array_keys($_SESSION));
        $this->session->sess_regenerate(TRUE);
        $this->session->set_flashdata('mensaje_success', $obj["mensaje"]);
        redirect('login');
    }

    /* ---------- Control de intentos fallidos ---------- */

    private function fallos($clave)
    {
        $n = $this->cache->get($clave);
        return is_numeric($n) ? (int) $n : 0;
    }

    private function registrar_fallo($clave)
    {
        if (!$this->cache->save($clave, $this->fallos($clave) + 1, self::VENTANA_SEGUNDOS)) {
            log_message('error', 'Login: no se pudo guardar el intento fallido; revisar permisos de escritura en application/cache');
        }
    }
}
