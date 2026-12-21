<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controlador base: protege contra CSRF todas las peticiones POST.
 *
 * Toda peticion POST de un usuario con sesion debe traer el token de la sesion
 * ($_SESSION['token'], creado en el login), ya sea en el campo "token" del
 * formulario o en el header "X-CSRF-Token" (lo agrega plantillas/footer.php
 * automaticamente a formularios y peticiones $.ajax).
 */
class MY_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->verificar_token_csrf();
    }

    private function verificar_token_csrf()
    {
        if ($this->input->method() !== 'post') {
            return;
        }

        $esperado = isset($_SESSION['token']) ? $_SESSION['token'] : null;

        // Sin token en sesion no hay sesion iniciada: el constructor de cada
        // controlador redirige al login.
        if (!is_string($esperado) || $esperado === '') {
            return;
        }

        $recibido = $this->input->post('token');
        if (!is_string($recibido) || $recibido === '') {
            $recibido = $this->input->get_request_header('X-CSRF-Token', true);
        }

        if (is_string($recibido) && hash_equals($esperado, $recibido)) {
            return;
        }

        log_message('error', 'CSRF: token invalido en ' . uri_string() . ' desde ' . $this->input->ip_address());

        $mensaje = 'La solicitud no es válida. Recargue la página e intente de nuevo.';

        if ($this->input->is_ajax_request()) {
            set_status_header(403);
            header('Content-Type: application/json');
            echo json_encode(array('resultado' => false, 'result' => false, 'mensaje' => $mensaje));
            exit;
        }

        $this->session->set_flashdata('mensaje_error', $mensaje);
        $this->session->set_flashdata('mensaje', $mensaje);
        redirect(isset($_SESSION['url']) ? $_SESSION['url'] : 'login');
    }
}
