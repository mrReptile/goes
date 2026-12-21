<!DOCTYPE html>
<html lang="es">

<head>
  <?php $this->load->view("plantillas/header"); ?>
</head>

<body>

  <!---- sideBar--------->
  <?php $this->load->view("plantillas/sideBar_admin"); ?>
  <!---- end sideBar ---->

  <!---- HeaderBar ------>
  <section class="content">
    <?php $this->load->view("plantillas/headerBar"); ?>
    <!-- end HeaderBar -->


    <div class="warper container-fluid">

      <div class="page-header">
        <h1>Inventario</h1>
                <p>Productos activos del almacén. Edita datos y existencias o da de baja.</p>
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

      <table id="tabla" class="display dt-responsive">
        <thead>
          <tr>
            <th>Clave</th>
            <th>Descripcion</th>
            <th>Saldo actual</th>
            <th>Categoría</th>
            <th>Tipo</th>
            <th>Activo</th>
            <th>Editar</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>


    </div>
    <!-- Warper Ends Here (working area) -->

  </section>
  <!-- Content Block Ends Here (right box)-->

  <div id="editar" class="modal fade" role="dialog">
    <div class="modal-dialog modal-size">
      <form id="form" name="form" role="form" action="<?= base_url(); ?>admin/inventario_admin/modificar_producto" method="post">
		<input id="token" name="token" class="form-control" value="<?= html_escape($_SESSION['token']) ?>" type="hidden">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4>Editar producto</h4><input type="hidden" id="id_producto" name="id_producto" hidden>
            <?php if ($this->session->flashdata('mensaje_error_modal')) { ?>
              <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('mensaje_error')) ?></div>
            <?php } ?>
          </div>

          <div class="modal-body">

            <p>Datos del producto</p>
            <div class="row inputs">
              <div class="col col-md-6">
                <label> Clave: </label>
                <input id="clave_modal" name="clave_modal" type="text" class="form-control" required pattern="\S(.*\S)?">
              </div>
              <div class="col col-md-6">
                <label> Categoria: </label>
                <select id="categoria_modal" name="categoria_modal" type="text" class="form-control" required>
                </select>
              </div>
            </div>

            <div class="row inputs">
              <div class="col col-md-12">
                <label>Descripción:</label>
                <textarea id="desc_modal" name="desc_modal" type="text" class="form-control modal-text" style="white-space: pre-line;" maxlength="255" required></textarea>
              </div>
            </div>

            <div class="row inputs">
              <div class="col col-md-6">
                <label>Tipo de unidad:</label>
                <select id="unidad_modal" name="unidad_modal" type="text" class="form-control" required>
                  <option></option>
                  <option value="PAQUETE">PAQUETE</option>
                  <option value="CAJA">CAJA</option>
                  <option value="PIEZA">PIEZA</option>
                  <option value="HOJA">HOJA</option>
                  <option value="JUEGO">JUEGO</option>
                  <option value="BOLSA">BOLSA</option>
                  <option value="BOTE">BOTE</option>
                </select>
              </div>
              <div class="col col-md-2">
                <label>Saldo actual:</label>
                <input id="saldo_modal" name="saldo_modal" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" class="form-control" required>
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button class="btn btn-danger" data-dismiss="modal"><i class="fa fa-x"></i> Cancelar</button>
            <button id="btn" name="btn" class="btn btn-success" value=""><i class="fa fa-check"></i> Guardar </button>
          </div>
        </div>
      </form>
    </div>

  </div>

    <!-- modal para cuando se quiere dar de baja un producto -->
    <div id="baja" class="modal fade" role="dialog">
        <div class="modal-dialog modal-size">
            <form id="form_baja" name="form_baja" action="<?= base_url(); ?>/admin/inventario_admin/baja_producto" method="post" role="form">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">&times;</button>
                        <h4>¡Atención!</h4>
                    </div>

                    <div class="modal-body">
                        <h3>¿Esta seguro que quiere dar de BAJA este producto?</h3>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal"> Cancelar</button>
                        <button id="btn_baja" name="btn_baja" class="btn btn-success" value=""> Aceptar </button>
                    </div>
                </div>
            </form>
        </div>
    </div>


  <?php $this->load->view('plantillas/footer'); ?>

  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
  <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/inventario_admin.js"></script>

</body>

</html>