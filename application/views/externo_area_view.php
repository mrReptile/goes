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
                <h1>Requerimientos a aprobar</h1>
            </div>

            <table id="tabla">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Solicitante</th>
                        <th>Fecha de recibido</th>
                        <th>Ver detalles</th>
                        <th>Aceptar</th>
                        <th>Rechazar</th>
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
</body>

<?php $this->load->view('plantillas/footer'); ?>
<script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/externo_area.js"></script>

</html>