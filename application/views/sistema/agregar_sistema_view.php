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
        <p>Los campos con * son obligatorios. Al primer ingreso el usuario deberá cambiar su contraseña.</p>
      </div>

      <!-- mensaje para cuando se ha realizado una operacion de forma correcta -->
      <?php if ($this->session->flashdata('mensaje_alta_correcto')) { ?>
        <div class="alert alert-success" role="alert"><?= html_escape($this->session->flashdata('mensaje_alta_correcto')) ?></div>
      <?php } ?>

      <!-- mensaje de error para cualquier fallo en formulario -->
      <?php if ($this->session->flashdata('mensaje_alta_error')) { ?>
        <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('mensaje_alta_error')) ?></div>
      <?php } ?>

      <!-- panel de registro de usuarios -->
      <div class="form-agregar">
        <div class="panel panel-default">
          <div class="panel-heading">
            Registro
          </div>
          <form role="form" action="<?= base_url(); ?>sistema/Agregar_sistema/alta_usuario" method="post" enctype="multipart/form-data">
            <input id="token" name="token" class="form-control" value="<?= html_escape($_SESSION['token']) ?>" type="hidden">
            <div class="panel-body">
              <div class="form-grid">

                <!-- Foto: misma lógica (cargar_imagen) -->
                <div class="field w-3" style="text-align:center">
                  <div class="div-pfp">
                    <img id="pfp" class="img-pfp" src="<?= base_url(); ?>static/images/empleados/no-foto.jpg" onerror="if (this.src != 'error.jpg') this.src = '<?= base_url(); ?>static/assets/images/empleados/no-foto.jpg';" class="img-circle" alt="Foto del empleado">
                    <label for="image_pfp" title="Cambiar foto">
                      <i class="fa fa-camera i-pfp"></i>
                    </label>
                    <input id="image_pfp" name="image_pfp" type="file" style="display: none;" onchange="cargar_imagen()" />
                    <input id="image_name" name="image_name" type="text" hidden>
                  </div>
                  <span class="form-hint">Foto (opcional)</span>
                </div>

                <div class="field w-9">
                  <div class="form-grid">
                    <div class="form-section-title">Cuenta</div>
                    <div class="field w-4">
                      <label for="no_empleado">No. de empleado:<span class="required-mark">*</span></label>
                      <input id="no_empleado" name="no_empleado" type="text" class="form-control" placeholder="" required>
                    </div>
                    <div class="field w-4">
                      <label for="nivel_usuario">Nivel de usuario: </label>
                      <select name="nivel_usuario" id="nivel_usuario" class="form-control">
                        <option value="1">Administrador</option>
                        <option value="2" selected>Usuario</option>
                        <option value="3">Administrador de sistema</option>
                      </select>
                    </div>
                    <div class="field w-4">
                      <label for="area_usuario">Jefe de área: </label>
                      <select name="area_usuario" id="area_usuario" class="form-control">
                        <option value="8" selected>empleado</option>
                      </select>
                    </div>
                    <div class="field">
                      <label for="correo">Correo electrónico:<span class="required-mark">*</span></label>
                      <input id="correo" name="correo" type="email" class="form-control" placeholder="nombre@queretaro.gob.mx" required>
                    </div>
                  </div>
                </div>

                <div class="form-section-title">Adscripción</div>
                <div class="field w-6">
                  <label for="direccion">Dirección: </label>
                  <select name="direccion" id="direccion" class="form-control"></select>
                </div>
                <div class="field w-6">
                  <label for="depto">Departamento: </label>
                  <select name="depto" id="depto" class="form-control"></select>
                </div>

                <div class="form-section-title">Datos personales</div>
                <div class="field w-4">
                  <label for="nombre">Nombre:<span class="required-mark">*</span></label>
                  <input id="nombre" name="nombre" type="text" class="form-control" placeholder="" style="text-transform:uppercase"  required>
                </div>
                <div class="field w-4">
                  <label for="apaterno">Apellido paterno:<span class="required-mark">*</span></label>
                  <input id="apaterno" name="apaterno" type="text" class="form-control" style="text-transform:uppercase"  placeholder="" required>
                </div>
                <div class="field w-4">
                  <label for="amaterno">Apellido materno:<span class="required-mark">*</span></label>
                  <input id="amaterno" name="amaterno" type="text" class="form-control" style="text-transform:uppercase"  placeholder="" required>
                </div>
                <div class="field w-6">
                  <label for="puesto">Puesto:<span class="required-mark">*</span></label>
                  <input id="puesto" name="puesto" type="text" class="form-control" placeholder="" required oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="field w-6">
                  <label for="plaza">Plaza:<span class="required-mark">*</span></label>
                  <input id="plaza" name="plaza" type="text" class="form-control" placeholder="" required oninput="this.value = this.value.toUpperCase()">
                </div>
              </div>
            </div>

            <div class="panel-footer">
              <div class="form-actions">
                <button type="submit" class="btn btn-success btn-lg"><i class="fas fa-check"></i> Guardar</button>
              </div>
            </div>
          </form>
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