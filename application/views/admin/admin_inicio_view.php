<!DOCTYPE html>

<head>
  <?php $this->load->view("plantillas/header"); ?>

  <!-- highcharts -->
  <script src="<?= base_url(); ?>static/charts/code/highcharts.js"></script>
  <script src="<?= base_url(); ?>static/charts/code/modules/data.js"></script>
  <script src="<?= base_url(); ?>static/charts/code/modules/accessibility.js"></script>

</head>

<body>

  <!-- Preloader -->
  <!-- <?php $this->load->view("plantillas/loading"); ?> -->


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

  <?php $this->load->view('plantillas/footer'); ?>
  <script src="<?= base_url(); ?>static/js/custom-js/inicio_admin.js"></script>

</body>

</html>