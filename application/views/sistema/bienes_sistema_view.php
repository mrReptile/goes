<!DOCTYPE html>

<head>
    <?php $this->load->view('plantillas/header'); ?>
</head>

<body>
    <!-- sidebar -->
    <?php $this->load->view('plantillas/sideBar_sistema'); ?>

    <section class="content">
        <?php $this->load->view('plantillas/headerBar'); ?>

        <div class="warper container-fluid">
            <div class="page-header">
                <h1>Lista de bienes</h1>
            </div>

            <table id="tabla">
                <thead>
                    <th>Etiqueta</th>
                    <th>Descripción</th>
                    <th>No. serie</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Comentario</th>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>
</body>

<?php $this->load->view('plantillas/footer'); ?>
<script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/bienes_sistema.js"></script>

</html>