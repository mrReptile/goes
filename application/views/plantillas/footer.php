    <!-- JQuery v1.9.1 -->
    <script src="<?= base_url(); ?>static/js/jquery/jquery-3.6.3.min.js" type="text/javascript"></script>

    <!-- Proteccion XSS: escapar todo dato (BD / usuario) antes de meterlo en HTML -->
    <script>
    // Texto -> HTML seguro (contenido de celdas, <option>, atributos con comillas)
    window.esc = function (v) {
        if (v === null || v === undefined) return '';
        return String(v)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    };
    // Argumento numerico sin comillas en onclick: solo deja pasar numeros
    window.escNum = function (v) {
        var s = String(v === null || v === undefined ? '' : v).trim();
        return /^-?\d+(\.\d+)?$/.test(s) ? s : 'null';
    };
    // Texto dentro de un string JS dentro de un atributo, ej: 'onclick="f(\'' + escJs(nombre) + '\')"'
    window.escJs = function (v) {
        if (v === null || v === undefined) return '';
        return window.esc(JSON.stringify(String(v)).slice(1, -1).replace(/'/g, "\\'"));
    };
    </script>

    <!-- Proteccion CSRF: agrega el token de sesion a todo formulario POST y a toda peticion $.ajax del mismo sitio (ver application/core/MY_Controller.php) -->
    <script>
    (function () {
        var token = <?= json_encode(isset($_SESSION['token']) ? (string) $_SESSION['token'] : ''); ?>;
        if (!token) return;
        window.CSRF_TOKEN = token;

        jQuery(document).ajaxSend(function (e, xhr, opts) {
            if (!opts.crossDomain) xhr.setRequestHeader('X-CSRF-Token', token);
        });

        function agregarToken(form) {
            if (!form || (form.method || '').toLowerCase() !== 'post') return;
            if (form.querySelector('input[name="token"]')) return;
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'token';
            input.value = token;
            form.appendChild(input);
        }

        // Formularios enviados con boton o con form.submit() desde JS
        document.addEventListener('submit', function (e) { agregarToken(e.target); }, true);
        var submitNativo = HTMLFormElement.prototype.submit;
        HTMLFormElement.prototype.submit = function () {
            agregarToken(this);
            return submitNativo.apply(this, arguments);
        };
        jQuery(function () { jQuery('form').each(function () { agregarToken(this); }); });
    })();
    </script>
    <script src="<?= base_url(); ?>static/js/plugins/underscore/underscore-min.js"></script>

    <!-- Bootstrap -->
    <script src="<?= base_url(); ?>static/js/bootstrap/bootstrap.min.js"></script>

    <!-- Globalize -->
    <script src="<?= base_url(); ?>static/js/globalize/globalize.min.js"></script>

    <!-- NiceScroll -->
    <script src="<?= base_url(); ?>static/js/plugins/nicescroll/jquery.nicescroll.min.js"></script>

    <!-- TypeaHead -->
    <script src="<?= base_url(); ?>static/js/plugins/typehead/typeahead.bundle.js"></script>
    <script src="<?= base_url(); ?>static/js/plugins/typehead/typeahead.bundle-conf.js"></script>

    <!-- Custom JQuery -->
    <script src="<?= base_url(); ?>static/js/app/custom.js" type="text/javascript"></script>
    <script src="<?= base_url(); ?>static/js/custom-js/datatables.min.js" type="text/javascript"></script>
    <script>
    // Rendimiento de tablas: solo se crea el HTML de las filas de la pagina visible
    // (antes se creaban todas, y con cientos de filas el navegador se congelaba)
    if (window.jQuery && jQuery.fn.dataTable) {
        jQuery.extend(true, jQuery.fn.dataTable.defaults, { deferRender: true });
    }
    </script>

    <!-- include the script -->
    <script src="<?=base_url(); ?>static/js/alertify/alertify.min.js"></script>

    <!-- Rediseño: mejoras de interfaz (menú móvil, títulos, insignias de estatus). SIEMPRE al final. -->
    <script src="<?=base_url(); ?>static/js/app/goes-ui.js?v=13"></script>
