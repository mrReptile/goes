<!DOCTYPE html>

<head>
  <?php $this->load->view("plantillas/header"); ?>
</head>

<body>

  <!-- Preloader -->
  <!-- <?php $this->load->view("plantillas/loading"); ?> -->


  <!---- sideBar--------->
  <?php $this->load->view("plantillas/sideBar_sistema"); ?>


  <!---- HeaderBar ------>
  <section class="content">
    <?php $this->load->view("plantillas/headerBar"); ?>



    <div class="warper container-fluid">

      <div class="page-header">
        <h1>Inicio</h1>
        <p>Accesos frecuentes.</p>
      </div>

      <div class="goes-grid">
        <a class="quick-card span-3" href="<?= base_url() ?>sistema/usuarios_sistema">
          <span class="quick-card__icon "><i class="fa-solid fa-users"></i></span>
          <span><span class="quick-card__title">Usuarios</span><span class="quick-card__text">Editar, activar y dar de baja empleados.</span></span>
        </a>
        <a class="quick-card span-3" href="<?= base_url() ?>sistema/consulta_externo_sistema/reporte_general">
          <span class="quick-card__icon is-blue"><i class="fa-solid fa-book"></i></span>
          <span><span class="quick-card__title">Reporte general</span><span class="quick-card__text">Todos los requerimientos administrativos.</span></span>
        </a>
        <a class="quick-card span-3" href="<?= base_url() ?>sistema/inventario_sistema">
          <span class="quick-card__icon is-orange"><i class="fa-solid fa-boxes-packing"></i></span>
          <span><span class="quick-card__title">Inventario</span><span class="quick-card__text">Existencias y edición de productos.</span></span>
        </a>
        <a class="quick-card span-3" href="<?= base_url() ?>sistema/requerimiento/pendientes">
          <span class="quick-card__icon is-magenta"><i class="fa-solid fa-hourglass-half"></i></span>
          <span><span class="quick-card__title">Pedidos pendientes</span><span class="quick-card__text">Autorizar requerimientos de almacén.</span></span>
        </a>
      </div>

      <!-- Work Here -->

    </div>
    <!-- Warper Ends Here (working area) -->

  </section>
  <!-- Content Block Ends Here (right box)-->

  <?php $this->load->view('plantillas/footer'); ?>

</body>

</html>