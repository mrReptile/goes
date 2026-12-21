<!DOCTYPE html>

<head>
    <?php $this->load->view('plantillas/header'); ?>
</head>

<body>
    <?php $this->load->view('plantillas/sideBar_sistema'); ?>

    <section class="content">
        <?php $this->load->view('plantillas/headerBar'); ?>

        <div class="warper container-fluid">
            <?php if ($this->session->flashdata('mensaje_success')) { ?>
                <div class="alert alert-success" role="alert"><?= html_escape($this->session->flashdata('mensaje_success')) ?>
                    <a href="" class="close" data-dismiss="success" aria-label="close">&times;</a>
                </div>
            <?php } ?>


            <?php if ($this->session->flashdata('mensaje_error')) { ?>
                <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('mensaje_error')) ?>
                    <a href="" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                </div>
            <?php } ?>

            <div class="page-header">
                <h1>Transferir bienes</h1>
                <p>Bienes seleccionados para cambiar de resguardante.</p>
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
    <div id="guardar" class="modal fade" role="dialog" data-backdrop="static">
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
                    <form role="form" action="<?= base_url(); ?>sistema/bienes_sistema/transferir_bienes" method="post">
                        <div class="row inputs">
                            <div class="col col-md-12">
                                <label for="obs">Observaciones (opcional): </label>
                                <textarea id="observaciones" name="observaciones" class="form-control modal-text" maxlength="500"></textarea>
                            </div>
                        </div>
                        <div class="row inputs">
                            <div class="col col-md-12">
                                <button type="submit" class="btn btn-success">Guardar</button>
                            </div>
                        </div>
                    </form>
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