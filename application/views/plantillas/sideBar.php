<?php $p = basename($_SERVER['PHP_SELF']); ?>
<aside class="left-panel above" aria-label="Menú principal">

    <a class="sidebar-brand" href="<?= base_url() ?>inicio">
      <span class="sidebar-brand__mark" aria-hidden="true">Q</span>
      <span class="sidebar-brand__text">
        <span class="sidebar-brand__title">Requerimientos</span>
        <span class="sidebar-brand__sub">SECTUR · Apoyo Administrativo</span>
      </span>
    </a>

    <div class="user text-center">
      <img src="<?= base_url(); ?>static/images/empleados/<?= html_escape($this->session->foto) ?>"  onerror="if (this.src != 'error.jpg') this.src = '<?= base_url(); ?>static/images/empleados/no-foto.jpg';" class="img-circle" alt="">
      <h4 class="user-name"> <span class="nav-label"><?= html_escape($this->session->Nombre) ?> <?= html_escape($this->session->Apaterno) ?></span><span class="user-role nav-label">Usuario</span></h4>
    </div>

    <nav class="navigation">
      <ul class="list-unstyled">
        <!-- NUEVO: acceso a Inicio (antes no había enlace) -->
        <li class="<?= ($p=='inicio' || $p=='index.php') ? 'active' : '' ?>"><a href="<?= base_url() ?>inicio"><i class="fa-solid fa-house"></i><span class="nav-label">Inicio</span></a></li>

        <li class="nav-section"><span class="nav-label">Solicitudes</span></li>

        <li class="has-submenu <?php if($p=='requerimiento_externo' || $p=='fiprotur' || $p=='consulta_externo'|| $p=='externo_area'|| $p=='consulta_rechazado'|| $p=='finalizar'|| $p=='historial_area'){echo 'active';}?>">
           <a href="#">
             <i class="fa fa-box"></i>
              <span class="nav-label">Requerimiento administrativo</span>
            </a>
            <ul class="list-unstyled">
              <li class="<?= $p=='requerimiento_externo' ? 'active' : '' ?>"><a href="<?= base_url() ?>requerimiento_externo"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>Nuevo GEQ</strong></span></a></li>
              <li class="<?= $p=='fiprotur' ? 'active' : '' ?>"><a href="<?= base_url() ?>requerimiento_externo/fiprotur"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>Nuevo FIPROTUR</strong></span></a></li>
              <?php if($_SESSION["idArea"] != 8){ ?>
                <li class="<?= $p=='externo_area' ? 'active' : '' ?>"><a href="<?= base_url() ?>consulta_externo/externo_area"><i class="fa-solid fa-hourglass"></i><span class="submenu"><strong>Pendientes</strong></span></a></li>
                <li class="<?= $p=='historial_area' ? 'active' : '' ?>"><a href="<?= base_url() ?>consulta_externo/historial_area"><i class="fa-solid fa-clock"></i><span class="submenu"><strong>Historial asignados</strong></span></a></li>
              <?php } ?>
              <?php if($_SESSION["idArea"] == 9){ ?>
                <li class="<?= $p=='finalizar' ? 'active' : '' ?>"><a href="<?= base_url() ?>consulta_externo/finalizar"><i class="fa-solid fa-check"></i><span class="submenu"><strong>Finalizar</strong></span></a></li>
              <?php } ?>
              <li class="<?= $p=='consulta_rechazado' ? 'active' : '' ?>"><a href="<?= base_url() ?>consulta_externo/consulta_rechazado"><i class="fa-solid fa-x"></i><span class="submenu"><strong>Rechazados</strong></span></a></li>
              <li class="<?= $p=='consulta_externo' ? 'active' : '' ?>"><a href="<?= base_url() ?>consulta_externo"><i class="fa-solid fa-book"></i><span class="submenu"><strong>Mi historial</strong></span></a></li>
            </ul>
        </li>

        <li class="has-submenu <?php if($p=='inventario' || $p=='requerimiento' || $p=='mis_requerimientos'){echo 'active';}?>">
          <a href="#">
            <i class="fa fa-boxes-packing"></i>
            <span class="nav-label">Requerimiento de almacén</span>
          </a>
          <ul class="list-unstyled">
            <li class="<?= $p=='inventario' ? 'active' : '' ?>"><a href="<?=base_url()?>inventario"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>Crear requerimiento</strong></span></a></li>
            <li class="<?= $p=='requerimiento' ? 'active' : '' ?>"><a href="<?=base_url()?>requerimiento"><i class="fa-solid fa-cart-shopping"></i><span class="submenu"><strong>Enviar requerimiento</strong></span></a></li>
            <li class="<?= $p=='mis_requerimientos' ? 'active' : '' ?>"><a href="<?= base_url() ?>requerimiento/mis_requerimientos"><i class="fa-solid fa-clipboard-list"></i><span class="submenu"><strong>Historial</strong></span></a></li>
          </ul>
        </li>

        <li class="nav-section"><span class="nav-label">Ayuda</span></li>
        <li class="<?= $p=='ayuda' ? 'active' : '' ?>"><a href="<?= base_url() ?>inicio/ayuda"><i class="fa-solid fa-circle-question"></i><span class="nav-label">Asistencia</span></a></li>
      </ul>
    </nav>

</aside>
