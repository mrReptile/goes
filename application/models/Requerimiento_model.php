<?php

class Requerimiento_model extends CI_Model
{

    public function Guardar($obs, $id_empleado, $productos)
    {
        $query = $this->db->query("CALL guardar_req(?, ?)", array(
            $id_empleado,
            $obs
        ));
        
        if ($this->db->affected_rows()) {
            mysqli_next_result($this->db->conn_id);// checar si se puede corregir esto 
            $result = $query->row();
            $id_req = $result->id_req;

            foreach ($productos as $prod) {

                $this->db->query("CALL guardar_mov(?, ?, ?)", array(
                    $id_req,
                    $prod["id_producto"],
                    $prod["cantidad"]
                ));
            }

            if ($this->db->affected_rows() > 0) {
                $obj["resultado"] = true;
                $obj["mensaje"] = "Se ha enviado el requerimiento";
            } else {
                $obj["resultado"] = false;
                $obj["mensaje"] = "Ha ocurrido un error";
            }
        }
        else{
            $obj["resultado"] = false;
            $obj["mensaje"] = "Ha ocurrido un error";
        }


        return $obj;
    }

    public function cargarRequerimientos($id_empleado){
        $query = $this->db->query("CALL ver_req_persona(?)", $id_empleado);

        return $query->result();
    }

    public function verDetalle($id_req){
        $query = $this->db->query("CALL detalle_req(?)", $id_req);

        return $query->result();
    }

    public function verDetallePdf($id_req){
        $query = $this->db->query("CALL detalle_req_pdf(?)", $id_req);

        return $query->result();
    }

    public function cargarTodos(){
        $query = $this->db->query("CALL cargar_req()");

        return $query->result();
    }
}
