<!DOCTYPE html>

<head>
  <?php $this->load->view("plantillas/header"); ?>

  <!-- google charts -->
  <script src="https://www.gstatic.com/charts/loader.js"></script>
</head>

<body>

  <!---- sideBar--------->
  <?php $this->load->view("plantillas/sideBar_admin"); ?>


  <!---- HeaderBar ------>
  <section class="content">
    <?php $this->load->view("plantillas/headerBar"); ?>

    <div class="warper container-fluid">

      <div class="page-header">
        <h3>Bienvenido <?= html_escape($_SESSION["Nombre"]) ?> <?= html_escape($_SESSION["Apaterno"]) ?></h3> <a href="<?= base_url(); ?>static/secreto.gif" class="btn btn-warning" style="display:none;">No</a>
        <p>Resumen del almacén y accesos frecuentes.</p>
      </div>

      <!-- NUEVO: accesos rápidos a rutas existentes -->
      <div class="goes-grid" style="margin-bottom:20px">
        <a class="quick-card <?= MOSTRAR_PATRIMONIO ? 'span-3' : 'span-4' ?>" href="<?= base_url() ?>admin/requerimiento/pendientes">
          <span class="quick-card__icon is-orange"><i class="fa-solid fa-hourglass-half"></i></span>
          <span><span class="quick-card__title">Pedidos pendientes</span><span class="quick-card__text">Autorizar requerimientos de almacén.</span></span>
        </a>
        <a class="quick-card <?= MOSTRAR_PATRIMONIO ? 'span-3' : 'span-4' ?>" href="<?= base_url() ?>admin/inventario_admin">
          <span class="quick-card__icon"><i class="fa-solid fa-boxes-packing"></i></span>
          <span><span class="quick-card__title">Inventario</span><span class="quick-card__text">Existencias y edición de productos.</span></span>
        </a>
        <a class="quick-card <?= MOSTRAR_PATRIMONIO ? 'span-3' : 'span-4' ?>" href="<?= base_url() ?>admin/orden_compra">
          <span class="quick-card__icon is-blue"><i class="fa-solid fa-money-check-dollar"></i></span>
          <span><span class="quick-card__title">Nueva orden de compra</span><span class="quick-card__text">Registrar entradas al almacén.</span></span>
        </a>
        <?php if (MOSTRAR_PATRIMONIO): ?>
        <a class="quick-card <?= MOSTRAR_PATRIMONIO ? 'span-3' : 'span-4' ?>" href="<?= base_url() ?>admin/bienes_admin">
          <span class="quick-card__icon is-magenta"><i class="fa-solid fa-clipboard-list"></i></span>
          <span><span class="quick-card__title">Bienes</span><span class="quick-card__text">Resguardos y transferencias.</span></span>
        </a>
        <?php endif; ?>
      </div>

      <div class="goes-grid">
        <div class="card span-5">
          <div class="card-header">Productos con pocas unidades <small>(5 o menos)</small></div>
          <div class="card-body">
            <table id="tabla" class="display dt-responsive">
              <thead>
                <tr>
                  <th>Clave</th>
                  <th>Producto</th>
                  <th>Saldo actual</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>

        <div class="card span-7">
          <div class="card-header">Gráficas</div>
          <div class="card-body">
            <figure class="highcharts-figure">
              <div id="container"></div>
            </figure>
            <div class="chart-box">
              <div id="myPieChart"></div>
            </div>
          </div>
        </div>
      </div>

    </div>
    <!-- Warper Ends Here (working area) -->

  </section>
  <!-- Content Block Ends Here (right box)-->

  <!-- modal de pendientes -->
  <div id="pendientes" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4>Pendientes</h4>
                </div>
                <div class="modal-body">
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <strong>
                                <h3 id="cantidad"></h3>
                            </strong>
                        </div>
                    </div>
                    <div class="row inputs">
                        <h4>Requerimientos: </h4>
                        <table id="tabla_pendientes">
                            <thead>
                                <th>Folio</th>
                                <th>Solicitante</th>
                                <th>Fecha de recibido</th>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <a id="btn_archivo" class="btn btn-warning btn-lg btn-block" href="<?= base_url(); ?>/admin/consulta_externo_admin/externo_area">Ir a pendientes</a>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- fin modal de pendientes -->

  <?php $this->load->view('plantillas/footer'); ?>
  <script src="<?= base_url(); ?>static/js/custom-js/inicio_admin.js"></script>

  <?php if($_SESSION["idArea"] != 8) { ?>	
  <script src="<?= base_url(); ?>static/js/custom-js/alerta_admin.js?v=2"></script>
  <?php } ?>

</body>

</html>