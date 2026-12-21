<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login_model extends CI_Model
{

    // Hash de una contraseña aleatoria descartada: solo sirve para que un correo
    // inexistente tarde lo mismo en responder que uno real
    const HASH_FALSO = '$2y$10$ymiZJqUYDHmO.J5c.V5v3uOlruBKf6Osx2PgzP9sy5QwJJ6n/pwWe';

    public function iniciarSesion($correo, $contrasenia)
    {
        // Mismo mensaje para correo inexistente o contraseña incorrecta, para no
        // revelar qué correos existen
        $obj = array("login" => false, "mensaje" => "Error en correo o contraseña");

        $query = $this->db->query("CALL login(?)", array($correo));
        $result = (is_object($query) && $query->num_rows() > 0) ? $query->row() : null;

        if (is_object($query)) {
            $query->free_result();
            $conn = $this->db->conn_id;
            while ($conn instanceof mysqli && mysqli_more_results($conn) && mysqli_next_result($conn)) {
                if ($r = mysqli_store_result($conn)) mysqli_free_result($r);
            }
        }

        if (!$result) {
            password_verify($contrasenia, self::HASH_FALSO);
            return $obj;
        }

        if (!password_verify($contrasenia, $result->contrasenia)) {
            return $obj;
        }

        // Solo se informa que esta inactivo si la contraseña es correcta
        if ($result->activo !== "s") {
            $obj["mensaje"] = "Usuario inactivo";
            return $obj;
        }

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
