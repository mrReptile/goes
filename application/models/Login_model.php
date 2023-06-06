<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login_model extends CI_Model
{

    public function iniciarSesion($correo, $contrasenia)
    {
        $query = $this->db->query("CALL login(?)", array($correo));

        if ($query->num_rows() > 0) {
            $result = $query->row();
			
			$encrypted = $result->contrasenia;
			$verify = password_verify($contrasenia, $encrypted); 
			
            if ($result->activo === "s") {
				if($verify){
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
					$obj["de_nombre"] = $result->de_nombre;
					$obj["de_clave"] = $result->de_clave;
					$obj["idArea"] = $result->idArea;
					$obj["Nuevo"] = $result->Nuevo;
				}
				else{
					$obj["mensaje"] = "Error en correo o contraseña";
				}
            } 
            else {
                $obj["mensaje"] = "Usuario inactivo";
                $obj["login"] = false;
            }
        } 
        else {
            $obj["mensaje"] = "Error en correo o contraseña";
            $obj["login"] = false;
        }

        return $obj;
    }
	
	public function nuevoPassword($password, $empleado){
		
		$query = $this->db->query("CALL cambiar_password(?, ?)", array($password, $empleado));
		
		if($this->db->affected_rows() > 0){
			$obj["resultado"] = true;
			$obj["mensaje"] = "Se ha modificado la contraseña, favor de hacer inicio de sesion";
		}
		else{
			$obj["resultado"] = false;
			$obj["mensaje"] = "Ha ocurrido un error";
		}
		
		return $obj;	
	}
}
