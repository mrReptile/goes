<!DOCTYPE html>

<head>
  <?php $this->load->view("plantillas/header"); ?>
</head>

<body>

  <!---- sideBar -------->
  <?php $this->load->view("plantillas/sideBar_admin"); ?>


  <!---- HeaderBar ------>
  <section class="content">
    <?php $this->load->view("plantillas/headerBar"); ?>



    <div class="warper container-fluid">

      <div class="page-header">
        <h1>Historial de ordenes</h1>
                <p>Órdenes de compra registradas.</p> <a href="<?= base_url(); ?>static/assets/favicon.gif" class="btn btn-warning" style="display: none;">No</a>
      </div>

      <!-- Work Here -->

      <table id="tabla" class="display dt-responsive">
        <thead>
        <tr>
            <th>Número</th>
            <th>No. de orden</th>
            <th>Fecha</th>
            <th>Ver</th>
            <th>Editar</th>
            <th>Eliminar</th>
        </tr>
        </thead>
        <tbody></tbody>
      </table>

    </div>
    <!-- Warper Ends Here (working area) -->

  </section>
  <!-- Content Block Ends Here (right box)-->

  <!-- modal para visualizar los detalles -->
  <div id="detalle_orden" class="modal fade" role="dialog">
    <div class="modal-dialog modal-size">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4>Orden</h4><input type="hidden" id="id_producto" name="id_producto" hidden>
            <?php if ($this->session->flashdata('mensaje_error_modal')) { ?>
              <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('mensaje_error')) ?></div>
            <?php } ?>
          </div>

          <div class="modal-body">

            <p>Detalles de la orden de compra</p>
            <div class="row inputs">
              <div class="col col-md-6">
                <label> Número de orden: </label>
                <h4 id="num_modal"></h4>
              </div>
              <div class="col col-md-6">
                <label> Fecha de creación: </label>
                <h4 id="fecha_modal"></h4>
              </div>
            </div>

            <div class="row inputs">
                <table id="tabla_modal" class="display dt-responsive">
                    <thead>
                        <tr>
                            <th>Clave</th>
                            <th>Descripción</th>
                            <th>Cantidad</th>
                        </tr>
                    </thead>
                </table>
            </div>

          </div>

          <div class="modal-footer">
            <button class="btn btn-danger" data-dismiss="modal"><i class="fa fa-x"></i> Cerrar </button>
          </div>
        </div>
    </div>

  </div>

  <?php $this->load->view('plantillas/footer'); ?>
  <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/ordenes_compra.js?v=2"></script>

</body>

</html>