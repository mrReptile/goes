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
                <h1>Historial de cambios de resguardo</h1>
                <p>Registro de cada cambio de resguardante.</p>
            </div>

            <table id="tabla">
                <thead>
                    <th>No.</th>
                    <th>Fecha</th>
                    <th>Observaciones</th>
                    <th>Ver detalles</th>
                </thead>
            </table>
        </div>
    </section>

    <!-- modal de detalle -->
    <div id="detalle" class="modal fade" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4>Detalles de requerimiento externo</h4>
                </div>
                <div class="modal-body">
                    <div class="row inputs">
                        <div class="col col-md-4">
                            <h4>No:</h4>
                            <strong>
                                <h4 id="numero"></h4>
                            </strong>
                        </div>
                        <div class="col col-md-4">
                            <h4>Fecha:</h4>
                            <strong>
                                <h4 id="fecha"></h4>
                            </strong>
                        </div>
                    </div>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <h4>Observaciones:</h4>
                            <strong>
                                <h4 id="observaciones"></h4>
                            </strong>
                        </div>
                    </div>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <table id="tabla_detalle">
                                <thead>
                                    <th>Etiqueta</th>
                                    <th>Descripción</th>
                                    <th>Empleado anterior</th>
                                    <th>Empleado nuevo</th>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <a id="btn-pdf" class="btn btn-info btn-lg btn-block" target="_blank" href="">Previsualización</a>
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
<script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/historial_resguardo_sistema.js"></script>

</html>