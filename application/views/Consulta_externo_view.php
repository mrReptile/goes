<!DOCTYPE html>

<html lang="es">

<head>
    <?php $this->load->view('plantillas/header'); ?>
</head>

<body>
    <?php $this->load->view("plantillas/sideBar"); ?>
    <section class="content">
        <?php $this->load->view('plantillas/headerBar'); ?>

        <div class="warper container-fluid">
            <div class="page-header">
                <h1>Historial de requerimientos</h1>
                <p>Todos tus requerimientos administrativos (GEQ y FIPROTUR) y su estatus.</p>
            </div>

            <?php if ($this->session->flashdata('mensaje_success')) { ?>
                <div class="alert alert-success" role="alert"><?= html_escape($this->session->flashdata('mensaje_success')) ?>
                    <a href="" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                </div>
            <?php } ?>

            <?php if ($this->session->flashdata('mensaje_error')) { ?>
                <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('mensaje_error')) ?>
                    <a href="" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                </div>
            <?php } ?>

            <table id="tabla">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <Th>Fecha de solicitud</Th>
                        <th>Justificación</th>
                        <th>Estatus</th>
                        <th>Tipo</th>
                        <th>Ver detalles</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>

    <!-- modal de detalle -->
    <div id="detalle" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4>Detalles de requerimiento externo</h4>
                </div>
                <div class="modal-body">
                    <div class="row inputs">
                        <div class="col col-md-4">
                            <h4>Folio:</h4>
                            <strong>
                                <h4 id="folio"></h4>
                            </strong>
                        </div>
                        <div class="col col-md-4">
                            <h4>Presupuesto:</h4>
                            <strong>
                                <h4 id="pres"></h4>
                            </strong>
                        </div>
                        <div class="col col-md-4">
                            <h4>Fecha enviado:</h4>
                            <strong>
                                <h4 id="fecha_enviado"></h4>
                            </strong>
                        </div>
                    </div>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <h4>Observaciones:</h4>
                            <h4 id="obs"></h4>
                        </div>
                    </div>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <h4>Justificación:</h4>
                            <h4 id="jus"></h4>
                        </div>
                    </div>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <a id="btn-pdf" class="btn btn-info btn-lg btn-block" target="_blank" href="">Previsualización</a>
                        </div>
                    </div>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <a id="btn_archivo" class="btn btn-warning btn-lg btn-block" target="_blank" href="">Descargar archivo adjunto</a>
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

    <!-- modal de pendientes -->
    <div id="pendientes" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4>Pendientes</h4>
                </div>
                <div class="modal-body">
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <strong>
                                <h3 id="cantidad"></h3>
                            </strong>
                        </div>
                    </div>
                    <div class="row inputs">
                        <h4>Productos: </h4>
                        <table id="tabla_pendientes">
                            <thead>
                                <th>Folio</th>
                                <th>Solicitante</th>
                                <th>Fecha de recibido</th>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <a id="btn_archivo" class="btn btn-warning btn-lg btn-block" href="<?= base_url(); ?>/consulta_externo/externo_area">Ir a pendientes</a>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- fin modal de pendientes -->

    <?php $this->load->view("plantillas/footer"); ?>
    <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/consulta_externo.js"></script>

    <?php
    if ($_SESSION["idArea"] != 8) { ?>
        <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/alerta.js?v=2"></script>
    <?php } ?>
</body>

</html>