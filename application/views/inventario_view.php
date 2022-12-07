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

      <div class="page-header">
        <h1>Inventario (Papelería, café, limpieza, consumibles)</h1>
      </div>

      <?php if ($this->session->flashdata('mensaje_success')) { ?>
        <div class="alert alert-success" role="alert"><?= $this->session->flashdata('mensaje_success') ?>
          <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
        </div>
      <?php } ?>

      <?php if ($this->session->flashdata('mensaje_error')) { ?>
        <div class="alert alert-danger" role="alert"><?= $this->session->flashdata('mensaje_error') ?>
          <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
        </div>
      <?php } ?>

      <table id="tabla" class="display dt-responsive">
        <thead>
          <tr>
            <th>Clave</th>
            <th>Descripción</th>
            <th>
              <select id="filtro" class="form-control filtro" onchange="cargar_datos_filtro(this.value)">
                <option value="" default>Categoría (Todos)</option>
              </select>
            </th>
            <th>Agregar</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>

    </div>
    <!-- Warper Ends Here (working area) -->

  </section>
  <!-- Content Block Ends Here (right box)-->

  <!-- modal para agregar el producto -->
  <div id="agregar" class="modal fade" role="dialog">
    <div class="modal-dialog">
      <form action="#" onsubmit="agregar_producto();" method="post">
        <div class="modal-content">
          <div class="modal-header border-0">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4>Agregar a requerimiento</h4>
          </div>

          <div class="modal-body">
            <div class="row inputs">
              <div class="col col-md-12">
                <h4>Clave del producto:</h4>
                <strong>
                  <h4 id="clave"></h4>
                </strong>
              </div>
              <hr class="gradient">
              <div class="col col-md-12">
                <h4>Descripción:</h4>
                <strong>
                  <h4 id="desc"></h4>
                </strong>
              </div>
              <hr>
              <div class="col col-md-12">
                <h4>Tipo de unidad:</h4>
                <strong>
                  <h4 id="tipo_unidad"></h4>
                </strong>
              </div>
            </div>

            <div class="row inputs">
              <div class="col col-md-4">
                <label for="agregar_cantidad">Cantidad:</label>
                <input id="cantidad" name="cantidad" type="text" class="form-control" min=1 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required>
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button class="btn btn-danger" data-dismiss="modal"> Cancelar</button>
            <button id="btn_agregar" name="btn_agregar" type="submit" class="btn btn-success" value="" onclick="agregar_producto()"> Aceptar </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <?php $this->load->view('plantillas/footer'); ?>
  <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/inventario.js"></script>

</body>

</html>