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
            $id_req = $result->id_req; // con esta linea se obtiene lo retornado que es el ultimo id que inserta en el momento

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
                $obj["mensaje"] = "Ha ocurrido un error al ejecutar el query 2";
            }
        }
        else{
            $obj["resultado"] = false;
            $obj["mensaje"] = "Ha ocurrido un error al ejecutar el query 1";
        }


        return $obj;
    }

    public function cargarRequerimientos($id_empleado){
        $query = $this->db->query("CALL ver_req_persona(?)", $id_empleado);

        return $query->result();
    }

    public function cargarPendientes(){
        $query = $this->db->query("CALL cargar_req_pendientes()");

        return $query->result();
    }

    public function verDetalle($id_req){
        $query = $this->db->query("CALL detalle_req(?)", $id_req);

        return $query->result();
    }

    public function verDetallePdf($id_req){
        $query = $this->db->query("CALL detalle_req_pdf(?)", $id_req);

        if($query->num_rows() > 0){
            return $query->result();
        }
        else{
            $obj["resultado"] = true;
            return $obj;
        }

    }

    public function cargarTodos(){
        $query = $this->db->query("CALL cargar_req()");

        return $query->result();
    }

    public function actualizarCantidad($id_req, $id_prod, $cantidad){
        $this->db->query("CALL actualizar_cantidad(?, ?, ?)", array(
            $id_req,
            $id_prod,
            $cantidad
        ));

        if($this->db->affected_rows() > 0){
            $obj["resultado"] = true;
            $obj["mensaje"] = "Se ha modificado el producto";
        }
        else{
            $obj["resultado"] = false;
            $obj["mensaje"] = "Se ha producido un error";
        }

        return $obj;
    }

    public function aceptarRequerimiento($id_req){
        $query = $this->db->query("SELECT *FROM movimientos WHERE id_req = ? ", $id_req);

        $productos = $query->result();

        foreach($productos as $prod){
            $this->db->query("UPDATE productos SET saldo_actual = saldo_actual - ? WHERE id_prod = ?", array($prod->cantidad, $prod->id_prod));
        }
        
        $this->db->query("UPDATE requerimiento SET estatus = 'completo', fecha_entrega = NOW() where id_req = ?", $id_req);
        
        if($this->db->affected_rows() > 0){
            $obj["resultado"] = true;
            $obj["mensaje"] = "Se ha aceptado el requerimiento";
        }
        else{
            $obj["resultado"] = false;
            $obj["mensaje"] = "Se ha producido un error";
        }

        return $obj;
    }

    public function cargarGrafica(){
        $query = $this->db->query("CALL grafica_1()");

        return $query->result();
    }
}
