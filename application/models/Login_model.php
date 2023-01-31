<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login_model extends CI_Model
{

    public function iniciarSesion($correo, $contrasenia)
    {
        $query = $this->db->query("CALL login(?, ?)", array($correo, $contrasenia));

        if ($query->num_rows() > 0) {
            $result = $query->row();
            if ($result->activo === "s") {
                $obj["mensaje"] = "Login correcto, usuario activo";
                $obj["login"] = true;
                $obj["idEmpleado"] = $result->idEmpleado;
                $obj["NumEmp"] = $result->NumEmp;
                $obj["Nombre"] = $result->Nombre;
                $obj["Apaterno"] = $result->Apaterno;
                $obj["Amaterno"] = $result->Amaterno;
                $obj["foto"] = $result->foto;
                $obj["tipo"] = $result->id_usuario;
                $obj["dir_nombre"] = $result->dir_nombre;
                $obj["dir_clave"] = $result->dir_clave;
                $obj["idArea"] = $result->idArea;
            } 
            else {
                $obj["mensaje"] = "Usuario inactivo";
                $obj["login"] = false;
            }
        } 
        else {
            $obj["mensaje"] = "Correo o contraseña incorrecta";
            $obj["login"] = false;
        }

        return $obj;
    }
}
