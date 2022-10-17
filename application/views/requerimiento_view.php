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
        <h1>Requerimiento</h1>
      </div>

      <!-- Work Here -->
      <div class="container">

        <div class="col col-md-12">
          <h3>Productos agregados</h3>

          <table id="tabla">
            <thead>
              <tr>
                <th>Clave</th>
                <th>Descripción</th>
                <th>Cantidad</th>
                <th>Eliminar</th>
              </tr>
            </thead>
            <tbody></tbody>

          </table>
        </div>

      </div>

      <hr class="gradient">
      <div class="req-btns">
        <button class="btn btn-danger">Eliminar todo</button>
        <button class="btn btn-success">Guardar</button>
      </div>

    </div>
    <!-- Warper Ends Here (working area) -->

  </section>
  <!-- Content Block Ends Here (right box)-->


  <?php $this->load->view('plantillas/footer'); ?>
  <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/requerimiento.js"></script>

</body>

</html>