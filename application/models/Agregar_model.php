<?php

class Agregar_model extends CI_Model{

    public function alta_usuario($data){
        $query = $this->db->query("CALL alta_usuario(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", array(
                $data["numEmp"],
                $data["direccion"],
                $data["nombre"],
                $data["apaterno"],
                $data["amaterno"],
                $data["depto"],
                $data["puesto"],
                $data["imagen"],
                $data["plaza"],
                $data["usuario"],
                $data["correo"],
                $data["area"]
        ));

        if($this->db->affected_rows() > 0){
            $obj["resultado"] = true;
            $obj["mensaje"]  = "Se ha registrado correctamente";
        }
        else{
            $obj["resultado"] = false;
            $obj["mensaje"] = "No se ha podido registrar el usuario";
        }

        return $obj;
    }

}