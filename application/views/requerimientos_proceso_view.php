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
    <?php $this->load->view("plantillas/headerBar"); ?>
    <!-- end HeaderBar -->


    <div class="warper container-fluid">

      <?php if ($this->session->flashdata('mensaje_success')) { ?>
        <div class="alert alert-success" role="alert"><?= html_escape($this->session->flashdata('mensaje_success')) ?>
          <a href="" class="close" data-dismiss="alert" aria-label="close">&times;</a>
        </div>
      <?php } ?>

      <?php if ($this->session->flashdata('mensaje_error')) { ?>
        <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('mensaje_error')) ?>
          <a href="" class="close" data-dismiss="alert" aria-label="close">&times;</a>
        </div>
      <?php } ?>

      <div class="page-header">
        <h1>Mis requerimientos</h1>
                <p>Pedidos de almacén que has enviado y su estatus.</p>
      </div>

      <!-- Work Here -->
      <div class="container proceso-container">

        <div class="col col-md-12" >

          <table id="tabla" class="display dt-responsive">
            <thead>
              <tr>
                <th>Folio</th>
                <th>Obeservaciones</th>
                <th>Fecha</th>
                <th>Estatus</th>
                <th>Ver detalle</th>
              </tr>
            </thead>
            <tbody></tbody>

          </table>
        </div>

      </div>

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
                <h4 id="folio"></h4>
              </div>

              <div class="col col-md-4">
                <label for="obs">Fecha de pedido: </label>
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
              <table id="tabla_detalle">
                <thead>
                  <th>Clave</th>
                  <th>Descripción</th>
                  <th>Cantidad</th>
                </thead>
                <tbody></tbody>
              </table>
            </div>

          </div>

          <div class="modal-footer">
            <button class="btn btn-danger" data-dismiss="modal"> Cerrar </button>
          </div>
        </div>
    </div>
  </div>

  <?php $this->load->view('plantillas/footer'); ?>
  <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/requerimiento_proceso.js"></script>

</body>

</html>