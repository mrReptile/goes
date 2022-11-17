<aside class="left-panel above">

  <div class="user text-center">
    <img src="<?= base_url(); ?>static/images/empleados/<?= $this->session->foto ?>" onerror="if (this.src != 'error.jpg') this.src = '<?= base_url(); ?>static/images/empleados/no-foto.jpg';" class="img-circle" alt="...">
    <h4 class="user-name"><span class="nav-label"><?= $this->session->Nombre; ?> <?= $this->session->Apaterno; ?></span></h4>
  </div>

  <nav class="navigation">
    <ul class="list-unstyled">
      <li><a href="<?= base_url() ?>sistema/inicio_sistema"><i class="fa-solid fa-house"></i><span class="nav-label">Inicio</span></a></li>

      <li class="has-submenu">
        <a href="#">
          <i class="fa fa-edit"></i>
          <span class="nav-label">Inventario</span>
        </a>
        <ul class="list-unstyled">
          <li><a href="<?= base_url() ?>sistema/inventario_sistema"><i class="fa-solid fa-boxes-packing"></i><span class="nav-label submenu"><strong>Activo</strong></span></a></li>
          <li><a href="<?= base_url() ?>sistema/inventario_inactivo"><i class="fa-solid fa-truck-ramp-box"></i><span class="nav-label submenu"><strong>Inactivo</strong></span></a></li>
          <li><a href="<?= base_url() ?>sistema/agregar_inventario"><i class="fa-solid fa-plus"></i><span class="nav-label submenu"><strong>Añadir producto</strong></span></a></li>
        </ul>
      </li>

      <li class="has-submenu">
        <a href="#">
          <i class="fa fa-edit"></i>
          <span class="nav-label">Requerimiento</span>
        </a>
        <ul class="list-unstyled">
          <li><a href="<?= base_url() ?>sistema/requerimiento"><i class="fa-solid fa-receipt"></i><span class="nav-label submenu"><strong>Consulta</strong></span></a></li>  
          <li><a href="<?= base_url() ?>sistema/requerimiento/pendientes"><i class="fa-solid fa-hourglass-half"></i><span class="nav-label submenu"><strong>Pendientes</strong></span></a></li>
        </ul>
      </li>

      <li class="has-sumbenu">
        <a href="#">
          <i class="fa-solid fa-money-check-dollar"></i>
          <span class="nav-label">Ordenes de compra</span>
        </a>
        <ul class="list-unstyled">
          <li><a href="<?= base_url() ?>sistema/orden_compra"><i class="fa-solid fa-plus"></i><span class="nav-label submenu"><strong>Agregar orden</strong></span></a></li>
          <li><a href="<?= base_url() ?>sistema/orden_compra/ordenes"><i class="fa-solid fa-clipboard-list"></i><span class="nav-label submenu"><strong>Ver ordenes de compra</strong></span></a></li>
        </ul>
      </li>

      <li class="has-submenu">
        <a href="#">
          <i class="fa fa-users"></i>
          <span class="nav-label">Usuarios</span>
        </a>
        <ul class="list-unstyled">
          <li><a href="<?= base_url() ?>sistema/agregar_sistema"><i class="fa-solid fa-user-plus"></i><span class="nav-label submenu"><strong>Añadir usuario</strong> </span></a></li>
          <li><a href="<?= base_url() ?>sistema/usuarios_sistema"><i class="fa-solid fa-user-pen"></i><span class="nav-label submenu"><strong>Editar Usuarios</strong></span></a></li>
        </ul>
      </li>

    </ul>
  </nav>

</aside>