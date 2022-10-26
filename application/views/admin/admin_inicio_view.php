<!DOCTYPE html>

<head>
  <?php $this->load->view("plantillas/header"); ?>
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
        <h1>Inicio pero de admin</h1> <a href="<?= base_url(); ?>static/favicon.gif" class="btn btn-warning" style="display:none;">No</a>
      </div>

      <!-- Work Here -->

    </div>
    <!-- Warper Ends Here (working area) -->

  </section>
  <!-- Content Block Ends Here (right box)-->

  <?php $this->load->view('plantillas/footer'); ?>

</body>

</html>