<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Usuarios_model extends CI_Model{

    public function cargarUsuarios(){
        $query = $this->db->query("CALL cargar_usuarios()");
        return $query->result();
    }

    public function detalleUsuario($id_usuario){

        $query = $this->db->query("CALL detalle_usuario( ? )", $id_usuario);

        return $query->row();
    }

    public function bajaUsuario($numEmp){

        $query = $this->db->query("CALL baja_empleado( ? )", $numEmp);

        if($this->db->affected_rows() > 0 ){
            $obj["mensaje"] = "Se ha modificado el usuario";
            $obj["resultado"] = true;
        }
        else{
            $obj["mensaje"] = "No se ha podido modificar el usuario";
            $obj["resultado"] = false;
        }

        return $obj;

    }

    public function activarUsuario($numEmp){

        $query = $this->db->query("CALL activar_empleado( ? )", $numEmp);

        if($this->db->affected_rows() > 0 ){
            $obj["mensaje"] = "Se ha modificado el usuario";
            $obj["resultado"] = true;
        }
        else{
            $obj["mensaje"] = "No se ha podido modificar el usuario";
            $obj["resultado"] = false;
        }

        return $obj;

    }

    public function cargarDirecciones(){

        $query = $this->db->query("CALL ver_direcciones()");
        
        return $query->result();

    }

    public function cargarDptos($idDireccion){

        $query = $this->db->query("CALL ver_departamento( ? )", $idDireccion);

        return $query->result();

    }

}