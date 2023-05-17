<!DOCTYPE html>

<head>
    <?php $this->load->view('plantillas/header'); ?>
</head>

<body>
    <?php $this->load->view('plantillas/sideBar_sistema'); ?>

    <section class="content">
        <?php $this->load->view('plantillas/headerBar'); ?>

        <div class="warper container-fluid">
            <div class="page-header">
                <h1>Transferir bienes</h1>
            </div>

            <div class="container req-container">
                <div class="col col-md-12">
                    <h3>Bienes agregados</h3>

                    <table id="tabla" class="display dt-responsive">
                        <thead>
                            <th>Etiqueta</th>
                            <th>Descripción</th>
                            <th>Eliminar</th>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>

            <hr class="gradient">
            <div class="req-btns">
                <button id="btn_cancelar" name="btn_cancelar" class="btn btn-danger" onclick="eliminar_requerimiento()">Eliminar todo</button>
                <button id="btn_guardar" name="btn_guardar" class="btn btn-success" data-toggle="modal" data-target="#guardar">Enviar</button>
            </div>

        </div>
    </section>

</body>

<?php $this->load->view('plantillas/footer'); ?>
<script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/transferir_bienes_sistema.js"></script>

</html>