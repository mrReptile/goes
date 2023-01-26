<!DOCTYPE html>

<html>

<head>
    <?php $this->load->view('plantillas/header'); ?>
</head>

<body>
    <?php $this->load->view('plantillas/sidebar'); ?>

    <section class="content">
        <?php $this->load->view('plantillas/headerBar'); ?>
        <div class="warper container-fluid">
            <div class="page-header">
                <h1>Requerimientos rechazados</h1>
            </div>

            <?php if ($this->session->flashdata('mensaje_success')) { ?>
                <div class="alert alert-success" role="alert"><?= $this->session->flashdata('mensaje_success') ?>
                    <a href="#" class="close" data-dismiss="alert" class="close">&times;</a>
                </div>
            <?php } ?>

            <?php if ($this->session->flashdata('mensaje_error')) { ?>
                <div class="alert alert-danger" role="alert"><?= $this->session->flashdata('mensaje_error') ?>
                    <a href="#" class="close" data-dismiss="alert" class="close">&times;</a>
                </div>
            <?php } ?>

            <table id="tabla">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Fecha de recibido</th>
                        <th>Estatus</th>
                        <th>Ver detalles</th>
                        <th>Editar</th>
                    </tr>
                </thead>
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
                        <div class="col col-md-12">
                            <h4>Folio:</h4>
                            <strong>
                                <h4 id="folio"></h4>
                            </strong>
                        </div>
                        <div class="col col-md-12">
                            <h4>Presupuesto:</h4>
                            <strong>
                                <h4 id="pres"></h4>
                            </strong>
                        </div>
                        <div class="col col-md-12">
                            <a id="btn-pdf" class="btn btn-info btn-lg btn-block" target="_blank" href="">Imprimir requerimiento</a>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- fin modal de detalle -->

    <!-- modal para editar -->
    <div id="editar_modal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-size">
            <form id="form_rechazar" name="form_rechazar" action="<?= base_url(); ?>" method="post" role="form">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4>Guardar requerimiento</h4>
                    </div>

                    <div class="modal-body">
                        <div class="row inputs">
                            <div class="col col-md-12">
                                <h4>Folio:</h4>
                                <strong>
                                    <h4 id="folio_editar"></h4>
                                </strong>
                            </div>
                        </div>
                        <div class="row inputs">
                            <div class="col col-md-12">
                                <h4>Solicita:</h4>
                                <strong>
                                    <h4 id="solicita_rechazo"></h4>
                                </strong>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal"> Cancelar </button>
                        <button id="folio" name="folio" class="btn btn-warning" type="submit" value=""> Rechazar </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- fin modal editar -->

</body>

<?php $this->load->view('plantillas/footer'); ?>
<script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/rechazado_area.js"></script>

</html>