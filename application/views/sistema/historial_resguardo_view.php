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
                <h1>Historial de cambios de reguardo</h1>
            </div>

            <table id="tabla">
                <thead>
                    <th>No.</th>
                    <th>Etiqueta</th>
                    <th>Descripción</th>
                    <th>Resguardante anterior</th>
                    <th>Resguardante nuevo</th>
                    <th>Ver detalles</th>
                </thead>
            </table>
        </div>
    </section>
</body>

<?php $this->load->view('plantillas/footer'); ?>
<script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/historial_resguardo_sistema.js"></script>

</html>