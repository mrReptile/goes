<!DOCTYPE html>
<html lang="es">
<head>
  <?php $this->load->view("plantillas/header"); ?>
</head>

<body>

  <!---- sideBar--------->
  <?php $this->load->view("plantillas/sideBar"); ?>

  <!---- HeaderBar ------>
  <section class="content">
    <?php $this->load->view("plantillas/headerBar"); ?>

    <div class="warper container-fluid">

      <div class="page-header">
        <h1>Hola, <?= html_escape($this->session->Nombre) ?></h1>
        <p>¿Qué necesitas hacer hoy? Elige una opción para empezar.</p>
      </div>

      <!-- NUEVO: la página de Inicio estaba vacía. Son accesos a rutas que ya existen. -->
      <h2 class="section-title">Crear una solicitud</h2>
      <div class="goes-grid">
        <a class="quick-card span-4" href="<?= base_url() ?>requerimiento_externo">
          <span class="quick-card__icon"><i class="fa-solid fa-file-circle-plus"></i></span>
          <span><span class="quick-card__title">Requerimiento GEQ</span><span class="quick-card__text">Bienes o servicios con presupuesto de Gobierno del Estado.</span></span>
        </a>
        <a class="quick-card span-4" href="<?= base_url() ?>requerimiento_externo/fiprotur">
          <span class="quick-card__icon is-magenta"><i class="fa-solid fa-file-circle-plus"></i></span>
          <span><span class="quick-card__title">Requerimiento FIPROTUR</span><span class="quick-card__text">Solicitudes ligadas a un proyecto y sesión del fideicomiso.</span></span>
        </a>
        <a class="quick-card span-4" href="<?= base_url() ?>inventario">
          <span class="quick-card__icon is-orange"><i class="fa-solid fa-boxes-packing"></i></span>
          <span><span class="quick-card__title">Pedido de almacén</span><span class="quick-card__text">Papelería, café, limpieza y consumibles.</span></span>
        </a>
      </div>

      <h2 class="section-title">Seguimiento</h2>
      <div class="goes-grid">
        <?php if($_SESSION["idArea"] != 8){ ?>
        <a class="quick-card span-3" href="<?= base_url() ?>consulta_externo/externo_area">
          <span class="quick-card__icon is-orange"><i class="fa-solid fa-hourglass-half"></i></span>
          <span><span class="quick-card__title">Pendientes de mi área</span><span class="quick-card__text">Revisar, aprobar o rechazar.</span></span>
        </a>
        <?php } ?>
        <?php if($_SESSION["idArea"] == 9){ ?>
        <a class="quick-card span-3" href="<?= base_url() ?>consulta_externo/finalizar">
          <span class="quick-card__icon"><i class="fa-solid fa-check-double"></i></span>
          <span><span class="quick-card__title">Finalizar</span><span class="quick-card__text">Aprobación final de requerimientos.</span></span>
        </a>
        <?php } ?>
        <a class="quick-card span-3" href="<?= base_url() ?>consulta_externo">
          <span class="quick-card__icon is-blue"><i class="fa-solid fa-book"></i></span>
          <span><span class="quick-card__title">Mi historial</span><span class="quick-card__text">Estatus de mis requerimientos administrativos.</span></span>
        </a>
        <a class="quick-card span-3" href="<?= base_url() ?>consulta_externo/consulta_rechazado">
          <span class="quick-card__icon is-magenta"><i class="fa-solid fa-rotate-left"></i></span>
          <span><span class="quick-card__title">Rechazados</span><span class="quick-card__text">Corregir y reenviar.</span></span>
        </a>
        <a class="quick-card span-3" href="<?= base_url() ?>requerimiento/mis_requerimientos">
          <span class="quick-card__icon is-orange"><i class="fa-solid fa-clipboard-list"></i></span>
          <span><span class="quick-card__title">Pedidos de almacén</span><span class="quick-card__text">Historial de mis pedidos.</span></span>
        </a>
      </div>

      <h2 class="section-title">¿Dudas?</h2>
      <div class="goes-grid">
        <a class="quick-card span-6" href="<?= base_url() ?>inicio/ayuda">
          <span class="quick-card__icon"><i class="fa-solid fa-circle-question"></i></span>
          <span><span class="quick-card__title">Asistencia y formatos</span><span class="quick-card__text">Contactos de cada dirección, calendarios y formatos descargables.</span></span>
        </a>
      </div>

    </div>
    <!-- Warper Ends Here (working area) -->

  </section>
  <!-- Content Block Ends Here (right box)-->

  <?php $this->load->view('plantillas/footer'); ?>

</body>

</html>
