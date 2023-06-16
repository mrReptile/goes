<aside class="left-panel above">

  <div class="user text-center">
    <img src="<?= base_url(); ?>static/images/empleados/<?= $this->session->foto ?>" onerror="if (this.src != 'error.jpg') this.src = '<?= base_url(); ?>static/images/empleados/no-foto.jpg';" class="img-circle" alt="...">
    <h4 class="user-name" aria-expanded="false"><span class="nav-label"><?= $this->session->Nombre; ?> <?= $this->session->Apaterno; ?></span></h4>
  </div>

  <nav class="navigation">
    <ul class="list-unstyled">

      <li class="<?php if(basename($_SERVER['PHP_SELF'])=='inicio_admin'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>admin/inicio_admin"><i class="fa-solid fa-house"></i><span class="nav-label">Inicio</span></a></li>

      <li class="has-sumbenu <?php if(basename($_SERVER['PHP_SELF'])=='inventario_admin'||basename($_SERVER['PHP_SELF'])=='inventario_inactivo'||basename($_SERVER['PHP_SELF'])=='agregar'){echo 'active';}else{echo "";}?>">
        <a href="#">
          <i class="fa fa-edit"></i>
          <span class="nav-label">Almacén</span>
        </a>
        <ul class="list-unstyled">
          <li class="<?php if(basename($_SERVER['PHP_SELF'])=='inventario_admin'){echo 'active';}else{echo "";}?>" ><a href="<?= base_url() ?>admin/inventario_admin"><i class="fa-solid fa-boxes-packing"></i><span class="submenu"> <strong> Activo </strong></span></a></li>
          <li class="<?php if(basename($_SERVER['PHP_SELF'])=='inventario_inactivo'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>admin/inventario_inactivo"><i class="fa-solid fa-truck-ramp-box"></i><span class="submenu"> <strong> Inactivo </strong></span></a></li>
          <li class="<?php if(basename($_SERVER['PHP_SELF'])=='agregar'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>admin/agregar"><i class="fa-solid fa-plus"></i><span class="submenu"> <strong>Añadir producto</strong></span></a></li>
        </ul>
      </li>

      <li class="has-submenu <?php if(basename($_SERVER['PHP_SELF'])=='requerimiento' || basename($_SERVER['PHP_SELF'])=='pendientes'){echo 'active';}else{echo "";}?>">
        <a href="#">
          <i class="fa fa-box"></i>
          <span class="nav-label">Requerimiento</span>
        </a>
        <ul class="list-unstyled">
          <li class="<?php if(basename($_SERVER['PHP_SELF'])=='requerimiento'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>admin/requerimiento"><i class="fa-solid fa-receipt"></i><span class="submenu"><strong>Consulta</strong></span></a></li>
          <li class="<?php if(basename($_SERVER['PHP_SELF'])=='pendientes'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>admin/requerimiento/pendientes"><i class="fa-solid fa-hourglass-half"></i><span class="submenu"><strong>Pendientes</strong></span></a></li>
        </ul>
      </li>

      <li class="has-sumbenu <?php if(basename($_SERVER['PHP_SELF'])=='ordenes' || basename($_SERVER['PHP_SELF'])=='orden_compra'){echo 'active';}else{echo "";}?>">
        <a href="#">
          <i class="fa-solid fa-money-check-dollar"></i>
          <span class="nav-label">Ordenes de compra</span>
        </a>
        <ul class="list-unstyled">
          <li class="<?php if(basename($_SERVER['PHP_SELF'])=='ordenes'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>admin/orden_compra/ordenes"><i class="fa-solid fa-clipboard-list"></i><span class="submenu"><strong>Consulta</strong></span></a></li>
          <li class="<?php if(basename($_SERVER['PHP_SELF'])=='orden_compra'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>admin/orden_compra"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>Agregar orden</strong></span></a></li>
        </ul>
      </li>
      
      <li class="has-submenu <?php if(basename($_SERVER['PHP_SELF'])=='externo_admin' || basename($_SERVER['PHP_SELF'])=='fiprotur' || basename($_SERVER['PHP_SELF'])=='consulta_externo_admin'|| basename($_SERVER['PHP_SELF'])=='externo_area' || basename($_SERVER['PHP_SELF'])=='consulta_rechazado' || basename($_SERVER['PHP_SELF'])=='historial_area'){echo 'active';}else{echo "";}?>">
        <a href="#">
          <i class="fa fa-box"></i>
          <span class="nav-label">Requerimiento administrativo</span>
        </a>
        <ul class="list-unstyled">
          <li class="<?php if(basename($_SERVER['PHP_SELF'])=='externo_admin'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>admin/externo_admin"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>GEQ</strong></span></a></li>
          <li class="<?php if(basename($_SERVER['PHP_SELF'])=='fiprotur'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>admin/externo_admin/fiprotur"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>FIPROTUR</strong></span></a></li>
            <?php
              if($_SESSION["idArea"] != 8){ ?>
                <li class="<?php if(basename($_SERVER['PHP_SELF'])=='externo_area'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>admin/consulta_externo_admin/externo_area"><i class="fa-solid fa-hourglass"></i><span class="submenu"><strong>Pendientes</strong></span></a></li>
                <li class="<?php if(basename($_SERVER['PHP_SELF'])=='historial_area'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>admin/consulta_externo_admin/historial_area"><i class="fa-solid fa-clock"></i><span class="submenu"><strong>Historial asignados</strong></span></a></li>
              <?php } ?>
                <li class="<?php if(basename($_SERVER['PHP_SELF'])=='consulta_rechazado'){echo 'active';}else{echo "";}?>"><a href = "<?= base_url() ?>admin/consulta_externo_admin/consulta_rechazado"><i class="fa-solid fa-x"></i><span class="submenu"><strong>Rechazados</strong></span></a></li>        
                <li class="<?php if(basename($_SERVER['PHP_SELF'])=='consulta_externo_admin'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>admin/consulta_externo_admin"><i class="fa-solid fa-book"></i><span class="submenu"><strong>Mi historial</strong></span></a></li>
        </ul>
      </li>

      <li class="has-submenu <?php if(basename($_SERVER['PHP_SELF'])=='bienes_admin'||basename($_SERVER['PHP_SELF'])=='cambio_resguardo'||basename($_SERVER['PHP_SELF'])=='historial_resguardo'||basename($_SERVER['PHP_SELF'])=='carrito_bienes'||basename($_SERVER['PHP_SELF'])=='agregar_resguardo'){echo 'active';}else{echo "";}?>">
        <a href="">
          <i class="fa fa-clipboard-list"></i>
          <span class="nav-label">Bienes</span>
        </a>
        <ul class="list-unstyled">
         <li class="<?php if(basename($_SERVER['PHP_SELF'])=='bienes_admin'){echo 'active'; }else{echo "";} ?>"><a href="<?= base_url(); ?>admin/bienes_admin"><i class="fa-solid fa-list"></i><span class="submenu"><strong>Todos</strong></span></a></li>
         <li class="<?php if(basename($_SERVER['PHP_SELF'])=='carrito_bienes' ){echo 'active'; }else{echo "";} ?>"><a href="<?= base_url(); ?>admin/bienes_admin/carrito_bienes"><i class="fa-solid fa-right-left"></i><span class="submenu"><strong>Transferir</strong></span></a></li>
         <li class="<?php if(basename($_SERVER['PHP_SELF'])=='cambio_resguardo'){echo 'active';}else{echo "";} ?>"><a href="<?= base_url(); ?>admin/bienes_admin/cambio_resguardo"><i class="fa-solid fa-couch"></i><span class="submenu"><strong>Resguardos</strong></span></a></li>
         <li class="<?php if(basename($_SERVER['PHP_SELF'])=='historial_resguardo'){echo 'active';}else{echo "";} ?>"><a href="<?= base_url(); ?>admin/bienes_admin/historial_resguardo"><i class="fa fa-receipt"></i><span class="submenu"><strong>Historial</strong></span></a></li>
         <li class="<?php if(basename($_SERVER['PHP_SELF'])=='agregar_resguardo'){echo 'active';}else{echo "";} ?>"><a href="<?= base_url(); ?>admin/bienes_admin/agregar_resguardo"><i class="fa fa-floppy-disk"></i><span class="submenu"><strong>Agregar</strong></span></a></li>
        </ul>
      </li>

		<li class="<?php if(basename($_SERVER['PHP_SELF'])=='ayuda'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>admin/inicio_admin/ayuda"><i class="fa-solid fa-question-circle"></i><span class="nav-label">Asistencia</span></a></li>

    </ul>
  </nav>

</aside>