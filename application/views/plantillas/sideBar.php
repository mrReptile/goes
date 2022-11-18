<aside class="left-panel above">

    <div class="user text-center">
      <img src="<?= base_url(); ?>static/images/empleados/<?= $this->session->foto?>"  onerror="if (this.src != 'error.jpg') this.src = '<?= base_url(); ?>static/images/empleados/no-foto.jpg';" class="img-circle" alt="...">
      <h4 class="user-name"> <span class="nav-label"><?= $this->session->Nombre; ?> <?= $this->session->Apaterno; ?></span></h4>
    </div>

    <nav class="navigation">
      <ul class="list-unstyled">
        <li class="<?php if(basename($_SERVER['PHP_SELF'])=='inicio'){echo 'active';}else{echo "";}?>"><a href = "<?=base_url()?>inicio"><i class="fa-solid fa-house"></i><span class="nav-label">Inicio</span></a></li>
        <li class="<?php if(basename($_SERVER['PHP_SELF'])=='inventario'){echo 'active';}else{echo "";}?>"><a href = "<?=base_url()?>inventario"><i class="fa-solid fa-boxes-packing"></i><span class="nav-label">Inventario</span></a></li>
        <li class="<?php if(basename($_SERVER['PHP_SELF'])=='requerimiento'){echo 'active';}else{echo "";}?>"><a href = "<?=base_url()?>requerimiento"><i class="fa-solid fa-shopping-cart"></i><span class="nav-label">Requerimiento de papeleria</span></a></li>
        <li class="<?php if(basename($_SERVER['PHP_SELF'])=='mis_requerimientos'){echo 'active';}else{echo "";}?>"><a href = "<?= base_url() ?>requerimiento/mis_requerimientos"><i class="fa-solid fa-clipboard-list"></i><span class="nav-label">Mis requerimientos</span></a></li>
      </ul>
    </nav>

  </aside>