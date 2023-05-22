<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Bienes_model extends CI_Model
{
    var $table = 'bienes';
    var $columns = array("id_bien", "etiqueta", "descripcion", "serie", "fabricante", "modelo", "comentarios", "idEmpleado");
    var $order = array(null, "etiqueta", "descripcion", "serie", "fabricante", "modelo", null, null);

    public function makeQuery()
    {
        $this->db->select($this->columns);
        $this->db->from($this->table);

        //las siguientes lineas hacen que se pueda filtrar dependiendo del valor entrecomillado
        if (isset($_POST["search"]["value"])) {
            $this->db->like("etiqueta", $_POST["search"]["value"]);
            $this->db->or_like("descripcion", $_POST["search"]["value"]);
            $this->db->or_like("fabricante", $_POST["search"]["value"]);
        }
        if (isset($_POST["order"])) {
            $this->db->orer_by($this->columns[$_POST['order']['0']['etiqueta']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by("id_bien", "ASC");
        }
    }

    public function makeDatatable()
    {
        $this->makeQuery();
        if($_POST["length"] != -1){
            $this->db->limit($_POST["length"], $_POST["start"]);
        }
        $query = $this->db->get();

        return $query->result();
    }

    public function getFilteredData()
    {
        $this->makeQuery();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function getAllData(){
        $this->db->select("*");
        $this->db->from($this->table);

        return $this->db->count_all_results();
    }

    public function verDetalles($id_bien){
        $query = $this->db->query("CALL detalle_bien(?)", $id_bien);

        if($query->num_rows() > 0){

            $result = $query->row();
            
            $obj["id_bien"]       = $result->id_bien;
            $obj["id_categoria"]  = $result->id_cat;
            $obj["etiqueta"]      = $result->etiqueta;
            $obj["descripcion"]   = $result->descripcion;
            $obj["comentarios"]   = $result->comentarios;
            $obj["serie"]         = $result->serie;
            $obj["fabricante"]    = $result->fabricante;
            $obj["modelo"]        = $result->modelo;
            $obj["fecha_factura"] = $result->fecha_factura;
            $obj["factura"]       = $result->factura;
            $obj["proveedor"]     = $result->proveedor;
            $obj["orden_compra"]  = $result->orden_compra;
            $obj["idEmpleado"]    = $result->idEmpleado;
            $obj["ubicacion"]     = $result->ubicacion;
            $obj["observaciones"] = $result->observaciones;
            $obj["resguardante"]  = $result->resguardante;
        }

        return $obj;
    }

    public function cambioBien($id_bien, $idEmpleado, $idEmpleado_old, $observaciones){
        $query = $this->db->query("CALL cambio_bien(?, ?)", array($id_bien, $idEmpleado));

        if($this->db->affected_rows() > 0){
            $this->db->query("CALL guardar_historial(?, ?, ?, ?)", array($id_bien, $idEmpleado, $idEmpleado_old, $observaciones));

            if($this->db->affected_rows() > 0 ){
                $obj["mensaje"] = "Se ha cambiado el resguardo";
            }
            else{
                $obj["mensaje"] = "Error al guardar en el historial";
            }
        }
        else
            $obj["mensaje"] = "El empleado es el mismo que el actual de resguardo";

        return $obj;
    }

    public function bienesEmpleado($idEmpleado){
        $query = $this->db->query("CALL bienes_empleado(?)", $idEmpleado);

        return $query->result();
    }

    public function cargarHistorial(){
        $query = $this->db->query("CALL historial_cambios()");

        return $query->result();
    }

    public function transferirBienes($obs, $nuevo_resguardo, $carrito_bienes){

        $query = $this->db->query("CALL guardar_historial_completo(?)", $obs);

        if($this->db->affected_rows() > 0){
            mysqli_next_result($this->db->conn_id); //cierre de conexión
            
            $result = $query->row();
            $id_historial = $result->id_historial;

            foreach($carrito_bienes as $carrito){
                $this->db->query("CALL guardar_mov_bienes(?, ?, ?, ?)", array(
                    $carrito["id_bien"],
                    $id_historial,
                    $carrito["idEmpleado"],
                    $nuevo_resguardo[0]["idEmpleado"]
                ));
            }

            if($this->db->affected_rows() > 0){
                mysqli_next_result($this->db->conn_id); //cierre de conexión

                foreach($carrito_bienes as $carrito){
                    $this->db->query("CALL cambiar_bienes(?, ?)", array(
                        $nuevo_resguardo[0]["idEmpleado"],
                        $carrito["id_bien"]
                    ));
                }

                $obj["result"] = true;
                $obj["mensaje"] = "Se han cambiado los bienes";
            }
            else{
                $obj["result"] = false;
                $obj["mensaje"] = "Error al guardar los bienes";
            }
        }
        else{
            $obj["result"] = false;
            $obj["mensaje"] = "Error al guardar historial";
        }

        return $obj;
    }
}
