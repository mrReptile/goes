<?php $p = basename($_SERVER['PHP_SELF']); ?>
<aside class="left-panel above" aria-label="Menú principal">

  <a class="sidebar-brand" href="<?= base_url() ?>sistema/inicio_sistema">
    <span class="sidebar-brand__mark" aria-hidden="true">Q</span>
    <span class="sidebar-brand__text">
      <span class="sidebar-brand__title">Requerimientos</span>
      <span class="sidebar-brand__sub">SECTUR · Apoyo Administrativo</span>
    </span>
  </a>

  <div class="user text-center">
    <img src="<?= base_url(); ?>static/images/empleados/<?= html_escape($this->session->foto) ?>" onerror="if (this.src != 'error.jpg') this.src = '<?= base_url(); ?>static/images/empleados/no-foto.jpg';" class="img-circle" alt="">
    <h4 class="user-name"><span class="nav-label"><?= html_escape($this->session->Nombre) ?> <?= html_escape($this->session->Apaterno) ?></span><span class="user-role nav-label">Administrador de sistema</span></h4>
  </div>

  <nav class="navigation">

    <ul class="list-unstyled">
      <li class="<?= $p=='inicio_sistema' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/inicio_sistema"><i class="fa-solid fa-house"></i><span class="nav-label">Inicio</span></a></li>

      <li class="nav-section"><span class="nav-label">Solicitudes</span></li>

      <li class="has-submenu <?php if($p=='externo_sistema' || $p=='fiprotur' || $p=='consulta_externo_sistema'|| $p=='externo_area' || $p=='consulta_rechazado' || $p=='reporte_general' || $p=='historial_area'){echo 'active';}?>">
           <a href="#">
              <i class="fa fa-box"></i>
              <span class="nav-label">Requerimiento administrativo</span>
            </a>
            <ul class="list-unstyled">
              <li class="<?= $p=='externo_sistema' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/externo_sistema"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>Nuevo GEQ</strong></span></a></li>
              <li class="<?= $p=='fiprotur' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/externo_sistema/fiprotur"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>Nuevo FIPROTUR</strong></span></a></li>
              <?php if($_SESSION["idArea"] != 8){ ?>
                <li class="<?= $p=='externo_area' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/consulta_externo_sistema/externo_area"><i class="fa-solid fa-hourglass"></i><span class="submenu"><strong>Pendientes</strong></span></a></li>
                <li class="<?= $p=='historial_area' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/consulta_externo_sistema/historial_area"><i class="fa-solid fa-clock"></i><span class="submenu"><strong>Historial asignados</strong></span></a></li>
              <?php } ?>
              <li class="<?= $p=='consulta_rechazado' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/consulta_externo_sistema/consulta_rechazado"><i class="fa-solid fa-x"></i><span class="submenu"><strong>Rechazados</strong></span></a></li>
              <li class="<?= $p=='consulta_externo_sistema' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/consulta_externo_sistema"><i class="fa-solid fa-book"></i><span class="submenu"><strong>Historial</strong></span></a></li>
              <li class="<?= $p=='reporte_general' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/consulta_externo_sistema/reporte_general"><i class="fa-solid fa-chart-column"></i><span class="submenu"><strong>Reporte general</strong></span></a></li>
            </ul>
      </li>

      <li class="nav-section"><span class="nav-label">Almacén</span></li>

      <!-- Antes: un solo grupo "Almacén" con 7 opciones. Ahora 3 grupos con las MISMAS 7 rutas. -->
      <li class="has-submenu <?php if($p=='inventario_sistema'||$p=='inventario_inactivo'||$p=='agregar_inventario'){echo 'active';}?>">
        <a href="#">
          <i class="fa fa-boxes-stacked"></i>
          <span class="nav-label">Inventario</span>
        </a>
        <ul class="list-unstyled">
          <li class="<?= $p=='inventario_sistema' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/inventario_sistema"><i class="fa-solid fa-boxes-packing"></i><span class="submenu"><strong>Activo</strong></span></a></li>
          <li class="<?= $p=='inventario_inactivo' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/inventario_inactivo"><i class="fa-solid fa-truck-ramp-box"></i><span class="submenu"><strong>Inactivo</strong></span></a></li>
          <li class="<?= $p=='agregar_inventario' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/agregar_inventario"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>Añadir producto</strong></span></a></li>
        </ul>
      </li>
      <li class="has-submenu <?php if($p=='requerimiento'||$p=='pendientes'){echo 'active';}?>">
        <a href="#">
          <i class="fa fa-receipt"></i>
          <span class="nav-label">Requerimientos de almacén</span>
        </a>
        <ul class="list-unstyled">
          <li class="<?= $p=='pendientes' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/requerimiento/pendientes"><i class="fa-solid fa-hourglass-half"></i><span class="submenu"><strong>Pendientes</strong></span></a></li>
          <li class="<?= $p=='requerimiento' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/requerimiento"><i class="fa-solid fa-list"></i><span class="submenu"><strong>Consulta</strong></span></a></li>
        </ul>
      </li>
      <li class="has-submenu <?php if($p=='orden_compra'||$p=='ordenes'){echo 'active';}?>">
        <a href="#">
          <i class="fa-solid fa-money-check-dollar"></i>
          <span class="nav-label">Órdenes de compra</span>
        </a>
        <ul class="list-unstyled">
          <li class="<?= $p=='orden_compra' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/orden_compra"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>Agregar orden</strong></span></a></li>
          <li class="<?= $p=='ordenes' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/orden_compra/ordenes"><i class="fa-solid fa-clipboard-list"></i><span class="submenu"><strong>Ver órdenes de compra</strong></span></a></li>
        </ul>
      </li>

      <?php if (MOSTRAR_PATRIMONIO): /* Patrimonio oculto hasta que el módulo esté terminado */ ?>
      <li class="nav-section"><span class="nav-label">Patrimonio</span></li>

      <li class="has-submenu <?php if($p=='bienes_sistema'||$p=='cambio_resguardo'||$p=='historial_resguardo'||$p=='carrito_bienes'||$p=='agregar_resguardo'){echo 'active';}?>">
        <a href="#">
          <i class="fa fa-clipboard-list"></i>
          <span class="nav-label">Bienes</span>
        </a>
        <ul class="list-unstyled">
         <li class="<?= $p=='bienes_sistema' ? 'active' : '' ?>"><a href="<?= base_url(); ?>sistema/bienes_sistema"><i class="fa-solid fa-list"></i><span class="submenu"><strong>Todos</strong></span></a></li>
         <li class="<?= $p=='carrito_bienes' ? 'active' : '' ?>"><a href="<?= base_url(); ?>sistema/bienes_sistema/carrito_bienes"><i class="fa-solid fa-right-left"></i><span class="submenu"><strong>Transferir</strong></span></a></li>
         <li class="<?= $p=='cambio_resguardo' ? 'active' : '' ?>"><a href="<?= base_url(); ?>sistema/bienes_sistema/cambio_resguardo"><i class="fa-solid fa-couch"></i><span class="submenu"><strong>Resguardos</strong></span></a></li>
         <li class="<?= $p=='historial_resguardo' ? 'active' : '' ?>"><a href="<?= base_url(); ?>sistema/bienes_sistema/historial_resguardo"><i class="fa fa-receipt"></i><span class="submenu"><strong>Historial</strong></span></a></li>
         <li class="<?= $p=='agregar_resguardo' ? 'active' : '' ?>"><a href="<?= base_url(); ?>sistema/bienes_sistema/agregar_resguardo"><i class="fa fa-file-csv"></i><span class="submenu"><strong>Agregar (CSV)</strong></span></a></li>
        </ul>
      </li>

      <li class="nav-section"><span class="nav-label">Personas</span></li>

      <li class="has-submenu <?php if($p=='agregar_sistema'||$p=='usuarios_sistema'){echo 'active';}?>">
        <a href="#">
          <i class="fa fa-users"></i>
          <span class="nav-label">Empleados</span>
        </a>
        <ul class="list-unstyled">
          <li class="<?= $p=='usuarios_sistema' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/usuarios_sistema"><i class="fa-solid fa-user-pen"></i><span class="submenu"><strong>Editar usuarios</strong></span></a></li>
          <li class="<?= $p=='agregar_sistema' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/agregar_sistema"><i class="fa-solid fa-user-plus"></i><span class="submenu"><strong>Añadir usuario</strong></span></a></li>
        </ul>
      </li>
      <?php endif; ?>

      <li class="nav-section"><span class="nav-label">Ayuda</span></li>
	  <li class="<?= $p=='ayuda' ? 'active' : '' ?>"><a href="<?= base_url() ?>sistema/inicio_sistema/ayuda"><i class="fa-solid fa-circle-question"></i><span class="nav-label">Asistencia</span></a></li>

    </ul>
  </nav>

</aside>
