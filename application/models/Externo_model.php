<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Externo_model extends CI_Model
{

    public function enviarGeq($data, $descripcion)
    {
        $query = $this->db->query("CALL alta_externo_geq(?, ?, ?, ?, ?, ?, ?, ?)", array(
            $data["id_empleado"],
            $data["presupuesto"],
            $data["justificacion"],
            $data["estatus"],
            $data["nombreC"],
            $data["numeroC"],
            $data["area"],
            $data["archivo"]
        ));

        if ($this->db->affected_rows() > 0) {
            mysqli_next_result($this->db->conn_id); // checar si se puede corregir esto 

            $result = $query->row();
            $idExterno = $result->idExterno; // con esta linea se obtiene lo retornado que es el ultimo id que inserta en el momento

            foreach ($descripcion as $desc) {

                $this->db->query("CALL guardar_desc(?, ?)", array(
                    $idExterno,
                    $desc["contenido"]
                ));
            }

            if ($this->db->affected_rows() > 0) {
                $obj["resultado"] = true;
                $obj["mensaje"] = "Se ha enviado el requerimiento";
            } else {
                $obj["resultado"] = false;
                $obj["mensaje"] = "Ha ocurrido un error al ejecutar el query 2";
            }
        } else {
            $obj["resultado"] = true;
            $obj["mensaje"] = "Ha ocurrido un error al ejecutar el query 1";
        }

        return $obj;
    }

    public function enviarFiprotur($data, $descripcion)
    {
        $query = $this->db->query("CALL alta_externo_fiprotur(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", array(
            $data["id_empleado"],
            $data["presupuesto"],
            $data["justificacion"],
            $data["estatus"],
            $data["nombreC"],
            $data["numeroC"],
            $data["reunion"],
            $data["proyecto"],
            $data["area"],
            $data["archivo"]
        ));

        if ($this->db->affected_rows() > 0) {
            mysqli_next_result($this->db->conn_id); // checar si se puede corregir esto 

            $result = $query->row();
            $idExterno = $result->idExterno; // con esta linea se obtiene lo retornado que es el ultimo id que inserta en el momento

            foreach ($descripcion as $desc) {

                $this->db->query("CALL guardar_desc(?, ?)", array(
                    $idExterno,
                    $desc["contenido"]
                ));
            }

            if ($this->db->affected_rows() > 0) {
                $obj["resultado"] = true;
                $obj["mensaje"] = "Se ha enviado el requerimiento";
            } else {
                $obj["resultado"] = false;
                $obj["mensaje"] = "Ha ocurrido un error al ejecutar el query 2";
            }
        } else {
            $obj["resultado"] = true;
            $obj["mensaje"] = "Ha ocurrido un error al ejecutar el query 1";
        }

        return $obj;
    }

    public function cargarDatos($idEmpleado)
    {
        $query = $this->db->query("CALL externo_persona(?)", $idEmpleado);

        return $query->result();
    }

    public function cargarTodos()
    {
        $query = $this->db->query("CALL externo_todos()");

        return $query->result();
    }

    public function cargarDetalle($folio)
    {
        $query = $this->db->query("CALL cargar_detalle_externo(?)", $folio);

        if ($query->num_rows() > 0) {
            $result = $query->row();

            $obj["mensaje"]         = "Consulta correcta";
            $obj["idExterno"]       = $result->idExterno;
            $obj["idEmpleado"]      = $result->idEmpleado;
            $obj["presupuesto"]     = $result->presupuesto;
            $obj["justificacion"]   = $result->justificacion;
            $obj["fecha_recibido"]  = $result->fecha_recibido_formato;
            $obj["fecha_revisado"]  = $result->fecha_revisado;
            $obj["fecha_aprobado"]  = $result->fecha_aprobado;
            $obj["estatus"]         = $result->estatus;
            $obj["nombre_empleado"] = $result->nombre_empleado;
            $obj["tipo"]            = $result->tipo;
            $obj["nombre_contacto"] = $result->nombre_contacto;
            $obj["numero_contacto"] = $result->numero_contacto;
            $obj["idArea"]          = $result->idArea;
            $obj["idServicio"]      = $result->idServicio;
            $obj["archivo"]         = $result->archivo;
            $obj["obs"]             = $result->observaciones;
            $obj["descripcion"]     = $query->result();
        }

        return $obj;
    }

    public function cargarProyectos()
    {
        $query = $this->db->query("CALL ver_catalogo_fiprotur()");

        return $query->result();
    }

    public function verDetallePdf($id_externo)
    {
        $query = $this->db->query("CALL cargar_detalle_externo(?)", $id_externo);

        if ($query->num_rows() > 0) {
            $obj["resultado"] = true;
            $obj["data"] = $query->result();

            mysqli_next_result($this->db->conn_id);

            $query_2 = $this->db->query("CALL cargar_cuentas(?)", $id_externo);

            if($query_2->num_rows >= 0)
                $obj["cuentas"] = $query_2->result();
        } else {
            $obj["resultado"] = false;
        }

        return $obj;
    }

    public function cargarAreas()
    {
        $query = $this->db->query("CALL ver_areas()");

        return $query->result();
    }

    public function consultaArea($idArea)
    {
        if ($idArea == 4)
            $query = $this->db->query("CALL consulta_area_revisado()");
        else
            $query = $this->db->query("CALL consulta_area(?)", $idArea);

        return $query->result();
    }

    public function rechazarExterno($folio, $obs)
    {
        $query = $this->db->query("CALL rechazar_externo(?, ?)", array($folio, $obs));

        if ($this->db->affected_rows() > 0) {
            $obj["resultado"] = true;
            $obj["mensaje"] = "Se ha rechazado el requerimiento";
        } else {
            $obj["resultado"] = false;
            $obj["mensaje"] = "No se ha rechazado el requerimiento";
        }

        return $obj;
    }

    public function revisarExterno($folio)
    {
        if($_SESSION["idArea"] == 5)
            $query = $this->db->query("CALL aprobar_externo(?)", $folio);
        else
            $query = $this->db->query("CALL revisar_externo(?)", $folio);

        if ($this->db->affected_rows() > 0) {
            // El área 5 aprueba directamente al revisar
            $obj["mensaje"] = $_SESSION["idArea"] == 5 ? "Se ha aprobado el requerimiento" : "Se ha revisado el requerimiento";
            $obj["resultado"] = true;
        } else {
            $obj["mensaje"] = "Error al revisar el requerimiento";
            $obj["resultado"] = false;
        }

        return $obj;
    }

    public function aprobarExterno($folio, $cuentas)
    {
        $query = $this->db->query("CALL aprobar_externo(?)", $folio);

        if ($this->db->affected_rows() > 0) {
            foreach ($cuentas as $cuenta) {
                $this->db->query("CALL aprobar_cuentas(?, ?, ?)", array(
                    $folio,
                    $cuenta["cuenta"],
                    $cuenta["monto"]
                ));

                if ($this->db->affected_rows() > 0) {
                    $obj["mensaje"] = "Se ha aprobado el requerimiento";
                    $obj["resultado"] = true;
                } else {
                    $obj["mensaje"] = "Error al agregar las cuentas";
                    $obj["resultado"] = false;
                }
            }
        } else {
            $obj["resultado"] = false;
            $obj["mensaje"] = "Error al aprobar el requerimiento";
        }

        return $obj;
    }

    public function cargarRechazado($idEmpleado)
    {
        $query = $this->db->query("CALL externo_persona_rechazado(?)", $idEmpleado);

        return $query->result();
    }

    public function reEnviar($data, $descripcion)
    {
        $query = $this->db->query("CALL update_externo(?, ?, ?, ?, ?, ?, ?, ?)", array(
            $data["folio"],
            $data["area"],
            $data["presupuesto"],
            $data["justificacion"],
            $data["estatus"],
            $data["nombreC"],
            $data["numeroC"],
            $data["archivo"]
        ));

        if ($this->db->affected_rows() >= 0) {
            foreach ($descripcion as $desc) {
                $this->db->query("CALL update_descripcion_externo(?, ?)", array(
                    $desc["id"],
                    $desc["desc"]
                ));
            }

            if ($this->db->affected_rows() >= 0) {
                $obj["resultado"] = true;
                $obj["mensaje"] = "Se ha reenviado el requerimiento";
            } 
            else {
                $obj["result"] = false;
                $obj["mensaje"] = "Error al ejecutar el query 2";
            }
        } else {
            $obj["resultado"] = false;
            $obj["mensaje"] = "Error al ejecutar el query 1";
        }

        return $obj;
    }

    public function reEnviarFiprotur($data, $descripcion)
    {
        $query = $this->db->query("CALL update_externo_fiprotur(?, ?, ?, ?, ?, ?, ?, ?, ?)", array(
            $data["folio"],
            $data["area"],
            $data["proyecto"],
            $data["presupuesto"],
            $data["justificacion"],
            $data["estatus"],
            $data["nombreC"],
            $data["numeroC"],
            $data["archivo"]
        ));

        if ($this->db->affected_rows() >= 0) {
            foreach ($descripcion as $desc) {
                $this->db->query("CALL update_descripcion_externo(?, ?)", array(
                    $desc["id"],
                    $desc["desc"]
                ));
            }

            if ($this->db->affected_rows() >= 0) {
                $obj["resultado"] = true;
                $obj["mensaje"] = "Se ha reenviado el requerimiento";
            } 
            else {
                $obj["result"] = false;
                $obj["mensaje"] = "Error al ejecutar el query 2";
            }
        } else {
            $obj["resultado"] = false;
            $obj["mensaje"] = "Error al ejecutar el query 1";
        }

        return $obj;
    }

    public function aprobacionFinal($folio){
        $query = $this->db->query("CALL aprobacion_final(?)", $folio);

        if($this->db->affected_rows() > 0){
            $obj["resultado"] = true;
            $obj["mensaje"] = "Se ha aporbado el requerimiento";
        }
        else{
            $obj["resultado"] = false;
            $obj["mensaje"] = "No se ha aprobado el requerimiento";
        }

        return $obj;
    }

    public function graficaAdmvos(){
        $query = $this->db->query("CALL grafica_admvos()");

        return $query->result();
    }

    public function admvosTotal(){
        $query = $this->db->query("CALL grafica_2()");

        return $query->result();
    }

    public function cargarHistorialArea($id_area){
        $query = $this->db->query("CALL cargar_historial_area(?)", $id_area);

        return $query->result();
    }

    /* ------------------------------------------------------------------
     * Validaciones de acceso por folio (solo lectura, usan los mismos
     * procedimientos que las pantallas). Despues de cada CALL se liberan
     * los resultados para evitar "Commands out of sync" en el siguiente CALL.
     * ------------------------------------------------------------------ */

    private function liberarResultados($query)
    {
        if (is_object($query)) {
            $query->free_result();
        }
        $conn = $this->db->conn_id;
        while ($conn instanceof mysqli && mysqli_more_results($conn) && mysqli_next_result($conn)) {
            if ($r = mysqli_store_result($conn)) {
                mysqli_free_result($r);
            }
        }
    }

    // Devuelve idExterno, idEmpleado (solicitante), idArea y estatus del folio, o null si no existe
    public function datosAcceso($folio)
    {
        $query = $this->db->query("CALL cargar_detalle_externo(?)", array($folio));
        $row = (is_object($query) && $query->num_rows() > 0) ? $query->row() : null;
        $this->liberarResultados($query);

        if (!$row) {
            return null;
        }

        return (object) array(
            'idExterno'  => $row->idExterno,
            'idEmpleado' => $row->idEmpleado,
            'idArea'     => $row->idArea,
            'estatus'    => $row->estatus,
        );
    }

    private function folioEnLista($sql, $params, $folio, $estatus = null)
    {
        $query = $this->db->query($sql, $params);
        $encontrado = false;

        if (is_object($query)) {
            foreach ($query->result() as $r) {
                $id = isset($r->idExterno) ? $r->idExterno : (isset($r->folio) ? $r->folio : null);
                if ((string) $id !== (string) $folio) {
                    continue;
                }
                if ($estatus === null || (isset($r->estatus) && in_array($r->estatus, (array) $estatus, true))) {
                    $encontrado = true;
                    break;
                }
            }
        }

        $this->liberarResultados($query);
        return $encontrado;
    }

    // El folio esta en la bandeja "Pendientes" del area (misma logica que consultaArea)
    public function enPendientesArea($idArea, $folio, $estatus = null)
    {
        if ($idArea == 4) {
            return $this->folioEnLista("CALL consulta_area_revisado()", array(), $folio, $estatus);
        }
        return $this->folioEnLista("CALL consulta_area(?)", array($idArea), $folio, $estatus);
    }

    public function enHistorialArea($idArea, $folio)
    {
        return $this->folioEnLista("CALL cargar_historial_area(?)", array($idArea), $folio);
    }

    public function enRechazadosEmpleado($idEmpleado, $folio)
    {
        return $this->folioEnLista("CALL externo_persona_rechazado(?)", array($idEmpleado), $folio);
    }

    public function eliminarExterno($folio){
        $query = $this->db->query("call eliminar_externo(?)", $folio);

        if($this->db->affected_rows() > 0){
            $obj["mensaje"] = "Se ha eliminado el requerimiento";
        }
        else{
            $obj["mensaje"] = "Ha ocurrido un error al eliminar el requerimiento";
        }

        return $obj;
    }
}
