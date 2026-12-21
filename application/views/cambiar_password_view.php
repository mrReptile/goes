<!DOCTYPE html>
<html lang="es">
<head>
    <?php $this->load->view("plantillas/header"); ?>
</head>

<body>
    <main class="auth">
        <section class="auth__brand" aria-hidden="true">
            <img class="auth__brand-logo" src="<?=base_url();?>static/images/logos/UAA-SECTUR-color.png" alt="">
            <div>
                <span class="auth__eyebrow">Primer ingreso</span>
                <h1>Crea tu nueva contraseña</h1>
                <p>Por seguridad, la contraseña inicial debe cambiarse antes de continuar.</p>
            </div>
        </section>

        <section class="auth__panel">
            <div class="auth__card">
                <button type="button" onclick="secreto()" class="secreto" aria-label="Querétaro">
                    <img class="img-login" src="<?=base_url();?>static/images/logos/q-no-back.png" alt="Querétaro">
                </button>

                <h2>Cambiar contraseña</h2>
                <p class="auth__lead">Mínimo 8 caracteres. Escríbela dos veces para confirmarla.</p>

                <?php if ($this->session->flashdata('mensaje_info')) { ?>
                    <div class="alert alert-info" role="alert">Debe cambiar su contraseña por una nueva (mínimo 8 caracteres).</div>
                <?php } ?>
                <?php if ($this->session->flashdata('mensaje')) { ?>
                    <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('mensaje')) ?></div>
                <?php } ?>

                <form role="form" action="<?= base_url(); ?>login/nuevo_password" method="POST">
					<input id="token" name="token" class="form-control" value="<?= html_escape($_SESSION['token']) ?>" type="hidden">
                    <label for="password" class="sr-only">Nueva contraseña</label>
                    <div class="form-group input-group">
                        <span class="input-group-addon"><i class="fa fa-key"></i></span>
                        <input id="password" name="password" type="password" class="form-control" placeholder="Nueva contraseña" minlength="8" maxlength="72" autocomplete="new-password" required>
                    </div>
                    <label for="password_confirmar" class="sr-only">Confirma la contraseña</label>
                    <div class="form-group input-group">
                        <span class="input-group-addon"><i class="fa fa-key"></i></span>
                        <input id="password_confirmar" name="password_confirmar" type="password" class="form-control" placeholder="Confirma la contraseña" minlength="8" maxlength="72" autocomplete="new-password" required>
                    </div>
                    <button type="submit" class="btn btn-purple login-btn">Cambiar contraseña</button>
                </form>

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
