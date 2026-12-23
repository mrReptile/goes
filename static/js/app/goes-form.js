/* ==========================================================================
   GOES Form: formularios GEQ / FIPROTUR (form[data-goes-form]).
   Revisa los campos antes de enviar, marca los errores junto a cada campo y
   envía en segundo plano: si algo falla, lo capturado no se pierde.
   El servidor vuelve a validar todo (ver MY_Controller::responder_formulario).
   ========================================================================== */
(function ($) {
	"use strict";
	var $form = $("form[data-goes-form]");
	if (!$form.length) return;
	var form = $form[0], $boton = $form.find('button[type="submit"]'), enviando = false;
	var EXTENSIONES = /\.(docx?|xlsx?|pptx?|csv|pdf)$/i;
	var TEXTO = {
		vacio: "Este campo es obligatorio.",
		opcion: "Seleccione una opción.",
		numero: "Escriba una cantidad válida.",
		descripcion: "Agregue al menos una descripción con el botón Agregar.",
		archivo: "Archivo no permitido. Use PDF, Word, Excel, PowerPoint o CSV."
	};

	form.noValidate = true; // los mensajes los muestra este script

	function campo(nombre) {
		return nombre === "descripcion" ? $form.find(".field-desc") : $form.find('[name="' + nombre + '"]').closest(".field");
	}

	function limpiar($campo) {
		$campo.removeClass("is-invalid").find(".field-error").remove();
		$campo.find("[aria-invalid]").removeAttr("aria-invalid aria-describedby");
	}

	function marcar(nombre, mensaje) {
		var $campo = campo(nombre), id = "error-" + nombre;
		if (!$campo.length) return;
		limpiar($campo);
		$campo.addClass("is-invalid").append($('<span class="field-error"></span>').attr("id", id).text(mensaje));
		$campo.find('[name="' + nombre + '"]').attr({ "aria-invalid": "true", "aria-describedby": id });
	}

	function hayDescripciones() {
		return !window.tabla || !tabla.rows || tabla.rows().count() > 0;
	}

	function revisar() {
		var errores = {};
		$form.find("[required]").each(function () {
			if (!$.trim($(this).val() || "")) errores[this.name] = this.tagName === "SELECT" ? TEXTO.opcion : TEXTO.vacio;
		});
		var pres = $.trim($form.find('[name="pres"]').val());
		if (pres && !/^(\d+\.?\d*|\.\d+)$/.test(pres)) errores.pres = TEXTO.numero;
		if (!hayDescripciones()) errores.descripcion = TEXTO.descripcion;
		var archivo = $form.find('[name="archivo"]').val();
		if (archivo && !EXTENSIONES.test(archivo)) errores.archivo = TEXTO.archivo;
		return errores;
	}

	function mostrar(errores, mensaje) {
		limpiar($form.find(".field.is-invalid"));
		$.each(errores, marcar);
		var $primero = $form.find(".field.is-invalid").first(), n = $form.find(".field.is-invalid").length;
		goesToast("error", n ? (n === 1 ? "Falta corregir 1 campo. " : "Faltan corregir " + n + " campos. ") + "Están marcados en rojo." : mensaje, 8);
		if (!$primero.length) return;
		$primero[0].scrollIntoView({ block: "center" });
		$primero.find("input, select, textarea, button").not(":disabled, [type=hidden]").first().trigger("focus");
	}

	function ocupado(si) {
		enviando = si;
		$boton.prop("disabled", si).attr("aria-busy", si ? "true" : null);
	}

	// El aviso se quita en cuanto se corrige el campo
	$form.on("input change", "input, select, textarea", function () { limpiar($(this).closest(".field")); });
	$("#tabla").on("draw.dt", function () { if (hayDescripciones()) limpiar(campo("descripcion")); });
	$form.on("click", '[onclick^="borrar_archivo"]', function () { limpiar(campo("archivo")); });

	$form.on("submit", function (e) {
		e.preventDefault();
		if (enviando) return;
		var errores = revisar();
		if (!$.isEmptyObject(errores)) return mostrar(errores);

		limpiar($form.find(".field.is-invalid"));
		ocupado(true);
		$.ajax({ url: form.action, type: "POST", data: new FormData(form), processData: false, contentType: false, dataType: "text" })
			.done(function (texto) {
				var r = null;
				try { r = JSON.parse(texto); } catch (x) {}
				if (r && r.resultado && r.url) { window.location.href = r.url; return; } // el botón sigue bloqueado
				ocupado(false);
				if (r) return mostrar(r.errores || {}, r.mensaje);
				goesToast("error", "No se envió: su sesión terminó o el servidor respondió con un error. Copie sus datos antes de recargar la página.", 12);
			})
			.fail(function (xhr) {
				ocupado(false);
				var mensaje = "No se pudo enviar. Revise la conexión e intente de nuevo; sus datos siguen aquí.";
				try { mensaje = JSON.parse(xhr.responseText).mensaje || mensaje; } catch (x) {}
				goesToast("error", mensaje, 8);
			});
	});
})(window.jQuery);
