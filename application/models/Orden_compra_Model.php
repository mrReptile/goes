<?php

class Orden_compra_model extends CI_Model{
    
    public function guardarOrden($num_orden, $productos){
        
        foreach($productos as $prod){
            $this->db->query("CALL nueva_orden(?, ? ,?)", array( 
                $prod["id_producto"],
                $num_orden,
                $prod["cantidad"]
             ));
        }

        if($this->db->affected_rows() > 0){
            $obj["resultado"] = true;
            $obj["mensaje"] = "Se ha agregado la orden de compra";
        }
        else{
            $obj["resultado"] = false;
            $obj["mensaje"] = "Ha ocurrido un error al guardar los datos";
        }

        return $obj;

    }

    public function cargarOrdenes(){
        $query = $this->db->query("CALL ordenes_completas()");
        
        return $query->result();
    }

    public function verDetalle($num_orden){
        $query = $this->db->query("CALL detalle_orden(?)", $num_orden);
        
        return $query->result();
    }

}