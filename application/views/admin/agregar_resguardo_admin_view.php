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
                <p>Carga masiva de bienes y resguardantes desde un archivo CSV.</p>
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

            <div class="card" style="max-width:640px">
                <div class="card-body">
                    <form enctype="multipart/form-data" method="post" role="form" action="<?= base_url(); ?>admin/bienes_admin/guardar_resguardo">
                        <div class="form-group upload">
                            <div class="dropzone__icon"><i class="fa fa-file-csv"></i></div>
                            <label for="archivo" class="btn" style="font-size:16px;color:var(--ink-900)"><i class="fa fa-upload"></i> Selecciona el archivo</label>
                            <input id="archivo" name="archivo" class="form-control" style="max-width:380px;margin:8px auto 0" type="file" accept=".csv" required>
                            <p class="help-block">Solo archivo en formato CSV</p>
                        </div>
                        <button type="submit" class="btn btn-success btn-block btn-lg"><i class="fa fa-floppy-disk"></i> Enviar archivo</button>
                    </form>
                </div>
            </div>

        </div>
    </section>  
</body>
<footer>
    <?php $this->load->view('plantillas/footer'); ?>
</footer>
</html>