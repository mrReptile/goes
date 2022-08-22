<!DOCTYPE html>

<head>
    <?php $this->load->view("plantillas/header"); ?>
</head>

<body>

    <div class="container login">
        <div class="row">
            <div class="col-lg-4 col-lg-offset-4">
                <h3 class="text-center">Inicio de sesión</h3>
                <hr>
                <form role="form">
                    <div class="form-group input-group">
                        <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                        <input type="email" class="form-control" placeholder="Correo o usuario">
                    </div>
                    <div class="form-group input-group">
                        <span class="input-group-addon"><i class="fa fa-key"></i></span>
                        <input type="text" class="form-control" placeholder="Contraseña">
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-purple login-btn">Iniciar sesión</button>
                </form>
            </div>
        </div>
    </div>

    <!----- JS de la pagina------->
    <?php $this->load->view('plantillas/footer.php'); ?>

</body>

</html>