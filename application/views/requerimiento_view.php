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
        <h1>Requerimiento</h1>
                <p>Revisa los productos agregados. Puedes quitar alguno o enviar el requerimiento con observaciones.</p>
      </div>

      <!-- Work Here -->
      <div class="container req-container">

        <div class="col col-md-12">
          <h3>Productos agregados</h3>

          <table id="tabla" class="display dt-responsive">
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
        <button id="btn_cancelar" name="btn_cancelar" class="btn btn-danger" onclick="eliminar_requerimiento()">Eliminar todo</button>
        <button id="btn_guardar" name="btn_guardar" class="btn btn-success" data-toggle="modal" data-target="#guardar">Enviar</button>
      </div>

    </div>
    <!-- Warper Ends Here (working area) -->

  </section>
  <!-- Content Block Ends Here (right box)-->

  <!-- modal para guardar -->
  <div id="guardar" class="modal fade" role="dialog">
    <div class="modal-dialog modal-size">
      <form id="form_guardar" name="form_guardar" action="<?= base_url(); ?>requerimiento/guardar" method="post" role="form">
	  <input id="token" name="token" class="form-control" value="<?= html_escape($_SESSION['token']) ?>" type="hidden">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">&times;</button>
            <h4>Guardar requerimiento</h4>
          </div>

          <div class="modal-body">
            <div class="row inputs">
              <div class="col col-md-12">
                <label for="obs">Obeservaciones (opcional): </label>
                <textarea id="obs" name="obs" class="form-control modal-text" maxlength="255"></textarea>
              </div>
            </div>

          </div>

          <div class="modal-footer">
            <button class="btn btn-danger" data-dismiss="modal"> Cancelar </button>
            <button class="btn btn-success" type="submit"> Aceptar y enviar </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <?php $this->load->view('plantillas/footer'); ?>
  <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/requerimiento.js"></script>

</body>

</html>