$(document).ready(function () {
	cargar_imagen();
	cargar_direcciones();
	cargar_areas();
	cambio_select();
});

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
	$("#direccion").append(
		"<option value=" + esc(item.idDireccion) + ">" + esc(item.Nombre) + "</option>"
	);
	
	$id = document.getElementById('direccion').value;
	cargar_dptos($id);
}

function cargar_dptos(idDireccion) {
	$.ajax({
		url: base_url + "sistema/usuarios_sistema/cargar_dptos",
		datatype: "json",
		method: "post",
		data: { "idDireccion" : idDireccion },
		success: function (obj) {
			$("#depto").empty();
			obj.forEach(llenar_dptos);
		},
	});
}

function llenar_dptos(item) {
	$("#depto").append(
		'<option value="' + esc(item.idDepto) + '">' + esc(item.Nombre) + "</option>"
	);
}

function cambio_select(){
	$("#direccion").change(function(){
		var idDireccion = $("#direccion").val();
		$("#depto").empty();
		cargar_dptos(idDireccion);

	});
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
