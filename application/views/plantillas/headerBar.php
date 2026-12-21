<header class="top-head container-fluid custom-bar">
  <button type="button" class="navbar-toggle pull-left" aria-label="Mostrar u ocultar menú" aria-expanded="false">
    <span class="sr-only">Toggle navigation</span>
    <span class="icon-bar"></span>
    <span class="icon-bar"></span>
    <span class="icon-bar"></span>
  </button>

  <!-- goes-ui.js llena estos textos con la sección activa del menú y el título de la página -->
  <div class="topbar-title">
    <span class="topbar-title__section">Sistema de requerimientos</span>
    <span class="topbar-title__page"></span>
  </div>

  <div class="logout-btn">
    <a href="<?=base_url();?>logout" title="Cerrar sesión">
      <i class="fa-solid fa-right-from-bracket fa-xl"></i>
      <span class="logout-span"><strong>Cerrar sesión</strong></span>
    </a>
  </div>
</header>
