/* ==========================================================================
   GOES UI — mejoras de experiencia (no cambia la lógica existente)
   Se carga al final de plantillas/footer.php, después de custom.js y DataTables.
   ========================================================================== */
(function ($) {
  'use strict';
  if (!$) return;

  /* El menú lateral no usa niceScroll: su barra se colocaba una sola vez y quedaba fuera de lugar
     (sobre la página en móvil, a media pantalla al encoger el menú). Se usa el scroll nativo con la
     barra delgada de goes-ui.css. custom.js lo inicia en $(function(){}), es decir, después de que
     este archivo se carga, así que basta con excluir el menú aquí (quitarlo después daba errores). */
  if ($.fn.niceScroll) {
    var niceScrollOriginal = $.fn.niceScroll;
    $.fn.niceScroll = function () {
      var rest = this.not('aside.left-panel');
      return rest.length ? niceScrollOriginal.apply(rest, arguments) : this;
    };
  }

  var MOBILE = 767;
  var KEY = 'goes.sidebar.collapsed';
  var isMobile = function () { return window.innerWidth <= MOBILE; };

  function store(get, val) {
    try {
      if (get) return window.localStorage.getItem(KEY);
      window.localStorage.setItem(KEY, val);
    } catch (e) { return null; }
  }

  $(function () {
    var $aside = $('aside.left-panel');
    var $body = $('body');

    /* 1. Menú lateral: recordar colapsado en escritorio, cajón con fondo en móvil.
          custom.js ya alterna la clase "collapsed" al pulsar .navbar-toggle. */
    if ($aside.length) {
      if (!isMobile() && store(true) === '1') $aside.addClass('collapsed');
      if (isMobile()) $aside.removeClass('collapsed');

      var $backdrop = $('<div class="goes-backdrop" aria-hidden="true"></div>').appendTo($body);
      var sync = function () {
        var open = isMobile() && $aside.hasClass('collapsed');
        $body.toggleClass('goes-nav-open', open);
        $('.navbar-toggle').attr('aria-expanded', isMobile() ? String(open) : String(!$aside.hasClass('collapsed')));
      };
      $(document).on('click', '.navbar-toggle', function () {
        setTimeout(function () {
          if (!isMobile()) store(false, $aside.hasClass('collapsed') ? '1' : '0');
          sync();
        }, 0);
      });
      $backdrop.on('click', function () { $aside.removeClass('collapsed'); sync(); });
      $(document).on('keydown', function (e) {
        if (e.key === 'Escape' && isMobile() && $aside.hasClass('collapsed')) { $aside.removeClass('collapsed'); sync(); }
      });
      $(window).on('resize', sync);
      sync();


      // Flecha de los grupos del menú: refleja si el submenú está abierto (clase is-open).
      // Se calcula en fase de captura, antes de que custom.js abra/cierre el submenú,
      // con la misma condición que usa custom.js.
      var $groups = $aside.find('nav.navigation > ul > li').filter(function () { return $(this).children('ul').length; });
      $groups.filter('.active').addClass('is-open');
      setTimeout(function () { $aside.addClass('goes-nav-ready'); }, 50);
      document.addEventListener('click', function (e) {
        var a = e.target.closest && e.target.closest('aside.left-panel nav.navigation > ul > li > a');
        if (!a) return;
        var $li = $(a.parentNode), $ul = $li.children('ul');
        if (!$ul.length) return;
        if ($aside.hasClass('collapsed') && $(window).width() >= 768) return; // escritorio colapsado: submenú flotante
        var wasOpen = $ul.is(':visible');
        $groups.removeClass('is-open');
        if (!wasOpen) $li.addClass('is-open');
      }, true);
    }

    /* 2. Título de la página y sección en la barra superior */
    var $title = $('.topbar-title');
    if ($title.length) {
      var page = $.trim($('.page-header').first().find('h1, h2, h3').first().text());
      var $li = $aside.find('.navigation > ul > li.active').first();
      var parts = [
        $.trim($li.prevAll('.nav-section').first().text()),
        $.trim($li.children('a').find('.nav-label').first().text())
      ].filter(function (t, i, a) { return t && t !== page && a.indexOf(t) === i; });
      if (page) $title.find('.topbar-title__page').text(page);
      $title.find('.topbar-title__section').text(parts.length ? parts.join(' / ') : 'Sistema de requerimientos');
    }

    /* 3. Avisos flash: el enlace "×" (href="") recargaba la página; ahora solo cierra */
    $(document).on('click', '.alert > a.close[href=""]', function (e) {
      e.preventDefault();
      $(this).closest('.alert').slideUp(150);
    });
  });

  /* 4. Tablas: etiquetas a botones de icono y estatus como insignia.
        Se aplica en cada dibujado; no toca los datos de DataTables. */
  var STATUS = /^(RECIBIDO|REVISADO|APROBADO|RECHAZADO|COMPLETO|COMPLETADO|PENDIENTE|PROCESO|EN PROCESO|ENVIADO|AUTORIZADO|ENTREGADO|FINALIZADO|CANCELADO|si|no|SI|NO|ACTIVO|INACTIVO)$/;
  var TYPES = /^(GEQ|FIPROTUR)$/;

  function decorate(table) {
    var $t = $(table);
    var headers = $t.find('thead th').map(function () { return $.trim($(this).text()); }).get();

    $t.addClass('goes-stack');
    $t.find('tbody tr').each(function () {
      $(this).children('td').each(function (i) {
        var $td = $(this);
        if (headers[i] && !$td.attr('data-label')) $td.attr('data-label', headers[i]);
        if ($td.children('.btn').length && !$.trim($td.clone().children().remove().end().text())) $td.addClass('td-action');
        // Botones de solo icono: título y aria-label desde el encabezado de la columna
        $td.children('.btn').each(function () {
          var $b = $(this);
          if (!$.trim($b.text()) && !$b.attr('title') && headers[i]) {
            $b.attr({ title: headers[i], 'aria-label': headers[i] });
          }
        });
        if ($td.children().length) return;
        var txt = $.trim($td.text());
        if (STATUS.test(txt)) {
          var cls = txt.toLowerCase().replace(/^en /, '').replace(/\s+/g, '-');
          $td.html('<span class="status status--' + cls + '">' + window.esc(txt) + '</span>');
        } else if (TYPES.test(txt)) {
          $td.html('<span class="tag' + (txt === 'FIPROTUR' ? ' tag--fiprotur' : '') + '">' + window.esc(txt) + '</span>');
        }
      });
    });
  }

  /* 4b. Columna única de acciones, al inicio de la tabla.
     Las columnas cuyas celdas solo contienen botones (Ver detalles, Eliminar, Aprobar...) se juntan
     en una sola columna "Acciones" que se coloca primero; las demás columnas de botones se ocultan.
     Los datos de DataTables no cambian (búsqueda, orden y exportación siguen igual): solo se mueven
     los nodos de los botones. Cada botón conserva su onclick y recibe un tooltip con su acción. */
  function soloBotones(td) {
    if (!td) return true;
    var $c = $(td).children();
    if ($.trim($(td).clone().children().remove().end().text())) return false;
    return $c.filter('.btn').length === $c.length; // vacía o solo botones
  }

  function consolidate(settings) {
    var api = new $.fn.dataTable.Api(settings), st = settings._goesAcciones;
    if (!st) {
      var rows = settings.aoData.filter(function (r) { return r && r.nTr && r.anCells; });
      if (!rows.length) return; // se decide cuando lleguen los datos
      var cols = [];
      settings.aoColumns.forEach(function (col, c) {
        var cells = rows.map(function (r) { return r.anCells[c]; });
        if (cells.every(soloBotones) && cells.some(function (td) { return td && $(td).children('.btn').length; })) cols.push(c);
      });
      st = settings._goesAcciones = { cols: cols };
      if (!cols.length) return;
      st.labels = cols.map(function (c) { return $.trim($(settings.aoColumns[c].nTh).text()); });
      st.keep = cols[0];
      if (cols.length > 1) api.columns(cols.slice(1)).visible(false, false);
      settings.aoColumns[st.keep].bSortable = false;
      settings.aoColumns[st.keep].sTitle = 'Acciones'; // DataTables reescribe el encabezado al terminar de iniciar
      api.columns.adjust();
    }
    if (!st.cols.length) return;
    // Encabezado "Acciones" al inicio (se revisa en cada dibujado: DataTables puede reconstruir el encabezado)
    var th = settings.aoColumns[st.keep].nTh, tr = th && th.parentNode;
    if (tr && tr.firstChild !== th) tr.insertBefore(th, tr.firstChild);
    if (th && $.trim($(th).text()) !== 'Acciones') $(th).text('Acciones');
    $(th).removeClass('sorting sorting_asc sorting_desc').addClass('sorting_disabled th-actions');
    settings.aoData.forEach(function (r) {
      if (!r || !r.nTr || !r.anCells || r.nTr._goesAcciones) return;
      var keep = r.anCells[st.keep], $wrap = $('<div class="row-actions"></div>');
      st.cols.forEach(function (c, k) {
        $(r.anCells[c]).children('.btn').each(function () {
          var $b = $(this), tip = st.labels[k] || $.trim($b.text());
          $b.attr('data-tip', $b.attr('title') || tip).removeAttr('title');
          if (!$.trim($b.text())) $b.attr('aria-label', $b.attr('aria-label') || tip);
          $wrap.append($b);
        });
      });
      $(keep).empty().append($wrap).addClass('td-action td-actions');
      r.nTr.insertBefore(keep, r.nTr.firstChild);
      r.nTr._goesAcciones = true;
    });
  }

  function markActionColumns(table) {
    var $t = $(table), $rows = $t.find('tbody tr');
    if (!$rows.length || $rows.first().children('td.dataTables_empty').length) return;
    $t.find('thead th').each(function (i) {
      var cells = $rows.map(function () { return $(this).children('td').get(i); }).get();
      if (cells.length && cells.every(function (c) { return c && $(c).hasClass('td-action'); })) $(this).addClass('col-action');
    });
    var sc = $t.parent('.goes-scroll')[0];
    if (sc) $(sc).toggleClass('has-overflow', sc.scrollWidth > sc.clientWidth + 2);
  }

  $(document).on('draw.dt', function (e, settings) {
    if (settings && settings.nTable) { consolidate(settings); decorate(settings.nTable); markActionColumns(settings.nTable); }
  });
  $(window).on('resize', function () { $('table.dataTable').each(function () { markActionColumns(this); }); });

  /* Tablas anchas: desplazamiento horizontal dentro de la tarjeta, no en toda la página */
  $(document).on('init.dt', function (e, settings) {
    var $t = $(settings.nTable);
    if (!$t.parent().hasClass('goes-scroll') && !$t.closest('.dataTables_scroll').length) {
      $t.wrap('<div class="goes-scroll"></div>');
    }
    consolidate(settings);
    decorate(settings.nTable);
    markActionColumns(settings.nTable);
  });

  /* Botón "Recargar" en cada tabla de página (no en las de los modales).
     Vuelve a pedir los datos con la misma función que usa la página, sin recargarla,
     y conserva la búsqueda y la página en que estaba el usuario. */
  function reloader(settings) {
    var api = new $.fn.dataTable.Api(settings), id = settings.nTable.id;
    var fn = function (name) { return typeof window[name] === 'function' ? window[name] : null; };
    // Filtro de categoría activo (inventario): recargar respetando el filtro
    var $filtro = $('#filtro');
    if (id === 'tabla' && fn('cargar_datos_filtro') && $filtro.length && $filtro.val()) {
      return function () { window.cargar_datos_filtro($filtro.val()); };
    }
    if (settings.ajax || settings.sAjaxSource || settings.oFeatures.bServerSide) {
      return function () { api.ajax.reload(null, false); };
    }
    var loaders = { tabla: ['cargar_datos', 'cargar_usuarios'], 'tabla-2': ['cargar_orden'] }[id] || [];
    for (var i = 0; i < loaders.length; i++) if (fn(loaders[i])) return fn(loaders[i]);
    return null;
  }

  function addReloadButton(settings) {
    var $t = $(settings.nTable), $wrap = $(settings.nTableWrapper);
    if ($t.closest('.modal, form').length || $wrap.find('.goes-reload').length) return; // no en modales ni en listas dentro de un formulario
    if (!reloader(settings)) return;
    var $btn = $('<button type="button" class="btn btn-default goes-reload" title="Recargar datos" aria-label="Recargar datos">' +
      '<i class="fa-solid fa-rotate-right" aria-hidden="true"></i><span class="goes-reload__text">Recargar</span></button>');
    $btn.on('click', function () {
      if ($btn.prop('disabled')) return;
      var api = new $.fn.dataTable.Api(settings), page = api.page(), go = reloader(settings);
      if (!go) return;
      $btn.prop('disabled', true).addClass('is-loading');
      var timer;
      var done = function () {
        clearTimeout(timer); $(document).off('ajaxStop', done);
        var info = api.page.info();
        if (page > 0 && page < info.pages) api.page(page).draw(false); // vuelve a la página en que estaba
        $btn.prop('disabled', false).removeClass('is-loading');
      };
      timer = setTimeout(done, 20000);
      $(document).on('ajaxStop', done);
      go();
      if (!$.active) done(); // por si la función no hizo ninguna petición
    });
    var $filter = $wrap.find('.dataTables_filter').first();
    if ($filter.length) $filter.prepend($btn);
    else $wrap.prepend($('<div class="goes-reload-bar"></div>').append($btn));
  }
  // preInit: tablas con ajax propio (su "success" reemplaza al de DataTables y nunca disparan init.dt)
  $(document).on('preInit.dt init.dt', function (e, settings) { addReloadButton(settings); });

  /* 5. Tooltip propio (animado) para botones: usa data-tip; los title de botones se convierten
        al pasar el mouse para que no aparezca el tooltip nativo del navegador. */
  var $tip = null, tipFor = null;
  function hideTip() { if ($tip) { $tip.removeClass('is-in'); tipFor = null; } }
  function showTip(el) {
    var txt = el.getAttribute('data-tip');
    if (!txt) return;
    if (!$tip) $tip = $('<div class="goes-tip" role="tooltip"></div>').appendTo(document.body);
    tipFor = el;
    $tip.removeClass('is-in is-below').text(txt);
    var r = el.getBoundingClientRect(), tw = $tip.outerWidth(), th = $tip.outerHeight();
    var below = r.top < th + 12;
    var left = Math.max(6, Math.min(window.innerWidth - tw - 6, r.left + r.width / 2 - tw / 2));
    $tip.toggleClass('is-below', below).css({
      left: left, top: below ? r.bottom + 8 : r.top - th - 8,
      '--arrow-x': (r.left + r.width / 2 - left) + 'px'
    });
    requestAnimationFrame(function () { if (tipFor === el) $tip.addClass('is-in'); });
  }
  $(document).on('mouseenter focusin', '[data-tip], .btn[title], .goes-reload[title]', function () {
    if (this.hasAttribute('title') && !this.getAttribute('data-tip')) this.setAttribute('data-tip', this.getAttribute('title'));
    this.removeAttribute('title');
    showTip(this);
  });
  $(document).on('mouseleave focusout click', '[data-tip]', hideTip);
  $(window).on('scroll resize', hideTip);
  document.addEventListener('scroll', hideTip, true);

  /* 6. Confirmación antes de eliminar. Aplica a botones rojos cuyo onclick elimina de inmediato
        (eliminar..., quitar). Los que ya abren un modal de confirmación no se tocan. */
  var DELETE_FN = /^\s*(eliminar\w*|quitar)\s*\(/;
  function goesConfirm(opts) {
    var d = $.Deferred();
    var $o = $('<div class="goes-confirm" role="alertdialog" aria-modal="true" aria-labelledby="goes-confirm-t">' +
      '<div class="goes-confirm__box">' +
        '<div class="goes-confirm__icon" aria-hidden="true">!</div>' +
        '<h3 id="goes-confirm-t" class="goes-confirm__title"></h3>' +
        '<p class="goes-confirm__text"></p>' +
        '<div class="goes-confirm__actions">' +
          '<button type="button" class="btn btn-default goes-confirm__no">Cancelar</button>' +
          '<button type="button" class="btn btn-danger goes-confirm__yes"></button>' +
        '</div></div></div>');
    $o.find('.goes-confirm__title').text(opts.title);
    $o.find('.goes-confirm__text').text(opts.text);
    $o.find('.goes-confirm__yes').text(opts.ok || 'Sí, eliminar');
    var last = document.activeElement;
    var close = function (ok) {
      $(document).off('keydown.goesConfirm');
      $o.removeClass('is-in').addClass('is-out');
      setTimeout(function () { $o.remove(); if (last && last.focus) last.focus(); }, 180);
      ok ? d.resolve() : d.reject();
    };
    $o.on('click', function (e) { if (e.target === this) close(false); });
    $o.find('.goes-confirm__no').on('click', function () { close(false); });
    $o.find('.goes-confirm__yes').on('click', function () { close(true); });
    $(document).on('keydown.goesConfirm', function (e) { if (e.key === 'Escape') close(false); });
    $o.appendTo(document.body);
    requestAnimationFrame(function () { $o.addClass('is-in'); $o.find('.goes-confirm__no').trigger('focus'); });
    return d.promise();
  }
  window.goesConfirm = goesConfirm;

  document.addEventListener('click', function (e) {
    var b = e.target.closest && e.target.closest('button, a.btn');
    if (!b || !$(b).hasClass('btn-danger') || b.hasAttribute('data-toggle') || b.hasAttribute('data-dismiss')) return;
    if (!DELETE_FN.test(b.getAttribute('onclick') || '')) return;
    if (b._goesConfirmed) { b._goesConfirmed = false; return; } // ya confirmado: sigue el onclick original
    e.preventDefault(); e.stopImmediatePropagation(); hideTip();
    var label = $.trim($(b).text()) || b.getAttribute('data-tip') || b.getAttribute('aria-label') || 'Eliminar';
    goesConfirm({ title: '¿' + label + '?', text: 'Esta acción no se puede deshacer.', ok: 'Sí, ' + label.toLowerCase() })
      .done(function () { b._goesConfirmed = true; b.click(); });
  }, true);

  /* 7. Avisos (toasts) animados para éxito / error, en lugar de los de alertify.
        alertify.success / error / warning / message / notify siguen funcionando igual. */
  var ICONS = {
    success: '<svg viewBox="0 0 52 52"><circle class="ring" cx="26" cy="26" r="24"/><path class="mark" d="M15 27l7 7 15-16"/></svg>',
    error:   '<svg viewBox="0 0 52 52"><circle class="ring" cx="26" cy="26" r="24"/><path class="mark" d="M18 18l16 16"/><path class="mark mark--2" d="M34 18L18 34"/></svg>',
    warning: '<svg viewBox="0 0 52 52"><circle class="ring" cx="26" cy="26" r="24"/><path class="mark" d="M26 15v14"/><path class="mark mark--2" d="M26 36v1"/></svg>',
    info:    '<svg viewBox="0 0 52 52"><circle class="ring" cx="26" cy="26" r="24"/><path class="mark" d="M26 23v14"/><path class="mark mark--2" d="M26 15v1"/></svg>'
  };
  var TITLES = { success: 'Listo', error: 'Error', warning: 'Atención', info: 'Aviso' };
  function goesToast(type, message, seconds) {
    type = ICONS[type] ? type : 'info';
    var ms = (seconds > 0 ? seconds : (type === 'error' ? 6 : 4)) * 1000;
    var $stack = $('.goes-toasts');
    if (!$stack.length) $stack = $('<div class="goes-toasts" aria-live="polite"></div>').appendTo(document.body);
    var $t = $('<div class="goes-toast goes-toast--' + type + '" role="' + (type === 'error' ? 'alert' : 'status') + '">' +
      '<div class="goes-toast__icon" aria-hidden="true">' + ICONS[type] + '</div>' +
      '<div class="goes-toast__body"><strong class="goes-toast__title"></strong><div class="goes-toast__msg"></div></div>' +
      '<button type="button" class="goes-toast__close" aria-label="Cerrar">&times;</button>' +
      '<div class="goes-toast__bar"></div></div>');
    $t.find('.goes-toast__title').text(TITLES[type]);
    $t.find('.goes-toast__msg').text(message == null ? '' : String(message));
    $t.find('.goes-toast__bar').css('animation-duration', ms + 'ms');
    var timer, left = ms, started;
    var close = function () { clearTimeout(timer); $t.addClass('is-out'); setTimeout(function () { $t.remove(); }, 350); };
    var run = function () { started = Date.now(); timer = setTimeout(close, left); };
    $t.on('mouseenter', function () { clearTimeout(timer); left -= Date.now() - started; $t.addClass('is-paused'); })
      .on('mouseleave', function () { $t.removeClass('is-paused'); run(); })
      .find('.goes-toast__close').on('click', close);
    $stack.append($t);
    if ($stack.children().length > 4) $stack.children().first().remove();
    requestAnimationFrame(function () { $t.addClass('is-in'); });
    run();
    return { dismiss: close, dismissOthers: function () { $t.siblings().remove(); } };
  }
  window.goesToast = goesToast;
  if (window.alertify) {
    alertify.success = function (m, s) { return goesToast('success', m, s); };
    alertify.error   = function (m, s) { return goesToast('error', m, s); };
    alertify.warning = function (m, s) { return goesToast('warning', m, s); };
    alertify.message = function (m, s) { return goesToast('info', m, s); };
    alertify.notify  = function (m, type, s) { return goesToast(type === 'warning' ? 'warning' : type === 'error' ? 'error' : type === 'success' ? 'success' : 'info', m, s); };
  }
  // Mensajes del servidor (flash) también como toast
  $(function () {
    $('.warper > .alert, .auth .alert, .login .alert').each(function () {
      var $a = $(this), cls = this.className;
      var type = /alert-success/.test(cls) ? 'success' : /alert-danger/.test(cls) ? 'error' : /alert-warning/.test(cls) ? 'warning' : null;
      if (!type) return;
      var msg = $.trim($a.clone().children('a.close, button.close').remove().end().text());
      if (!msg) return;
      goesToast(type, msg, type === 'error' ? 8 : 5);
      $a.remove();
    });
  });

  /* 8. Formularios de los modales sin recargar toda la página.
        Los formularios POST dentro de un modal (dar de baja, activar, editar, aprobar, rechazar...)
        se envían en segundo plano: se cierra el modal, el mensaje del servidor sale como toast y
        solo se vuelven a pedir los datos de las tablas; el usuario se queda en la misma página
        aunque el servidor redirija a otra. Solo si termina en el login (sesión vencida) se navega
        a él (y su mensaje se muestra al llegar). */
  var PENDING_KEY = 'goes.toasts';
  function samePage(url) {
    var norm = function (u) {
      var a = document.createElement('a'); a.href = u;
      return (a.pathname.replace(/\/index\.php/i, '').replace(/\/+$/, '') || '/').toLowerCase();
    };
    return norm(url) === norm(location.href);
  }
  function flashFrom(html) {
    var doc = new DOMParser().parseFromString(html, 'text/html'), out = [];
    $(doc).find('.alert').each(function () {
      if ($(this).closest('.modal').length) return;
      var cls = this.className, msg = $.trim($(this).clone().children('a.close, button.close').remove().end().text());
      var type = /alert-success/.test(cls) ? 'success' : /alert-danger/.test(cls) ? 'error' : /alert-warning/.test(cls) ? 'warning' : null;
      if (type && msg) out.push([type, msg]);
    });
    return { list: out, isPage: !!doc.querySelector('.warper, .auth, .login') };
  }
  function reloadPageGrids() {
    if (!$.fn.dataTable) return;
    $.fn.dataTable.tables().forEach(function (t) {
      if ($(t).closest('.modal').length) return;
      var go = reloader($(t).DataTable().settings()[0]);
      if (go) go();
    });
  }
  // toasts que quedaron pendientes al cambiar de página
  $(function () {
    try {
      var pend = JSON.parse(sessionStorage.getItem(PENDING_KEY) || '[]');
      sessionStorage.removeItem(PENDING_KEY);
      pend.forEach(function (t) { goesToast(t[0], t[1]); });
    } catch (e) {}
  });

  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (e.defaultPrevented || !form || form.tagName !== 'FORM') return;
    if ((form.getAttribute('method') || '').toLowerCase() !== 'post' || form.hasAttribute('target')) return;
    var $modal = $(form).closest('.modal');
    if (!$modal.length || !$.fn.dataTable || !$.fn.dataTable.tables().length) return;
    e.preventDefault();

    var submitter = e.submitter, data = new FormData(form);
    if (submitter && submitter.name) data.append(submitter.name, submitter.value);
    var $btns = $(form).find('button[type=submit], button:not([type]), input[type=submit]');
    $btns.prop('disabled', true);
    if (submitter) $(submitter).addClass('is-sending');

    var finish = function () { $btns.prop('disabled', false); if (submitter) $(submitter).removeClass('is-sending'); };
    var handle = function (html, finalUrl) {
      var f = flashFrom(html || '');
      if (finalUrl && /\/login(\/|$|\?)/i.test(finalUrl) && !samePage(finalUrl)) {
        // sesión vencida o sin permiso: ir al login y mostrar el mensaje al llegar
        try { sessionStorage.setItem(PENDING_KEY, JSON.stringify(f.list)); } catch (x) {}
        location.assign(finalUrl);
        return;
      }
      finish();
      // Solo errores: el diálogo queda abierto para corregir (p. ej. aprobar sin cuenta)
      var soloErrores = f.list.length && f.list.every(function (t) { return t[0] === 'error'; });
      if (!soloErrores) $modal.modal('hide');
      if (f.list.length) f.list.forEach(function (t) { goesToast(t[0], t[1]); });
      else goesToast('success', 'Cambios guardados.');
      reloadPageGrids();
    };

    // jqXHR no expone responseURL: se guarda el XMLHttpRequest real para saber a dónde redirigió
    var nativeXhr = function (holder) { return function () { holder.x = $.ajaxSettings.xhr(); return holder.x; }; };
    var h1 = {};
    $.ajax({ url: form.action, type: 'POST', data: data, processData: false, contentType: false, dataType: 'text', xhr: nativeXhr(h1) })
      .done(function (html, st, xhr) {
        var refresh = (xhr.getResponseHeader('Refresh') || '').match(/url=(.+)$/i);
        if (refresh) { // redirect(..., 'refresh'): hay que pedir la página destino para leer su mensaje
          var h2 = {}, url2 = refresh[1].trim();
          $.ajax({ url: url2, dataType: 'text', xhr: nativeXhr(h2) })
            .done(function (h) { handle(h, (h2.x && h2.x.responseURL) || url2); })
            .fail(function () { finish(); goesToast('error', 'No se pudo completar la operación.'); });
          return;
        }
        handle(html, (h1.x && h1.x.responseURL) || form.action);
      })
      .fail(function (xhr) {
        finish();
        var msg = 'No se pudo completar la operación. Intente de nuevo.';
        try { msg = JSON.parse(xhr.responseText).mensaje || msg; } catch (x) {}
        goesToast('error', msg);
      });
  });

  if (!window.esc) {
    window.esc = function (v) { return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
  }
})(window.jQuery);
