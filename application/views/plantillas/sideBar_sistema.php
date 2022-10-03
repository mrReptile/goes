<aside class="left-panel">

    <div class="user text-center">
      <img src="<?= base_url(); ?>static/assets/images/empleados/<?= $this->session->foto?>"  onerror="if (this.src != 'error.jpg') this.src = '<?= base_url(); ?>static/assets/images/empleados/no-foto.jpg';" class="img-circle" alt="..." >
      <h4 class="user-name"><?= $this->session->Nombre; ?> <?= $this->session->Apaterno; ?></h4>
    </div>

    <nav class="navigation">
      <ul class="list-unstyled">
        <li><a href = "<?=base_url()?>sistema/inicio_sistema"><i class="fa-solid fa-house"></i><span class="nav-label">Inicio</span></a></li>
        <li><a href = "<?=base_url()?>sistema/inventario_sistema"><i class="fa-solid fa-boxes-packing"></i><span class="nav-label">Inventario activo</span></a></li>
        <li><a href = "<?=base_url()?>sistema/inventario_inactivo"><i class="fa-solid fa-truck-ramp-box"></i><span class="nav-label">Inventario inactivo</span></a></li>
        <li><a href = "<?=base_url()?>sistema/agregar_inventario"><i class="fa-solid fa-box-open"></i><span class="nav-label">Añadir producto</span></a></li>
        <li><a href = "<?=base_url()?>sistema/agregar_sistema"><i class="fa-solid fa-user-plus"></i><span class="nav-label">Añadir usuario</span></a></li>
        <li><a href = "<?=base_url()?>sistema/usuarios_sistema"><i class="fa-solid fa-users"></i><span class="nav-label">Editar Usuarios</span></a></li>
      </ul>
    </nav>

  </aside>