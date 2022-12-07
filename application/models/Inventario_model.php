<?php

class Inventario_model extends CI_Model {

    public function cargarDatos(){
        $query = $this->db->query("CALL inventario_completo()");
        return $query->result();
    }

    public function cargarActivos(){
        $query = $this->db->query("CALL inventario_activo()");
        return $query->result();
    }

    public function cargarInactivos(){
        $query = $this->db->query("CALL inventario_inactivo()");
        return $query->result();
    }

    public function detalleProducto($id_producto){
        $query = $this->db->query("CALL detalle_producto(?)", $id_producto);
        if($query->num_rows() > 0){
            $result = $query->row();
            
            $obj["mensaje"] = "consulta exitosa";
            $obj["id_prod"] = $result->id_prod;
            $obj["clave"] = $result->clave;
            $obj["descripcion"] = $result->descripcion;
            $obj["tipo_unidad"] = $result->tipo_unidad;
            $obj["saldo_actual"] = $result->saldo_actual;
            $obj["activo"] = $result->activo;
            $obj["id_cat"] = $result->id_cat;
            $obj["nombre"] = $result->nombre;
        }

        return $obj;
    }

    public function cargarCat(){
        $query = $this->db->query("CALL ver_categorias()");
        return $query->result();
    }

    public function modificarProducto($data){

        // orden de los datos:
        // 1.) id_prod
        // 2.) clave
        // 3.) descripcion
        // 4.) tipo_unidad
        // 5.) saldo_actual
        // 6.) id_cat

        $this->db->query("CALL modificar_producto(?, ?, ?, ?, ?, ?)", array( $data["id_prod"], $data["clave"], $data["descripcion"], $data["unidad"], $data["saldo"], $data["categoria"] ) );

        if($this->db->affected_rows() >= 0 ){
            $obj["mensaje"] = "Se ha modificado el producto";
            $obj["resultado"] = true;
        }
        else if($this->db->error()){
            $obj["mensaje"] = "Ha ocurrido un error al modificar el producto";
            $obj["resultado"] = false;
            $this->session->set_flashdata("mensaje_error", $obj["mensaje"]);
        }

        //La siguiente linea ayuda a que se puedan sincronizar los queries+
        //puede desactivarse solo se usa para lo antes mencionado
        //mysqli_next_result($this->db->conn_id);
        return $obj;

    }

    public function activarProducto($id_prod){
        $this->db->query("CALL activar_producto(?)", $id_prod);

        if($this->db->affected_rows() > 0){
            $obj["resultado"] = true;
            $obj["mensaje"] = "Se ha activado el producto";
        }
        else{
            $obj["resultado"] = false;
            $obj["mensaje"] = "No se ha podido activar el producto";
        }

        return $obj;
    }

    public function bajaProducto($id_prod){
        $this->db->query("CALL baja_producto(?)", $id_prod);

        if($this->db->affected_rows() > 0){
            $obj["resultado"] = true;
            $obj["mensaje"] = "Se ha dado de baja el producto";
        }
        else{
            $obj["resultado"] = false;
            $obj["mensaje"] = "No se ha podido dar de baja el producto";
        }

        return $obj;
    }

    public function altaProducto($data){
        $query = $this->db->query("CALL alta_producto(?, ?, ?, ?, ?, ?)", array(
            $data["num_orden"],
            $data["clave"], 
            $data["desc"], 
            $data["categoria"], 
            $data["tipo_unidad"], 
            $data["cantidad"]
        ));

        if( $this->db->affected_rows() > 0 ){
            $obj["resultado"] = true;
            $obj["mensaje"] = "Se ha registrado el producto";
        }
        else{
            $obj["resultado"] = false;
            $obj["mensaje"] = "No se ha podido registrar el producto";
        }

        //La siguiente linea ayuda a que se puedan sincronizar los queries -
        //puede desactivarse solo se usa para lo antes mencionado
        //mysqli_next_result($this->db->conn_id);
        return $obj;
    }

}