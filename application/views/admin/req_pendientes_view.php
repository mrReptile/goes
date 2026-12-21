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

    <?php if ($this->session->flashdata('mensaje_success')) { ?>
        <div class="alert alert-success" role="alert"><?= html_escape($this->session->flashdata('mensaje_success')) ?>
          <a href="" class="close" data-dismiss="alert" class="close">&times;</a>
        </div>
      <?php } ?>

      <?php if ($this->session->flashdata('mensaje_error')) { ?>
        <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('mensaje_error')) ?>
          <a href="" class="close" data-dismiss="alert" class="close">&times;</a>
        </div>
      <?php } ?>


    <div class="warper container-fluid">

      <div class="page-header">
        <h1>Requerimientos pendientes</h1>
                <p>Pedidos de almacén por autorizar. Ajusta cantidades si hace falta antes de autorizar.</p> <a href="<?= base_url(); ?>static/favicon.gif" class="btn btn-warning" style="display:none;">No</a>
      </div>

      <table id="tabla" class="display dt-responsive">
        <thead>
          <th>Folio</th>
          <th>Solicitante</th>
          <th>Fecha</th>
          <th>Estatus</th>
          <th>Previsualización</th>
          <th>Autorizar</th>
        </thead>
        <tbody></tbody>
      </table>
      <!-- Work Here -->

    </div>
    <!-- Warper Ends Here (working area) -->

  </section>
  <!-- Content Block Ends Here (right box)-->

  <!-- modal de editar -->
  <div id="editar_req" class="modal fade" role="dialog">
    <div class="modal-dialog modal-size">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4>Editar</h4>
        </div>

        <div class="modal-body">
          <div class="row inputs">
            <div class="col col-md-2">
              <label for="obs">Folio: </label>
              <input type="text" id="id_req" name="id_req" hidden>
              <h4 id="editar_folio"></h4>
            </div>

            <div class="col col-md-6">
              <label for="obs">Solicitante: </label>
              <h4 id="editar_nombre"></h4>
            </div>

            <div class="col col-md-4">
              <label for="obs">Fecha: </label>
              <h4 id="editar_fecha"></h4>
            </div>
          </div>

          <div class="row inputs">
            <h4>Productos: </h4>
            <table id="tabla_editar" class="display dt-responsive">
              <thead>
                <th>Clave</th>
                <th>Descripción</th>
                <th>Existencia</th>
                <th>Requerido</th>
                <th>Actualizar</th>
              </thead>
              <tbody></tbody>
            </table>
          </div>

        </div>
        <div class="modal-footer">
          <button class="btn btn-danger" data-dismiss="modal"> Cerrar </button>        </div>
      </div>
    </div>
  </div>

  <?php $this->load->view('plantillas/footer'); ?>
  <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/req_pendientes.js?v=3"></script>

</body>

</html>