<!DOCTYPE html>

<head>
  <?php $this->load->view('plantillas/header'); ?>
</head>

<body>

  <!---- sideBar--------->
  <?php $this->load->view("plantillas/sideBar_sistema"); ?>

  <section class="content">

    <?php $this->load->view('plantillas/headerBar'); ?>


    <div class="warper container-fluid">

      <div class="page-header">
        <h3>Registro de nuevo usuario</h3>
      </div>
      <!-- mover estilos al css -->
      <div class="container">
        <div class="row">

          <div class="col-md-12">
            <div class="panel panel-default">
              <div class="panel-heading">
                Registro
              </div>
              <form class="form-horizontal" role="form" action="<?= base_url(); ?>sistema/Usuarios_sistema/alta_usuario" method="post" enctype="multipart/form-data">

                <div class="panel-body">

                  <div class="form-group">
                    <label class="col-sm-2 control-label"></label>
                    <div class="col-sm-6">
                      <div class="div-pfp">
                        <img class="img-pfp" src="<?= base_url(); ?>static/assets/images/empleados/no-foto.jpg" onerror="if (this.src != 'error.jpg') this.src = '<?= base_url(); ?>static/assets/images/empleados/no-foto.jpg';" class="img-circle" alt="...">

                        <label for="image_pfp">
                          <i class="fa fa-edit i-pfp"></i>
                        </label>
                        <input id="image_pfp" name="image_pfp" type="file" style="display: none;" />

                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-2 control-label">No. de empleado: </label>
                    <div class="col-sm-2">
                      <input type="text" class="form-control" placeholder="">
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-2 control-label">Nombre: </label>
                    <div class="col-sm-4">
                      <input type="text" class="form-control" placeholder="">
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-2 control-label">Apellido Paterno: </label>
                    <div class="col-sm-4">
                      <input type="text" class="form-control" placeholder="">
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-2 control-label">Apellido Materno: </label>
                    <div class="col-sm-4">
                      <input type="text" class="form-control" placeholder="">
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-2 control-label">Puesto: </label>
                    <div class="col-sm-3">
                      <input type="text" class="form-control" placeholder="">
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-2 control-label">Plaza: </label>
                    <div class="col-sm-3">
                      <input type="text" class="form-control" placeholder="">
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-2 control-label">Correo Eléctronico: </label>
                    <div class="col-sm-4">
                      <input type="mail" class="form-control" placeholder="">
                    </div>
                  </div>

                </div>

                <div class="panel-footer">
                  <div class="form-group">
                    <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Guardar</button>
                  </div>
                </div>
              </form>
            </div>
          </div>

        </div>
      </div>
    </div>
    <!-- Warper Ends Here (working area) -->

  </section>
  <!-- Content Block Ends Here (right box)-->

  <?php $this->load->view('plantillas/footer'); ?>

</body>

</html>