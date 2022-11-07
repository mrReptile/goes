<?php

defined('BASEPATH') or exit('NO direct script access allowed');

class Pdf extends CI_Controller
{

    function __construct()
    {
        parent::__construct();

        $this->load->model('Requerimiento_model');
                //ruta del archivo para crear pdf
    }

    public function pdf_requerimiento($id_req = null)
    {
        if($id_req || is_numeric($id_req)){
            $obj = $this->Requerimiento_model->verDetallePdf($id_req);

        // se guarda dentro de un arreglo para que llegue igual.
        $data["obj"] = $obj;

        $this->load->view("admin/ver_pdf", $data);
        }
        else{
            redirect("Errors");
        }
        
    }

}
