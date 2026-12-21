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

    // Solo se puede ajustar un pedido que sigue en proceso, con cantidad entera >= 1
    public function actualizarCantidad($id_req, $id_prod, $cantidad){
        $obj = array("resultado" => false, "mensaje" => "Se ha producido un error");

        $pedido = $this->db->query("SELECT estatus FROM requerimiento WHERE id_req = ?", array($id_req))->row();
        if (!$pedido || $pedido->estatus !== 'proceso') {
            $obj["mensaje"] = "Este requerimiento ya fue atendido; no se puede modificar";
            return $obj;
        }

        $this->db->query("CALL actualizar_cantidad(?, ?, ?)", array($id_req, $id_prod, (int) $cantidad));
        $this->liberarResultados();

        if($this->db->affected_rows() > 0){
            $obj["resultado"] = true;
            $obj["mensaje"] = "Se ha modificado la cantidad";
        }
        else{
            $obj["mensaje"] = "No hubo cambios en la cantidad";
        }

        return $obj;
    }

    // Entrega el pedido y descuenta existencias, todo o nada:
    //  - solo si sigue en 'proceso' (evita descontar dos veces con doble clic o dos administradores)
    //  - solo si hay existencias suficientes de cada producto (no deja saldos negativos)
    public function aceptarRequerimiento($id_req){
        $obj = array("resultado" => false, "mensaje" => "Se ha producido un error");

        $this->db->trans_begin();

        // Bloquea el pedido mientras se procesa
        $pedido = $this->db->query("SELECT estatus FROM requerimiento WHERE id_req = ? FOR UPDATE", array($id_req))->row();
        if (!$pedido || $pedido->estatus !== 'proceso') {
            $this->db->trans_rollback();
            $obj["mensaje"] = "Este requerimiento ya fue atendido";
            return $obj;
        }

        $productos = $this->db->query(
            "SELECT m.id_prod, m.cantidad, p.clave, p.saldo_actual
               FROM movimientos m JOIN productos p ON p.id_prod = m.id_prod
              WHERE m.id_req = ? FOR UPDATE", array($id_req))->result();

        foreach ($productos as $prod) {
            if ((int) $prod->cantidad > (int) $prod->saldo_actual) {
                $this->db->trans_rollback();
                $obj["mensaje"] = "No hay existencias suficientes de " . $prod->clave
                    . " (pedido: " . (int) $prod->cantidad . ", existencia: " . (int) $prod->saldo_actual
                    . "). Ajuste la cantidad antes de aceptar.";
                return $obj;
            }
        }

        foreach ($productos as $prod) {
            $this->db->query("UPDATE productos SET saldo_actual = saldo_actual - ? WHERE id_prod = ?", array($prod->cantidad, $prod->id_prod));
        }
        $this->db->query("UPDATE requerimiento SET estatus = 'completo', fecha_entrega = NOW() WHERE id_req = ? AND estatus = 'proceso'", array($id_req));

        if ($this->db->affected_rows() > 0 && $this->db->trans_status()) {
            $this->db->trans_commit();
            $obj["resultado"] = true;
            $obj["mensaje"] = "Se ha aceptado el requerimiento";
        } else {
            $this->db->trans_rollback();
        }

        return $obj;
    }

    // Libera los resultados extra que deja un CALL (evita "Commands out of sync")
    private function liberarResultados()
    {
        $conn = $this->db->conn_id;
        while ($conn instanceof mysqli && $conn->more_results() && $conn->next_result()) {
            if ($r = $conn->store_result()) $r->free();
        }
    }

    public function cargarGrafica(){
        $query = $this->db->query("CALL grafica_1()");

        return $query->result();
    }
}
