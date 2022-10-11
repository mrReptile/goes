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

        if($this->db->affected_rows > 0){
            $obj["resultado"] = true;
            $obj["mensaje"] = "Se ha agregado la orden de compra";
        }
        else{
            $obj["resultado"] = false;
            $obj["mensaje"] = "Ha ocurrido un error";
        }

        return $obj;

    }

}