<!DOCTYPE html>

<head>
  <?php $this->load->view("plantillas/header"); ?>
  
  <!-- google charts -->
  <script src="https://www.gstatic.com/charts/loader.js"></script>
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
      </div>

      <div class="cell-1">
        <div class="col col-md-12">
          <h4>Total de administrativos</h4>
          <hr class="gradient">

          <div id="chart">

          </div>
        </div>
      </div>

      <div class="cell-1">
        <div class="col col-md-12">
          <h4>Total de administrativos por área</h4>
          <hr class="gradient">

          <div id="chart2">

          </div>
        </div>
      </div>

      <!-- Work Here -->

    </div>
    <!-- Warper Ends Here (working area) -->

  </section>
  <!-- Content Block Ends Here (right box)-->

  <?php $this->load->view('plantillas/footer'); ?>
  <script src="<?= base_url(); ?>static/js/custom-js/inicio_sistema.js"></script>

</body>

</html>