<!DOCTYPE html>
<html lang="es">

<head>
  <?php $this->load->view("plantillas/header"); ?>
</head>

<body>

  <!---- sideBar--------->
  <?php $this->load->view("plantillas/sideBar"); ?>
  <!---- end sideBar ---->

  <!---- HeaderBar ------>
  <section class="content">
    <?php $this->load->view("plantillas/headerBar"); ?>;
    <!-- end HeaderBar -->


    <div class="warper container-fluid">

      <div class="page-header">
        <h1>Inventario</h1>
      </div>

      <table id="tabla">
        <thead>
        <tr>
          <th>clave</th>
          <th>Descripcion</th>
          <th>Saldo actual</th>
          <th>Activo</th>
        </tr>
        </thead>
        <tbody></tbody>

      </table>


    </div>
    <!-- Warper Ends Here (working area) -->

  </section>
  <!-- Content Block Ends Here (right box)-->


  <?php $this->load->view('plantillas/footer.php'); ?>
  <script type="text/javascript" src="<?=base_url();?>static/assets/js/custom-js/inventario.js"></script>

</body>

</html>