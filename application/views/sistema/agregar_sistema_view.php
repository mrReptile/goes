<!DOCTYPE html>

<head>
  <?php $this->load->view('plantillas/header'); ?>
</head>

<body>

  <!---- sideBar--------->
  <?php $this->load->view("plantillas/sideBar_sistema"); ?>

  <section class="content">

    <?php $this->load->view('plantillas/headerBar'); ?>

    <!-- inicio de area de trabajo -->
    <div class="warper container-fluid">

      <div class="page-header">
        <h3>Registro de nuevo usuario</h3>
      </div>

      <!-- mensaje para cuando se ha realizado una operacion de forma correcta -->
      <?php if ($this->session->flashdata('mensaje_alta_correcto')) { ?>
        <div class="alert alert-success" role="alert"><?= $this->session->flashdata('mensaje_alta_correcto') ?></div>
      <?php } ?>

      <!-- mensaje de error para cualquier fallo en formulario -->
      <?php if ($this->session->flashdata('mensaje_alta_error')) { ?>
        <div class="alert alert-danger" role="alert"><?= $this->session->flashdata('mensaje_alta_error') ?></div>
      <?php } ?>

      <!-- panel de registro de usuarios -->
      <div class="container">
        <div class="row">

          <div class="col-md-12">
            <div class="panel panel-default">
              <div class="panel-heading">
                Registro
              </div>
              <form class="form-horizontal" role="form" action="<?= base_url(); ?>sistema/Agregar_sistema/alta_usuario" method="post" enctype="multipart/form-data">
				        <input id="token" name="token" class="form-control" value="<?= $_SESSION['token']; ?>" type="hidden">
                <div class="panel-body">

                  <!-- div para mostrar la imagen de perfil que se sube -->
                  <!-- la actualizacion del image source es mediante un js de esta forma el usuario tiene una vista previa de como queda la imagen -->
                  <div class="form-group">
                    <label class="col-sm-5 control-label"></label>
                    <div class="col-sm-6">
                      <div class="div-pfp">
                        <img id="pfp" class="img-pfp" src="<?= base_url(); ?>static/images/empleados/no-foto.jpg" onerror="if (this.src != 'error.jpg') this.src = '<?= base_url(); ?>static/assets/images/empleados/no-foto.jpg';" class="img-circle" alt="...">

                        <label for="image_pfp">
                          <i class="fa fa-edit i-pfp"></i>
                        </label>
                        <input id="image_pfp" name="image_pfp" type="file" style="display: none;" onchange="cargar_imagen()" />

                        <!-- Este input es que contiene el nombre del archivo, de aqui se envia al controller -->
                        <input id="image_name" name="image_name" type="text" hidden>
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-2 control-label">No. de empleado: </label>
                    <div class="col-sm-2">
                      <input id="no_empleado" name="no_empleado" type="text" class="form-control" placeholder="" required>
                    </div>
                    <label class="col-sm-5 control-label">Nivel de usuario: </label>
                    <div class="col-sm-2">
                      <select name="nivel_usuario" id="nivel_usuario" class="form-control">
                        <option value="1">Administrador</option>
                        <option value="2" selected>Usuario</option>
                        <option value="3">Administrador de sistema</option>
                      </select>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-2 control-label">Dirección: </label>
                    <div class="col-sm-4">
                      <select name="direccion" id="direccion" class="form-control"></select>
                    </div>
                    <label class="col-sm-3 control-label">Jefe de área: </label>
                    <div class="col-sm-2">
                      <select name="area_usuario" id="area_usuario" class="form-control">
                        <option value="8" selected>empleado</option>
                      </select>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-2 control-label">Departamento: </label>
                    <div class="col-sm-4">
                      <select name="depto" id="depto" class="form-control"></select>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-2 control-label">Nombre: </label>
                    <div class="col-sm-4">
                      <input id="nombre" name="nombre" type="text" class="form-control" placeholder="" style="text-transform:uppercase"  required>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-2 control-label">Apellido Paterno: </label>
                    <div class="col-sm-4">
                      <input id="apaterno" name="apaterno" type="text" class="form-control" style="text-transform:uppercase"  placeholder="" required>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-2 control-label">Apellido Materno: </label>
                    <div class="col-sm-4">
                      <input id="amaterno" name="amaterno" type="text" class="form-control" style="text-transform:uppercase"  placeholder="" required>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-2 control-label">Puesto: </label>
                    <div class="col-sm-3">
                      <input id="puesto" name="puesto" type="text" class="form-control" placeholder="" required oninput="this.value = this.value.toUpperCase()">
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-2 control-label">Plaza: </label>
                    <div class="col-sm-3">
                      <input id="plaza" name="plaza" type="text" class="form-control" placeholder="" required oninput="this.value = this.value.toUpperCase()">
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-2 control-label">Correo Eléctronico: </label>
                    <div class="col-sm-4">
                      <input id="correo" name="correo" type="email" class="form-control" placeholder="" required>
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
    <!-- fin de area de trabajo -->

  </section>

  <?php $this->load->view('plantillas/footer'); ?>

  <!-- se carga el js personalizado -->
  <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/alta_usuario.js"></script>

</body>

</html>