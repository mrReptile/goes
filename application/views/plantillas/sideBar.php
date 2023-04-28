<aside class="left-panel above">

    <div class="user text-center">
      <img src="<?= base_url(); ?>static/images/empleados/<?= $this->session->foto?>"  onerror="if (this.src != 'error.jpg') this.src = '<?= base_url(); ?>static/images/empleados/no-foto.jpg';" class="img-circle" alt="...">
      <h4 class="user-name"> <span class="nav-label"><?= $this->session->Nombre; ?> <?= $this->session->Apaterno; ?></span></h4>
    </div>

    <nav class="navigation">
      <ul class="list-unstyled">
        <li class="has-submenu <?php if(basename($_SERVER['PHP_SELF'])=='requerimiento_externo' || basename($_SERVER['PHP_SELF'])=='fiprotur' || basename($_SERVER['PHP_SELF'])=='consulta_externo'|| basename($_SERVER['PHP_SELF'])=='externo_area'|| basename($_SERVER['PHP_SELF'])=='consulta_rechazado'|| basename($_SERVER['PHP_SELF'])=='finalizar'|| basename($_SERVER['PHP_SELF'])=='historial_area'){echo 'active';}else{echo "";}?>">
           <a href="#">
             <i class="fa fa-box"></i>
              <span class="nav-label">Requerimiento administrativo</span>
            </a>
            <ul class="list-unstyled">
              <li class="<?php if(basename($_SERVER['PHP_SELF'])=='requerimiento_externo'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>requerimiento_externo"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>GEQ</strong></span></a></li>
              <li class="<?php if(basename($_SERVER['PHP_SELF'])=='fiprotur'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>requerimiento_externo/fiprotur"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>FIPROTUR</strong></span></a></li>
              <?php
              if($_SESSION["idArea"] != 8){ ?>
                <li class="<?php if(basename($_SERVER['PHP_SELF'])=='externo_area'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>consulta_externo/externo_area"><i class="fa-solid fa-hourglass"></i><span class="submenu"><strong>Pendientes</strong></span></a></li>
                <li class="<?php if(basename($_SERVER['PHP_SELF'])=='historial_area'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>consulta_externo/historial_area"><i class="fa-solid fa-clock"></i><span class="submenu"><strong>Historial asignados</strong></span></a></li>
              <?php } ?>
              <?php
              if($_SESSION["idArea"] == 9){ ?>
                <li class="<?php if(basename($_SERVER['PHP_SELF'])=='finalizar'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>consulta_externo/finalizar"><i class="fa-solid fa-check"></i><span class="submenu"><strong>Finalizar</strong></span></a></li>
              <?php } ?>
              <li class="<?php if(basename($_SERVER['PHP_SELF'])=='consulta_rechazado'){echo 'active';}else{echo "";}?>"><a href = "<?= base_url() ?>consulta_externo/consulta_rechazado"><i class="fa-solid fa-x"></i><span class="submenu"><strong>Rechazados</strong></span></a></li>        
              <li class="<?php if(basename($_SERVER['PHP_SELF'])=='consulta_externo'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>consulta_externo"><i class="fa-solid fa-book"></i><span class="submenu"><strong>MI historial</strong></span></a></li>
            </ul>
        </li>

        <li class="has-submenu <?php if(basename($_SERVER['PHP_SELF'])=='inventario' || basename($_SERVER['PHP_SELF'])=='requerimiento' || basename($_SERVER['PHP_SELF'])=='mis_requerimientos'){echo 'active';}else{echo "";}?>">
          <a href="#">
            <i class="fa fa-boxes-packing"></i>
            <span class="nav-label">Requerimento de almacén</span>
          </a>
          <ul class="list-unstyled">
            <li class="<?php if(basename($_SERVER['PHP_SELF'])=='inventario'){echo 'active';}else{echo "";}?>"><a href = "<?=base_url()?>inventario"><i class="fa-solid fa-plus"></i><span class="submenu"><strong>Crear requerimiento</strong></span></a></li>
            <li class="<?php if(basename($_SERVER['PHP_SELF'])=='requerimiento'){echo 'active';}else{echo "";}?>"><a href = "<?=base_url()?>requerimiento"><i class="fa-solid fa-envelope"></i><span class="submenu"><strong>Enviar requerimiento</strong></span></a></li>
            <li class="<?php if(basename($_SERVER['PHP_SELF'])=='mis_requerimientos'){echo 'active';}else{echo "";}?>"><a href = "<?= base_url() ?>requerimiento/mis_requerimientos"><i class="fa-solid fa-clipboard-list"></i><span class="submenu"><strong>Historial</strong></span></a></li>        
          </ul>
        </li>
		
		<li class="<?php if(basename($_SERVER['PHP_SELF'])=='ayuda'){echo 'active';}else{echo "";}?>"><a href="<?= base_url() ?>inicio/ayuda"><i class="fa-solid fa-question-circle"></i><span class="nav-label">Asistencia</span></a></li>
      </ul>
    </nav>

  </aside>