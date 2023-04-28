<!DOCTYPE html>

<head>
    <?php $this->load->view("plantillas/header"); ?>
</head>

<body>

    <div class="container login">
        <div class="row">
            <button type="button" onclick="secreto()" class="secreto">
                <img class="img-login" src="<?=base_url();?>static/images/logos/q-no-back.png" alt="">
            </button>
        </div>

        <div class="row">
            <div class="col-lg-4 col-lg-offset-4">
                <hr>
                <?php if ($this->session->flashdata('mensaje_info')) { ?>
                    <div class="alert alert-danger" role="alert">Debe cambiar su contrseña por una nueva.
                    </div>
                <?php } ?>
                
                <form role="form" action="<?= base_url(); ?>login/nuevo_password" method="POST">
					<input id="token" name="token" class="form-control" value="<?= $_SESSION['token']; ?>" type="hidden">
                    <div class="form-group input-group">
                        <span class="input-group-addon"><i class="fa fa-key"></i></span>
                        <input id="password" name="password" type="password" class="form-control" placeholder="Confirma la contraseña">
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-purple login-btn">Cambiar contraseña</button>
                </form>
            </div>
        </div>
        <hr>
        <div id="s" class="row" style="display: none;">
            <img class="img-login" src="<?=base_url();?>static/secreto.gif" alt="">
        </div>
    </div>

    <?php $this->load->view('plantillas/footer'); ?>
    <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/login.js"></script>

</body>

</html>