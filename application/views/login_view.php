<!DOCTYPE html>
<html lang="es">
<head>
    <?php $this->load->view("plantillas/header"); ?>
</head>

<body>
    <main class="auth">
        <!-- Panel de marca (se oculta en parte en móvil) -->
        <section class="auth__brand" aria-hidden="true">
            <img class="auth__brand-logo" src="<?=base_url();?>static/images/logos/UAA-SECTUR-color.png" alt="">
            <div>
                <span class="auth__eyebrow">Unidad de Apoyo Administrativo</span>
                <h1>Sistema de requerimientos administrativos</h1>
                <p>Solicita insumos de almacén, crea requerimientos GEQ y FIPROTUR y da seguimiento a cada folio en un solo lugar.</p>
            </div>
        </section>

        <!-- Formulario (mismos campos, ids y acción) -->
        <section class="auth__panel">
            <div class="auth__card">
                <button type="button" onclick="secreto()" class="secreto" aria-label="Secretaría de Turismo">
                    <img class="img-login" src="<?=base_url();?>static/images/logos/UAA-SECTUR-color.png" alt="Secretaría de Turismo · Unidad de Apoyo Administrativo">
                </button>

                <h2>Iniciar sesión</h2>
                <p class="auth__lead">Usa tu correo institucional y tu contraseña.</p>

                <?php if ($this->session->flashdata('mensaje_success')) { ?>
                    <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('mensaje_success')) ?>
                        <a href="" class="close" data-dismiss="success" aria-label="close">&times;</a>
                    </div>
                <?php } ?>

                <?php if ($this->session->flashdata('mensaje')) { ?>
                    <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('mensaje')) ?>
                        <a href="" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    </div>
                <?php } ?>

                <form role="form" action="<?= base_url(); ?>login/iniciar_sesion" method="POST">
                    <label for="correo" class="sr-only">Correo</label>
                    <div class="form-group input-group">
                        <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                        <input id="correo" name="correo" type="email" class="form-control" placeholder="Correo" autocomplete="username" required>
                    </div>
                    <label for="contrasenia" class="sr-only">Contraseña</label>
                    <div class="form-group input-group">
                        <span class="input-group-addon"><i class="fa fa-key"></i></span>
                        <input id="contrasenia" name="contrasenia" type="password" class="form-control" placeholder="Contraseña" autocomplete="current-password" required>
                    </div>
                    <button type="submit" class="btn btn-purple login-btn">Iniciar sesión <i class="fa-solid fa-arrow-right"></i></button>
                </form>

                <p class="auth__foot">Made with &#10084; · Poder Ejecutivo del Estado de Querétaro</p>
                <div id="s" class="row" style="display: none;">
                    <img class="img-login" src="<?=base_url();?>static/secreto.gif" alt="">
                </div>
            </div>
        </section>
    </main>

    <?php $this->load->view('plantillas/footer'); ?>
    <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/login.js"></script>
</body>

</html>
