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
        <h1>Todos los requerimientos</h1>
                <p>Todos los pedidos de almacén.</p> <a href="<?= base_url(); ?>static/favicon.gif" class="btn btn-warning" style="display:none;">No</a>
      </div>

      <table id="tabla" class="display dt-responsive">
        <thead>
          <th>Folio</th>
          <th>Solicitante</th>
          <th>Fecha</th>
          <th>Estatus</th>
          <th>Ver detalles</th>
        </thead>
        <tbody></tbody>
      </table>
      <!-- Work Here -->

    </div>
    <!-- Warper Ends Here (working area) -->

  </section>
  <!-- Content Block Ends Here (right box)-->

  <!-- modal de detalles -->
  <div id="detalle_req" class="modal fade" role="dialog">
    <div class="modal-dialog modal-size">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4>Detalles del requerimiento</h4>
        </div>

        <div class="modal-body">
          <div class="row inputs">
            <div class="col col-md-4">
              <label for="obs">Folio: </label>
              <input type="text" id="id_req" name="id_req" hidden>
              <h4 id="folio"></h4>
            </div>

            <div class="col col-md-4">
              <label for="obs">Fecha: </label>
              <h4 id="fecha"></h4>
            </div>

            <div class="col col-md-4">
              <label for="obs">Estatus: </label>
              <h4 id="estatus"></h4>
            </div>
          </div>

          <div class="row inputs">
            <div class="col col-md-12">
              <label for="obs">Observaciones: </label>
              <h4 id="obs"></h4>
            </div>
          </div>

          <div class="row inputs">
            <h4>Productos: </h4>
            <table id="tabla_detalle" class="display dt-responsive">
              <thead>
                <th>Clave</th>
                <th>Descripción</th>
                <th>Cantidad</th>
              </thead>
              <tbody></tbody>
            </table>
          </div>

          <div class="row inputs">
            <div class="col col-md-12">
              <a id="btn-pdf" class="btn btn-info btn-lg btn-block" target="_blank" href="">Imprimir requerimiento</a>
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <button class="btn btn-danger" data-dismiss="modal"> Cerrar </button>
        </div>
      </div>
    </div>
  </div>

  <?php $this->load->view('plantillas/footer'); ?>
  <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/requerimiento_admin.js"></script>

</body>

</html>