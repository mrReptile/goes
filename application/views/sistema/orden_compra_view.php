<!DOCTYPE html>

<head>
  <?php $this->load->view("plantillas/header"); ?>
</head>

<body>

  <!---- sideBar--------->
  <?php $this->load->view("plantillas/sideBar_sistema"); ?>


  <!---- HeaderBar ------>
  <section class="content">
    <?php $this->load->view("plantillas/headerBar"); ?>

    <div class="warper container-fluid">

      <div id="alert_error" class="alert alert-success" role="alert" style="display: none;">
        Se ha producido un error
      </div>


      <div class="page-header">
        <h1>Orden de compra</h1>
                <p>1) Escribe el número de orden. 2) Busca y agrega productos con su cantidad. 3) Guarda.</p>
      </div>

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

      <div class="col col-md-12">
        <form action="<?= base_url(); ?>sistema/Orden_compra/guardar_orden" method="post" role="form">
		<input id="token" name="token" class="form-control" value="<?= html_escape($_SESSION['token']) ?>" type="hidden">
          <div class="col col-md-2">
            <input id="num_orden" name="num_orden" type="text" class="form-control" placeholder="NO. de orden" required>
          </div>

          <div class="col col-md-4">
            <button class="btn btn-danger">Cancelar</button>
            <button type="submit" class="btn btn-success">Guardar</button>
          </div>
        </form>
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
                  <th>Descripción</th>
                  <th>Cantidad a agregar</th>
                  <th>Eliminar</th>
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
                  <th>Descripción</th>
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

      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">&times;</button>
          <h4>Agregar cantidad</h4>
        </div>

        <div class="modal-body">
          <div class="row inputs">
            <div class="col col-md-12">
              <h4>Clave del producto:</h4>
              <strong>
                <h4 id="clave"></h4>
              </strong>
            </div>
            <div class="col col-md-12">
              <h4>Descripción:</h4>
              <strong>
                <h4 id="desc"></h4>
              </strong>
            </div>
          </div>

          <div class="row inputs">
            <div class="col col-md-4">
              <label for="agregar_cantidad">Cantidad:</label>
              <input id="cantidad" name="cantidad" type="text" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-danger" data-dismiss="modal"> Cancelar</button>
          <button id="btn_agregar" name="btn_agregar" class="btn btn-success" value="" onclick="agregar_producto()"> Aceptar </button>
        </div>
      </div>

    </div>
  </div>

  <?php $this->load->view('plantillas/footer'); ?>
  <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/orden_compra_sistema.js"></script>

</body>

</html>