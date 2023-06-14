<aside class="left-panel above">

  <div class="user text-center">
    <img src="<?= base_url(); ?>static/images/empleados/<?= $this->session->foto ?>" onerror="if (this.src != 'error.jpg') this.src = '<?= base_url(); ?>static/images/empleados/no-foto.jpg';" class="img-circle" alt="...">
    <h4 class="user-name"><span class="nav-label"><?= $this->session->Nombre; ?> <?= $this->session->Apaterno; ?></span></h4>
  </div>

  <nav class="navigation">

    <ul class="list-unstyled">
      <li class="<?php if(basename($_SERVER['PHP_SELF'])=='inicio_sistema'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>sistema/inicio_sistema"><i class="fa-solid fa-house"></i><span class="nav-label">Inicio</span></a></li>

      <li class="has-submenu <?php if(basename($_SERVER['PHP_SELF'])=='externo_sistema' || basename($_SERVER['PHP_SELF'])=='fiprotur' || basename($_SERVER['PHP_SELF'])=='consulta_externo_sistema'|| basename($_SERVER['PHP_SELF'])=='externo_area' || basename($_SERVER['PHP_SELF'])=='consulta_rechazado' || basename($_SERVER['PHP_SELF'])=='reporte_general' || basename($_SERVER['PHP_SELF'])=='historial_area'){echo 'active';}?>">
           <a href="">
              <i class="fa fa-box"></i>
              <span class="nav-label">Requerimiento administrativo</span>
            </a>
            <ul class="list-unstyled">
              <li class="<?php if(basename($_SERVER['PHP_SELF'])=='externo_sistema'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>sistema/externo_sistema"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>GEQ</strong></span></a></li>
              <li class="<?php if(basename($_SERVER['PHP_SELF'])=='fiprotur'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>sistema/externo_sistema/fiprotur"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>FIPROTUR</strong></span></a></li>
              <?php
              if($_SESSION["idArea"] != 8){ ?>
                <li class="<?php if(basename($_SERVER['PHP_SELF'])=='externo_area'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>sistema/consulta_externo_sistema/externo_area"><i class="fa-solid fa-hourglass"></i><span class="submenu"><strong>Pendientes</strong></span></a></li>
                <li class="<?php if(basename($_SERVER['PHP_SELF'])=='historial_area'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>sistema/consulta_externo_sistema/historial_area"><i class="fa-solid fa-clock"></i><span class="submenu"><strong>Historial asignados</strong></span></a></li>
              <?php } ?>
              <li class="<?php if(basename($_SERVER['PHP_SELF'])=='consulta_rechazado'){echo 'active';}else{echo "";}?>"><a href = "<?= base_url() ?>sistema/consulta_externo_sistema/consulta_rechazado"><i class="fa-solid fa-x"></i><span class="submenu"><strong>Rechazados</strong></span></a></li>        
              <li class="<?php if(basename($_SERVER['PHP_SELF'])=='consulta_externo_sistema'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>sistema/consulta_externo_sistema"><i class="fa-solid fa-book"></i><span class="submenu"><strong>Historial</strong></span></a></li>
              <li class="<?php if(basename($_SERVER['PHP_SELF'])=='reporte_general'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>sistema/consulta_externo_sistema/reporte_general"><i class="fa-solid fa-book"></i><span class="submenu"><strong>Reporte general</strong></span></a></li>
            </ul>
      </li>

      <li class="has-submenu <?php if(basename($_SERVER['PHP_SELF'])=='inventario_sistema'||basename($_SERVER['PHP_SELF'])=='inventario_inactivo'||basename($_SERVER['PHP_SELF'])=='agregar_inventario'||basename($_SERVER['PHP_SELF'])=='requerimiento'||basename($_SERVER['PHP_SELF'])=='pendientes'||basename($_SERVER['PHP_SELF'])=='orden_compra'||basename($_SERVER['PHP_SELF'])=='ordenes'){echo 'active';}?>">
        <a href="">
          <i class="fa fa-edit"></i>
          <span class="nav-label">Almacén</span>
        </a>
        <ul class="list-unstyled">
          <li class="<?php if(basename($_SERVER['PHP_SELF'])=='inventario_sistema'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>sistema/inventario_sistema"><i class="fa-solid fa-boxes-packing"></i><span class="submenu"><strong>Activo</strong></span></a></li>
          <li class="<?php if(basename($_SERVER['PHP_SELF'])=='inventario_inactivo'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>sistema/inventario_inactivo"><i class="fa-solid fa-truck-ramp-box"></i><span class="submenu"><strong>Inactivo</strong></span></a></li>
          <li class="<?php if(basename($_SERVER['PHP_SELF'])=='agregar_inventario'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>sistema/agregar_inventario"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>Añadir producto</strong></span></a></li>
	      <li class="<?php if(basename($_SERVER['PHP_SELF'])=='requerimiento'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>sistema/requerimiento"><i class="fa-solid fa-receipt"></i><span class="submenu"><strong>Consulta req.</strong></span></a></li>  
          <li class="<?php if(basename($_SERVER['PHP_SELF'])=='pendientes'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>sistema/requerimiento/pendientes"><i class="fa-solid fa-hourglass-half"></i><span class="submenu"><strong>Pendientes req.</strong></span></a></li>
		  <li class="<?php if(basename($_SERVER['PHP_SELF'])=='orden_compra'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>sistema/orden_compra"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>Agregar orden</strong></span></a></li>
          <li class="<?php if(basename($_SERVER['PHP_SELF'])=='ordenes'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>sistema/orden_compra/ordenes"><i class="fa-solid fa-clipboard-list"></i><span class="submenu"><strong>Ver ordenes de compra</strong></span></a></li>
		</ul>
      </li>

      <li class="has-submenu <?php if(basename($_SERVER['PHP_SELF'])=='agregar_sistema'||basename($_SERVER['PHP_SELF'])=='usuarios_sistema'){echo 'active';}else{echo "";}?>">
        <a href="#">
          <i class="fa fa-users"></i>
          <span class="nav-label">Empleados</span>
        </a>
        <ul class="list-unstyled">
          <li class="<?php if(basename($_SERVER['PHP_SELF'])=='agregar_sistema'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>sistema/agregar_sistema"><i class="fa-solid fa-user-plus"></i><span class="submenu"><strong>Añadir usuario</strong> </span></a></li>
          <li class="<?php if(basename($_SERVER['PHP_SELF'])=='usuarios_sistema'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>sistema/usuarios_sistema"><i class="fa-solid fa-user-pen"></i><span class="submenu"><strong>Editar Usuarios</strong></span></a></li>
        </ul>
      </li>

      <li class="has-submenu <?php if(basename($_SERVER['PHP_SELF'])=='bienes_sistema'||basename($_SERVER['PHP_SELF'])=='cambio_resguardo'||basename($_SERVER['PHP_SELF'])=='historial_resguardo'||basename($_SERVER['PHP_SELF'])=='carrito_bienes'||basename($_SERVER['PHP_SELF'])=='agregar_resguardo'){echo 'active';}else{echo "";}?>">
        <a href="">
          <i class="fa fa-clipboard-list"></i>
          <span class="nav-label">Bienes</span>
        </a>
        <ul class="list-unstyled">
         <li class="<?php if(basename($_SERVER['PHP_SELF'])=='bienes_sistema'){echo 'active'; }else{echo "";} ?>"><a href="<?= base_url(); ?>sistema/bienes_sistema"><i class="fa-solid fa-list"></i><span class="submenu"><strong>Todos</strong></span></a></li>
         <li class="<?php if(basename($_SERVER['PHP_SELF'])=='carrito_bienes' ){echo 'active'; }else{echo "";} ?>"><a href="<?= base_url(); ?>sistema/bienes_sistema/carrito_bienes"><i class="fa-solid fa-right-left"></i><span class="submenu"><strong>Transferir</strong></span></a></li>
         <li class="<?php if(basename($_SERVER['PHP_SELF'])=='cambio_resguardo'){echo 'active';}else{echo "";} ?>"><a href="<?= base_url(); ?>sistema/bienes_sistema/cambio_resguardo"><i class="fa-solid fa-couch"></i><span class="submenu"><strong>Resguardos</strong></span></a></li>
         <li class="<?php if(basename($_SERVER['PHP_SELF'])=='historial_resguardo'){echo 'active';}else{echo "";} ?>"><a href="<?= base_url(); ?>sistema/bienes_sistema/historial_resguardo"><i class="fa fa-receipt"></i><span class="submenu"><strong>Historial</strong></span></a></li>
         <li class="<?php if(basename($_SERVER['PHP_SELF'])=='agregar_resguardo'){echo 'active';}else{echo "";} ?>"><a href="<?= base_url(); ?>sistema/bienes_sistema/agregar_resguardo"><i class="fa fa-floppy-disk"></i><span class="submenu"><strong>Agregar</strong></span></a></li>
        </ul>
      </li>
	  
	  <li class="<?php if(basename($_SERVER['PHP_SELF'])=='ayuda'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>sistema/inicio_sistema/ayuda"><i class="fa-solid fa-question-circle"></i><span class="nav-label">Asistencia</span></a></li>
      

    </ul>
  </nav>

</aside>