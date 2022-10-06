<!DOCTYPE html>

<head>
  <?php $this->load->view("plantillas/header"); ?>
</head>

<body>

  <!-- Preloader -->
  <?php $this->load->view("plantillas/loading"); ?>


  <!---- sideBar--------->
  <?php $this->load->view("plantillas/sideBar_admin"); ?>


  <!---- HeaderBar ------>
  <section class="content">
    <?php $this->load->view("plantillas/headerBar"); ?>


    <?php if ($this->session->flashdata('mensaje_success')) { ?>
      <div class="alert alert-success" role="alert"><?= $this->session->flashdata('mensaje_success') ?>
        <a href="#" class="close" data-dismiss="alert" class="close">&times;</a>
      </div>
    <?php } ?>

    <?php if ($this->session->flashdata('mensaje_error')) { ?>
      <div class="alert alert-danger" role="alert"><?= $this->session->flashdata('mensaje_error') ?></div>
    <?php } ?>
    <div class="warper container-fluid">

      <div class="page-header">
        <h1>Orden de compra</h1>
      </div>

      <div class="col col-md-12">

        <div class="col col-md-2">
          <input id="no_orden" name="no_orden" type="text" class="form-control" placeholder="NO. de orden">
        </div>

        <div class="col col-md-4">

          <button class="btn btn-danger">Cancelar</button>
          <button class="btn btn-success">Guardar</button>
        </div>

      </div>
      <!-- Work Here -->

      <div class="col col-md-12">

        <div class="row">


          <div class="col col-md-5">


            <h3>Productos agregados</h3>

            <table id="tabla-2">
              <thead>
                <tr>
                  <th>Clave</th>
                  <th>Cantidad a agregar</th>
                </tr>
              </thead>
              <tbody></tbody>

            </table>
          </div>

          <div class="col col-md-7">
            <h3>Busca los productos</h3>
            <table id="tabla">
              <thead>
                <tr>
                  <th>Clave</th>
                  <th>Descripcion</th>
                  <th>Saldo actual</th>
                  <th>Tipo</th>
                  <th>Agregar</th>
                </tr>
              </thead>
              <tbody></tbody>

            </table>
          </div>
        </div>

      </div>
    </div>
    <!-- Warper Ends Here (working area) -->

  </section>
  <!-- Content Block Ends Here (right box)-->

  <!-- modal para agregar el producto -->
  <div id="agregar" class="modal fade" role="dialog">
    <div class="modal-dialog">
      <form id="form_agregar" name="form_agregar" role="form">
        <div class="modal-content">
          <div class="modal-header">
            <h4>Agregar cantidad</h4>
          </div>

          <div class="modal-body">
            <div class="row inputs">
              <div class="col col-md-12">
                <h4>Clave del producto:</h4>
                <strong>
                  <h4 id="agregar_clave"></h4>
                </strong>
              </div>
            </div>

            <div class="row inputs">
              <div class="col col-md-4">
                <label for="agregar_cantidad">Cantidad:</label>
                <input type="text" class="form-control">
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button class="btn btn-danger" data-dismiss="modal"> Cancelar</button>
            <button id="btn_agregar" name="btn_agregar" class="btn btn-success" value="" onclick="agregar_producto()"> Aceptar </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <?php $this->load->view('plantillas/footer'); ?>
  <script type="text/javascript" src="<?= base_url(); ?>static/assets/js/custom-js/orden_compra.js"></script>

</body>

</html>