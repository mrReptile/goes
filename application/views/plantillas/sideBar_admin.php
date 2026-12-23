<?php $p = basename($_SERVER['PHP_SELF']); ?>
<aside class="left-panel above" aria-label="Menú principal">

  <a class="sidebar-brand" href="<?= base_url() ?>admin/inicio_admin">
    <span class="sidebar-brand__mark" aria-hidden="true">Q</span>
    <span class="sidebar-brand__text">
      <span class="sidebar-brand__title">Requerimientos</span>
      <span class="sidebar-brand__sub">SECTUR · Apoyo Administrativo</span>
    </span>
  </a>

  <div class="user text-center">
    <img src="<?= base_url(); ?>static/images/empleados/<?= html_escape($this->session->foto) ?>" onerror="if (this.src != 'error.jpg') this.src = '<?= base_url(); ?>static/images/empleados/no-foto.jpg';" class="img-circle" alt="">
    <h4 class="user-name" aria-expanded="false"><span class="nav-label"><?= html_escape($this->session->Nombre) ?> <?= html_escape($this->session->Apaterno) ?></span><span class="user-role nav-label">Administrador</span></h4>
  </div>

  <nav class="navigation">
    <ul class="list-unstyled">

      <li class="<?= $p=='inicio_admin' ? 'active' : '' ?>"><a href="<?= base_url() ?>admin/inicio_admin"><i class="fa-solid fa-house"></i><span class="nav-label">Inicio</span></a></li>

      <li class="nav-section"><span class="nav-label">Solicitudes</span></li>

      <li class="has-submenu <?php if($p=='externo_admin' || $p=='fiprotur' || $p=='consulta_externo_admin'|| $p=='externo_area' || $p=='consulta_rechazado' || $p=='historial_area' || $p=='todos'){echo 'active';}?>">
        <a href="#">
          <i class="fa fa-box"></i>
          <span class="nav-label">Requerimiento administrativo</span>
        </a>
        <ul class="list-unstyled">
          <li class="<?= $p=='externo_admin' ? 'active' : '' ?>"><a href="<?= base_url() ?>admin/externo_admin"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>Nuevo GEQ</strong></span></a></li>
          <li class="<?= $p=='fiprotur' ? 'active' : '' ?>"><a href="<?= base_url() ?>admin/externo_admin/fiprotur"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>Nuevo FIPROTUR</strong></span></a></li>
          <li class="<?= $p=='todos' ? 'active' : '' ?>"><a href="<?= base_url() ?>admin/consulta_externo_admin/todos"><i class="fa-solid fa-list"></i><span class="submenu"><strong>Todos</strong></span></a></li>
          <?php if($_SESSION["idArea"] != 8){ ?>
            <li class="<?= $p=='externo_area' ? 'active' : '' ?>"><a href="<?= base_url() ?>admin/consulta_externo_admin/externo_area"><i class="fa-solid fa-hourglass"></i><span class="submenu"><strong>Pendientes</strong></span></a></li>
            <li class="<?= $p=='historial_area' ? 'active' : '' ?>"><a href="<?= base_url() ?>admin/consulta_externo_admin/historial_area"><i class="fa-solid fa-clock"></i><span class="submenu"><strong>Historial asignados</strong></span></a></li>
          <?php } ?>
          <li class="<?= $p=='consulta_rechazado' ? 'active' : '' ?>"><a href="<?= base_url() ?>admin/consulta_externo_admin/consulta_rechazado"><i class="fa-solid fa-x"></i><span class="submenu"><strong>Rechazados</strong></span></a></li>
          <li class="<?= $p=='consulta_externo_admin' ? 'active' : '' ?>"><a href="<?= base_url() ?>admin/consulta_externo_admin"><i class="fa-solid fa-book"></i><span class="submenu"><strong>Mi historial</strong></span></a></li>
        </ul>
      </li>

      <li class="nav-section"><span class="nav-label">Almacén</span></li>

      <li class="has-submenu has-sumbenu <?php if($p=='inventario_admin'||$p=='inventario_inactivo'||$p=='agregar'){echo 'active';}?>">
        <a href="#">
          <i class="fa fa-boxes-stacked"></i>
          <span class="nav-label">Inventario</span>
        </a>
        <ul class="list-unstyled">
          <li class="<?= $p=='inventario_admin' ? 'active' : '' ?>"><a href="<?= base_url() ?>admin/inventario_admin"><i class="fa-solid fa-boxes-packing"></i><span class="submenu"><strong>Activo</strong></span></a></li>
          <li class="<?= $p=='inventario_inactivo' ? 'active' : '' ?>"><a href="<?= base_url() ?>admin/inventario_inactivo"><i class="fa-solid fa-truck-ramp-box"></i><span class="submenu"><strong>Inactivo</strong></span></a></li>
          <li class="<?= $p=='agregar' ? 'active' : '' ?>"><a href="<?= base_url() ?>admin/agregar"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>Añadir producto</strong></span></a></li>
        </ul>
      </li>

      <li class="has-submenu <?php if($p=='requerimiento' || $p=='pendientes'){echo 'active';}?>">
        <a href="#">
          <i class="fa fa-receipt"></i>
          <span class="nav-label">Requerimientos de almacén</span>
        </a>
        <ul class="list-unstyled">
          <li class="<?= $p=='pendientes' ? 'active' : '' ?>"><a href="<?= base_url() ?>admin/requerimiento/pendientes"><i class="fa-solid fa-hourglass-half"></i><span class="submenu"><strong>Pendientes</strong></span></a></li>
          <li class="<?= $p=='requerimiento' ? 'active' : '' ?>"><a href="<?= base_url() ?>admin/requerimiento"><i class="fa-solid fa-list"></i><span class="submenu"><strong>Consulta</strong></span></a></li>
        </ul>
      </li>

      <li class="has-submenu has-sumbenu <?php if($p=='ordenes' || $p=='orden_compra'){echo 'active';}?>">
        <a href="#">
          <i class="fa-solid fa-money-check-dollar"></i>
          <span class="nav-label">Órdenes de compra</span>
        </a>
        <ul class="list-unstyled">
          <li class="<?= $p=='orden_compra' ? 'active' : '' ?>"><a href="<?= base_url() ?>admin/orden_compra"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>Agregar orden</strong></span></a></li>
          <li class="<?= $p=='ordenes' ? 'active' : '' ?>"><a href="<?= base_url() ?>admin/orden_compra/ordenes"><i class="fa-solid fa-clipboard-list"></i><span class="submenu"><strong>Consulta</strong></span></a></li>
        </ul>
      </li>

      <?php if (MOSTRAR_PATRIMONIO): /* Patrimonio oculto hasta que el módulo esté terminado */ ?>
      <li class="nav-section"><span class="nav-label">Patrimonio</span></li>

      <li class="has-submenu <?php if($p=='bienes_admin'||$p=='cambio_resguardo'||$p=='historial_resguardo'||$p=='carrito_bienes'||$p=='agregar_resguardo'){echo 'active';}?>">
        <a href="#">
          <i class="fa fa-clipboard-list"></i>
          <span class="nav-label">Bienes</span>
        </a>
        <ul class="list-unstyled">
         <li class="<?= $p=='bienes_admin' ? 'active' : '' ?>"><a href="<?= base_url(); ?>admin/bienes_admin"><i class="fa-solid fa-list"></i><span class="submenu"><strong>Todos</strong></span></a></li>
         <li class="<?= $p=='carrito_bienes' ? 'active' : '' ?>"><a href="<?= base_url(); ?>admin/bienes_admin/carrito_bienes"><i class="fa-solid fa-right-left"></i><span class="submenu"><strong>Transferir</strong></span></a></li>
         <li class="<?= $p=='cambio_resguardo' ? 'active' : '' ?>"><a href="<?= base_url(); ?>admin/bienes_admin/cambio_resguardo"><i class="fa-solid fa-couch"></i><span class="submenu"><strong>Resguardos</strong></span></a></li>
         <li class="<?= $p=='historial_resguardo' ? 'active' : '' ?>"><a href="<?= base_url(); ?>admin/bienes_admin/historial_resguardo"><i class="fa fa-receipt"></i><span class="submenu"><strong>Historial</strong></span></a></li>
         <li class="<?= $p=='agregar_resguardo' ? 'active' : '' ?>"><a href="<?= base_url(); ?>admin/bienes_admin/agregar_resguardo"><i class="fa fa-file-csv"></i><span class="submenu"><strong>Agregar (CSV)</strong></span></a></li>
        </ul>
      </li>
      <?php endif; ?>

      <li class="nav-section"><span class="nav-label">Ayuda</span></li>
      <li class="<?= $p=='ayuda' ? 'active' : '' ?>"><a href="<?= base_url() ?>admin/inicio_admin/ayuda"><i class="fa-solid fa-circle-question"></i><span class="nav-label">Asistencia</span></a></li>

    </ul>
  </nav>

</aside>
