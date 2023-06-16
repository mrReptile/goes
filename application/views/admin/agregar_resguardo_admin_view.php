<!DOCTYPE html>
<html>
<head>
    <?php $this->load->view('plantillas/header'); ?>
</head>
<body>
    <?php $this->load->view('plantillas/sideBar_admin'); ?>

    <section class="content">
        <?php $this->load->view('plantillas/headerBar'); ?>
        <div class="warper container-fluid">
            <div class="page-header">
                <h1>Agregar resguardo</h1>
            </div>

            <?php if ($this->session->flashdata('mensaje_success')) { ?>
                <div class="alert alert-success" role="alert"><?= $this->session->flashdata('mensaje_success') ?>
                    <a href="" class="close" data-dismiss="alert" class="close">&times;</a>
                </div>
            <?php } ?>

            <?php if ($this->session->flashdata('mensaje_error')) { ?>
                <div class="alert alert-danger" role="alert"><?= $this->session->flashdata('mensaje_error') ?>
                    <a href="" class="close" data-dismiss="alert" class="close">&times;</a>
                </div>
            <?php } ?>

            <div class="col col-md-12 col-md-offset-3">
                <form enctype="multipart/form-data" method="post" role="form" action="<?= base_url(); ?>admin/bienes_admin/guardar_resguardo">
                    <div class="form-group upload">
                    <label for="archivo" class="btn"><i class="fa fa-upload fa-2xl"></i> </label>
                    <input id="archivo" name="archivo" style="visibility:hidden;" type="file" required>
                    <p class="help-block">Solo archivo en formato CSV</p>
                    <button type="submit" class="btn btn-success btn-block"><i class="fa fa-floppy-disk"></i> Enviar archivo</button>
                    </div>
                </form>
            </div>

        </div>
    </section>  
</body>
<footer>
    <?php $this->load->view('plantillas/footer'); ?>
</footer>
</html>