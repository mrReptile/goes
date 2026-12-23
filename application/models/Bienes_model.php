<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Bienes_model extends CI_Model
{
    var $table = 'bienes';
    var $columns = array("id_bien", "etiqueta", "descripcion", "serie", "fabricante", "modelo", "comentarios", "idEmpleado");
    var $order = array(null, "etiqueta", "descripcion", "serie", "fabricante", "modelo", null, null);

    //modificado
    public function makeQuery()
    {
        //las siguientes lineas hacen que se pueda filtrar dependiendo del valor entrecomillado
        if (isset($_POST["search"]["value"])) {
            
            $this->db->select('*');
            $this->db->from("(select * from bienes where activo = 1) as filter");
            $this->db->like('filter.descripcion', strtoupper($_POST["search"]["value"]));
            $this->db->or_like('filter.etiqueta', strtoupper($_POST["search"]["value"]));
            $this->db->or_like('filter.fabricante', strtoupper($_POST["search"]["value"]));
        }
    }

    //original 
    // public function makeQuery()
    // {
    //     $this->db->select($this->columns);
    //     $this->db->from($this->table);

    //     //las siguientes lineas hacen que se pueda filtrar dependiendo del valor entrecomillado
    //     if (isset($_POST["search"]["value"])) {
    //         $this->db->like("descripcion", strtoupper($_POST["search"]["value"]));
    //         $this->db->or_like("etiqueta", strtoupper($_POST["search"]["value"]));
    //         $this->db->or_like("fabricante", strtoupper($_POST["search"]["value"]));
    //         $this->db->where("activo", 0);
    //     }
    //     if (isset($_POST["order"])) {
    //         $this->db->orer_by($this->columns[$_POST['order']['0']['etiqueta']], $_POST['order']['0']['dir']);
    //     } else {
    //         $this->db->order_by("id_bien", "ASC");
    //     }
    // }

    public function makeDatatable()
    {
        $this->makeQuery();
        if ($_POST["length"] != -1) {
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

    public function getAllData()
    {
        $this->db->select("*");
        $this->db->from($this->table);

        return $this->db->count_all_results();
    }

    public function verDetalles($id_bien)
    {
        $query = $this->db->query("CALL detalle_bien(?)", $id_bien);

        if ($query->num_rows() > 0) {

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

    public function bienesEmpleado($idEmpleado)
    {
        $query = $this->db->query("CALL bienes_empleado(?)", $idEmpleado);

        return $query->result();
    }

    public function bienesPdf($idEmpleado){
        $query = $this->db->query("CALL bienes_empleado_pdf(?)", $idEmpleado);

        if($query->num_rows() > 0){
            $obj["result"] = true;
            $obj["data"] = $query->result();
        }
        else{
            $obj["result"] = false;
        }

        return $obj;
    }

    public function cargarHistorial()
    {
        $query = $this->db->query("CALL cargar_historial_bienes()");

        return $query->result();
    }

    public function transferirBienes($obs, $nuevo_resguardo, $carrito_bienes)
    {

        $query = $this->db->query("CALL guardar_historial_completo(?)", $obs);

        if ($this->db->affected_rows() > 0) {
            mysqli_next_result($this->db->conn_id); //cierre de conexión

            $result = $query->row();
            $id_historial = $result->id_historial;

            foreach ($carrito_bienes as $carrito) {
                $this->db->query("CALL guardar_mov_bienes(?, ?, ?, ?)", array(
                    $carrito["id_bien"],
                    $id_historial,
                    $carrito["idEmpleado"],
                    $nuevo_resguardo[0]["idEmpleado"]
                ));
            }

            if ($this->db->affected_rows() > 0) {
                mysqli_next_result($this->db->conn_id); //cierre de conexión

                foreach ($carrito_bienes as $carrito) {
                    $this->db->query("CALL cambiar_bienes(?, ?)", array(
                        $nuevo_resguardo[0]["idEmpleado"],
                        $carrito["id_bien"]
                    ));
                }

                $obj["result"] = true;
                $obj["mensaje"] = "Se han cambiado los bienes";
            } else {
                $obj["result"] = false;
                $obj["mensaje"] = "Error al guardar los bienes";
            }
        } else {
            $obj["result"] = false;
            $obj["mensaje"] = "Error al guardar historial";
        }

        return $obj;
    }

    public function detalleHistorial($id_historial)
    {
        $query = $this->db->query('CALL cargar_detalle_historial(?)', $id_historial);

        if ($query->num_rows() > 0) {
            $result = $query->row();

            $obj["result"]            = true;
            $obj["mensaje"]           = "Consulta correcta";
            $obj["id_historial"]      = $result->id_historial;
            $obj["fecha"]             = $result->fecha;
            $obj["observaciones"]     = isset($result->obs_historial)
                ? $result->obs_historial   // base reconstruida (database/inventario.sql)
                : $result->observaciones;  // base original de produccion
            $obj["datos_bienes"]      = $query->result();
        } else {
            $obj["result"] = false;
            $obj["mensaje"] = "Error al consultar la información";
        }

        return $obj;
    }

    public function detallePdf($id_historial)
    {
        $query = $this->db->query("CALL cargar_detalle_historial(?)", $id_historial);

        if ($query->num_rows() > 0) {
            $obj["resultado"] = true;
            $obj["datos"] = $query->result();
        } else {
            $obj["resultado"] = false;
        }

        return $obj;
    }

    public function transferirBienesCompletos($nuevo_resguardo, $empleado_anterior, $obs)
    {

        $obj["result"] = false;
        $obj["mensaje"] = "Error al transferir los bienes";
        $bienes = array();

        $query = $this->db->query("CALL bienes_empleado(?)", $empleado_anterior);

        if ($query->num_rows() > 0) {

            foreach ($query->result_array() as $row) {
                $bienes[] = $row['id_bien'];
            }

            mysqli_next_result($this->db->conn_id); //cierre de conexión

            $query = $this->db->query("CALL guardar_historial_completo(?)", $obs);
            $result = $query->row();
            $id_historial = $result->id_historial;

            mysqli_next_result($this->db->conn_id);

            foreach ($bienes as $bien) {
                $query = $this->db->query("CALL guardar_mov_bienes(?, ?, ?, ?)", array(
                    $bien,
                    $id_historial,
                    $empleado_anterior,
                    $nuevo_resguardo[0]["idEmpleado"]
                ));
            }

            mysqli_next_result($this->db->conn_id);

            foreach ($bienes as $bien) {
                $query = $this->db->query("CALL cambiar_bienes(?, ?)", array(
                    $nuevo_resguardo[0]["idEmpleado"],
                    $bien
                ));
            }

            if ($this->db->affected_rows() > 0) {
                $obj["result"] = True;
                $obj["mensaje"] = "Se han transferido los bienes";
            }
        } else {
            $obj["result"] = false;
            $obj["mensaje"] = "El usuario no tiene ningún resguardo";
        }

        return $obj;
    }

    public function bajaBien($id_bien, $comentarios){
        $this->db->query("CALL baja_bien(?, ?)", array(
            $id_bien, $comentarios
            ));

        if($this->db->affected_rows() > 0){
            $obj["result"] = true;
            $obj["mensaje"] = "Se ha eliminado el bien";
        }
        else{
            $obj["result"] = false;
            $obj["mensaje"] = "Ha ocurrido un error";
        }

        return $obj;
    }

    public function agregarResguardo($categoria, $etiqueta, $descripcion, $comentarios, 
                                     $serie, $fabricante, $modelo, $fecha_factura, $factura, 
                                     $proveedor, $orden_compra, $id_empleado, $ubicacion, $observaciones
                                     ){
        $query = $this->db->query("CALL agregar_bien(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", array(
            $categoria,
            $etiqueta,
            strtoupper($descripcion),
            strtoupper($comentarios),
            strtoupper($serie),
            strtoupper($fabricante),
            strtoupper($modelo),
            $fecha_factura,
            $factura,
            strtoupper($proveedor),
            $orden_compra,
            $id_empleado,
            strtoupper($ubicacion),
            strtoupper($observaciones)
        ));

        if($this->db->affected_rows() > 0){
            $obj["result"] = true;
            $obj["mensaje"] = "Se ha guardado los bienes";
        }
        else{
            $obj["result"] = false;
            $obj["mensaje"] = "No se han guardado los bienes";
        }
        

        return $obj;
    }

    public function categoriaBienes(){
        $query = $this->db->query("CALL categoria_bienes() ");

        return $query->result();
    }

    public function modificarBien($data){
        $this->db->query('CALL modificar_bien(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', array(
            $data["id_bien"],
            strtoupper($data['etiqueta']),
            $data['categoria'],
            strtoupper($data['descripcion']),
            strtoupper($data['comentarios']),
            strtoupper($data['fabricante']), 
            strtoupper($data['modelo']), 
            strtoupper($data['serie']),
            strtoupper($data['factura']),
            $data['fecha_factura'],
            strtoupper($data['proveedor']), 
            strtoupper($data['orden_compra']),
            strtoupper($data['ubicacion']),
            strtoupper($data['observaciones'])
        ));

        if($this->db->affected_rows() > 0){
            $obj["result"] = true;
            $obj["mensaje"] = "Se ha modificado el bien";
        }
        else{
            $obj["result"] = false;
            $obj["mensaje"] = "No se ha modificado el bien";
        }

        return $obj;
    }
}
