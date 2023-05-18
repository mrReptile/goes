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

    <!-- modal de cambio -->
    <div id="guardar" class="modal fade" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4>Cambiar de resguardo</h4>
                </div>

                <div class="modal-body">
                    <div class="row inputs">
                        <div class=" col col-md-12">
                            <h4>Nuevo resguardante: </h4>
                            <table id="nuevo_empleado">
                                <thead>
                                    <th>Num.</th>
                                    <th>Nombre</th>
                                    <th>Eliminar</th>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <label for="obs">Observaciones (opcional): </label>
                            <textarea id="observaciones" name="desc" class="form-control modal-text" maxlength="500"></textarea>
                        </div>
                    </div>
                    <hr>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <h4>Selecciona al nuevo resguardante:</h4>

                            <table id="empleados">
                                <thead>
                                    <th>Num.</th>
                                    <th>Nombre</th>
                                    <th>Agregar</th>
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
    <!-- fin modal de cambio -->

</body>

<?php $this->load->view('plantillas/footer'); ?>
<script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/transferir_bienes_sistema.js"></script>

</html>