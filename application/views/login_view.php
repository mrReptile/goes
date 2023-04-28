<!DOCTYPE html>

<head>
    <?php $this->load->view("plantillas/header"); ?>
</head>

<body>
    <div class="container login">
        <div class="row">
            <button type="button" onclick="secreto()" class="secreto">
                <img class="img-login" src="<?=base_url();?>static/images/logos/UAA-SECTUR-color.png" alt="">
            </button>
        </div>

        <div class="row">
            <div class="col-lg-4 col-lg-offset-4">
                <hr>
		
		        <?php if ($this->session->flashdata('mensaje_success')) { ?>
                    <div class="alert alert-danger" role="alert"><?= $this->session->flashdata('mensaje_success') ?>
                        <a href="" class="close" data-dismiss="success" aria-label="close">&times;</a>
                    </div>
                <?php } ?>


                <?php if ($this->session->flashdata('mensaje')) { ?>
                    <div class="alert alert-danger" role="alert"><?= $this->session->flashdata('mensaje') ?>
                        <a href="" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    </div>
                <?php } ?>
                
                <form role="form" action="<?= base_url(); ?>login/iniciar_sesion" method="POST">
                    <div class="form-group input-group">
                        <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                        <input id="correo" name="correo" type="email" class="form-control" placeholder="Correo">
                    </div>
                    <div class="form-group input-group">
                        <span class="input-group-addon"><i class="fa fa-key"></i></span>
                        <input id="contrasenia" name="contrasenia" type="password" class="form-control" placeholder="Contraseña">
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-purple login-btn">Iniciar sesión</button>
                </form>
            </div>
        </div>
        <hr>
        Made with &#10084;
        <div id="s" class="row" style="display: none;">
            <img class="img-login" src="<?=base_url();?>static/secreto.gif" alt="">
        </div>
    </div>

    <?php $this->load->view('plantillas/footer'); ?>
    <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/login.js"></script>
</body>

</html>