<!DOCTYPE html>
<head>
    <?php $this->load->view('plantillas/header'); ?>
</head>
<body>
    <?php $this->load->view('plantillas/sideBar_sistema'); ?>

    <section class="content">
        <?php $this->load->view("plantillas/headerBar"); ?>

        <div class="warper container-fluid">
            <div class="page-header">
                <h1>Cambio de resguardo completo</h1>
            </div>
            
            <table id="tabla">
                <thead>
                    <th>No. empleado</th>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                    <th>Ver bienes</th>
                    <th>Cambiar bienes</th>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>

    <!-- modal de detalle -->
    <div id="detalles" class="modal fade" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4>Resguardos del empleado</h4>
                </div>

                <div class="modal-body">
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <h4>Selecciona al nuevo resguardante:</h4>

                            <table id="bienes">
                                <thead>
                                    <th>Etiqueta</th>
                                    <th>Descripción</th>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- fin modal de detalle -->
</body>

    <?php $this->load->view('plantillas/footer'); ?>
    <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/cambio_sistema.js"></script>
</html>