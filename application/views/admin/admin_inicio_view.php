<!DOCTYPE html>

<head>
  <?php $this->load->view("plantillas/header"); ?>

  <!-- highcharts -->
  <script src="<?= base_url(); ?>static/charts/code/highcharts.js"></script>
  <script src="<?= base_url(); ?>static/charts/code/modules/data.js"></script>
  <script src="<?= base_url(); ?>static/charts/code/modules/accessibility.js"></script>

</head>

<body>

  <!---- sideBar--------->
  <?php $this->load->view("plantillas/sideBar_admin"); ?>


  <!---- HeaderBar ------>
  <section class="content">
    <?php $this->load->view("plantillas/headerBar"); ?>



    <div class="warper container-fluid">

      <div class="page-header">
        <h3>Bienvenido <?= $_SESSION["Nombre"] ?> <?= $_SESSION["Apaterno"] ?></h3> <a href="<?= base_url(); ?>static/secreto.gif" class="btn btn-warning" style="display:none;">No</a>
      </div>

      <div>
        <div class="col col-md-5">
          <h4 class="text-1">Productos con pocas unidades</h4>
          <hr class="gradient">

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

      <div class="cell-1">
        <div class="col col-md-7">
          <h4>Gráficas</h4>
          <hr class="gradient">

          <figure class="highcharts-figure">
            <div id="container"></div>
          </figure>

        </div>
      </div>
      <!-- Work Here -->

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
                        <h4>Productos: </h4>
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
  <script src="<?= base_url(); ?>static/js/custom-js/alerta_admin.js"></script>

</body>

</html>