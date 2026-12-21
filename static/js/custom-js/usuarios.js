var tabla;

$(document).ready(function () {
	tabla = $("#tabla").DataTable({
		language: {
			url: "https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
		},
	});

	cargar_usuarios();
    cambio_select();
	cargar_imagen();

	cargar_areas();
});

function cargar_usuarios() {
	$.ajax({
		url: base_url + "sistema/Usuarios_sistema/cargar_usuarios",
		datatype: "json",
		success: function (obj) {
			tabla.clear().draw();

			$.each(obj, function (i, elemento) {
				if (elemento.activo == "n") {
					tabla.row
						.add([
							esc(elemento.NumEmp),
							esc(elemento.Nombre),
							esc(elemento.Apaterno) + " " + esc(elemento.Amaterno), // mismas columnas que los activos
							esc(elemento.puesto),
							'<button class="btn btn-danger" data-toggle="modal" data-target="#activar" onclick="confirmar_alta(\'' +
								escJs(elemento.NumEmp) +
								'\')"><i class="fa-solid fa-x"></i></button>',
							'<button class="btn btn-warning" data-toggle="modal" data-target="#editar" onclick="cargar_detalles(' +
								escNum(elemento.idEmpleado) +
								')"><i class="fa-solid fa-edit"></i></button>',
						]);
				} else if (elemento.activo == "s") {
					tabla.row
						.add([
							esc(elemento.NumEmp),
							esc(elemento.Nombre),
							esc(elemento.Apaterno) + " " + esc(elemento.Amaterno),
							esc(elemento.puesto),
							'<button class="btn btn-success" data-toggle="modal" data-target="#baja" onclick="confirmar_baja(\'' +
								escJs(elemento.NumEmp) +
								'\')"><i class="fa-solid fa-check"></i></button>',
							'<button class="btn btn-warning" data-toggle="modal" data-target="#editar" onclick="cargar_detalles(' +
								escNum(elemento.idEmpleado) +
								')"><i class="fa-solid fa-edit"></i></button>',
						]);
				}
			});
			tabla.draw(); // una sola vez, despues de agregar todas las filas
			// una vez cargados los datos, se manda a llenar los selects que tenga el modal
			cargar_direcciones();
		},
	});
}

function cargar_detalles(id_usuario) {
	$.ajax({
		url: base_url + "sistema/usuarios_sistema/detalle_usuario",
		datatype: "json",
		method: "post",
		data: { id_usuario: id_usuario },
		success: function (obj) {
			$("#num_modal").val(obj.NumEmp);
			$("#nombre_modal").val(obj.Nombre);
			$("#apaterno_modal").val(obj.Apaterno);
			$("#amaterno_modal").val(obj.Amaterno);
			$("#puesto_modal").val(obj.puesto);
			$("#image_name").val(obj.foto);
			$("#plaza_modal").val(obj.plaza);
			$("#correo_modal").val(obj.email);
			nueva_img(obj.foto);		
			cargar_dptos(obj.idDireccion, obj.idDepto);

			//para mostrar el valor que contiene el usuario se usa lo siguiente
			//de esta forma en el select se resalta el valor que tiene el usuario
			document.getElementById("direccion_modal").value = obj.idDireccion;
			document.getElementById("nivel_usuario").value = obj.id_usuario;
			document.getElementById("area_usuario").value = obj.idArea;
			
			//Con este comando se le otorga el valor del id del empleado al boton
			document.form_alta.btn_alta.value = id_usuario;
		},
	});
}

function cargar_dptos(idDireccion, idDepto) {
	$.ajax({
		url: base_url + "sistema/usuarios_sistema/cargar_dptos",
		datatype: "json",
		method: "post",
		data: { "idDireccion" : idDireccion },
		success: function (obj) {
			$("#dpto_modal").empty();
			obj.forEach(llenar_dptos);

			//una vez lleno el select de departamentos se asigna el valor al select
			//dependiendo del valor que tenga el departmento del usuario
			document.getElementById("dpto_modal").value = idDepto; 
		},
	});
}

function llenar_dptos(item) {
	$("#dpto_modal").append(
		'<option value="' + esc(item.idDepto) + '">' + esc(item.Nombre) + "</option>"
	);
}

function cargar_direcciones() {
	$.ajax({
		url: base_url + "sistema/usuarios_sistema/cargar_direcciones",
		datatype: "json",
		method: "get",
		success: function (obj) {
			obj.forEach(llenar_direcciones);
		},
	});
}

function llenar_direcciones(item, index) {
	$("#direccion_modal").append(
		"<option value=" + esc(item.idDireccion) + ">" + esc(item.Nombre) + "</option>"
	);
}

function confirmar_baja(Num_empleado) {
	document.form_baja.btn_baja.value = Num_empleado;
}

function confirmar_alta(Num_empleado) {
	document.form_activar.btn_activar.value = Num_empleado;
}

function cambio_select(){
	$("#direccion_modal").change(function(){
		var idDireccion = $("#direccion_modal").val();
		$("#dpto_modal").empty();
		cargar_dptos(idDireccion);

	});
}

function cargar_imagen() {
	$("#image_pfp").change(function () {
		var input = this;
		var url = $(this).val();

		var reader = new FileReader();

		reader.onload = function (e) {
			$("#pfp").attr("src", e.target.result);
		};
		reader.readAsDataURL(input.files[0]);
		
		var fullPath = document.getElementById("image_pfp").value;

        // Con esta funcion se divide el valor que contiene el input file
        //y asi se divide el nombre del archivo del directorio
        //para asi enviar el form directamente al document
		if (fullPath) {
			var startIndex =
				fullPath.indexOf("\\") >= 0
					? fullPath.lastIndexOf("\\")
					: fullPath.lastIndexOf("/");
			var filename = fullPath.substring(startIndex);
			if (filename.indexOf("\\") === 0 || filename.indexOf("/") === 0) {
				filename = filename.substring(1);
			}

			$("#image_name").val(filename);
		}
	});
}

function nueva_img(foto){
	$("#pfp").attr("src", base_url + "static/images/empleados/" + foto);	
}

function cargar_areas() {
	$.ajax({
		url: base_url + "sistema/externo_sistema/cargar_areas",
		method: "get",
		success: function (result) {
			result.forEach(llenar_areas);
		},
	});
}

function llenar_areas(item, index) {
	$("#area_usuario").append(
		"<option value='" + esc(item.idArea) + "'>" + esc(item.area) + "</option>"
	);
}
