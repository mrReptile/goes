<!DOCTYPE html>

<html>

<head>
    <?php $this->load->view('plantillas/header'); ?>
</head>

<body>
    <?php $this->load->view('plantillas/sideBar'); ?>

    <section class="content">
        <?php $this->load->view('plantillas/headerBar'); ?>
        <div class="warper container-fluid">
            <div class="page-header">
                <h1>Requerimientos a aprobar</h1>
            </div>

            <?php if ($this->session->flashdata('mensaje_success')) { ?>
                <div class="alert alert-success" role="alert"><?= $this->session->flashdata('mensaje_success') ?>
                    <a href="" class="close" data-dismiss="alert" class="close">&times;</a>
                </div>
            <?php } ?>

            <?php if ($this->session->flashdata('mensaje_error')) { ?>
                <div class="alert alert-danger" role="alert"><?= $this->session->flashdata('mensaje_error') ?>
                    <a href="" class="close" data-dismiss="alert" class="close">&times;</a>
                </div>
            <?php } ?>

            <table id="tabla">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Solicitante</th>
                        <th>Fecha de recibido</th>
                        <th>Ver detalles</th>
                        <th>Aprobar</th>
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
                    <button class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- fin modal de detalle -->

    <!-- modal para aprobar(solo financiero) -->
    <div id="aprobar-modal" class="modal fade" role="dialog" data-backdrop="static">
        <div class="modal-dialog modal-size">
            <form id="form_aprobar" name="form_aprobar" action="<?= base_url(); ?>consulta_externo/aprobar" method="post" role="form">
				<!-- <input id="token" name="token" class="form-control" value="<?= $_SESSION['token']; ?>" > -->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4>Aprobar requerimiento</h4>
                    </div>

                    <div class="modal-body">
                        <div class="row inputs">
                            <div class="col col-md-12">
                                <h4>Folio:</h4>
                                <strong>
                                    <h4 id="folio_aprobar"></h4>
                                </strong>
                            </div>
                        </div>
                        <div class="row inputs">
                            <div class="col col-md-12">
                                <h4>Solicita:</h4>
                                <strong>
                                    <h4 id="solicitante"></h4>
                                </strong>
                            </div>
                        </div>
                        <div class="row inputs">
                            <div class="col col-md-12">
                                <h4>Descripciones del requerimiento:</h4>
                                <table id="tabla_desc">
                                    <thead>
                                        <tr>
                                            <th>Descripción</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                        <hr class="gradient">
                        <div class="row inputs">
                            <div class="col col-md-12">
                                <div class="form-group">
                                    <div class="col-sm-6">
                                        <label class="">Cuenta: </label>
                                        <input id="cuenta" type="text" class="form-control">
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="">Monto: </label>
                                        <div class="input-group">
                                            <div class="input-group-addon">
                                                $
                                            </div>
                                            <input id="monto" name="monto" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" />
                                        </div>
                                    </div>
                                    <div class="col col-md-2">
                                        <label class=""> Agregar: </label>
                                        <button type="button" class="btn btn-success" onclick="agregar_monto()"><i class="fa fa-check"></i></button>
                                    </div>
                                </div>
                                <table id="tabla_detalle">
                                    <thead>
                                        <tr>
                                            <th>Cuenta</th>
                                            <th>Monto</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                                <button type="button" class="btn btn-danger btn-lg btn-block" onclick="eliminar_monto()"><i class="fa fa-trash"></i> Eliminar cuentas </button>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal"> Cerrar </button>
                        <button id="folio" name="folio" class="btn btn-success" value=""><i class="fa fa-check"></i> Aprobar </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- fin modal aprobar(solo financiero) -->

    <!-- modal para rechazar -->
    <div id="rechazar_modal" class="modal fade" role="dialog" data-backdrop="static">
        <div class="modal-dialog modal-size">
            <form id="form_rechazar" name="form_rechazar" action="<?= base_url(); ?>consulta_externo/rechazar_externo" method="post" role="form">
				<input id="token" name="token" class="form-control" value="<?= $_SESSION['token']; ?>" type="hidden">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4>Rechazar requerimiento</h4>
                    </div>

                    <div class="modal-body">
                        <div class="row inputs">
                            <div class="col col-md-12">
                                <h4>Folio:</h4>
                                <strong>
                                    <h4 id="folio_rechazar"></h4>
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
                        <div class="row inputs">
                            <div class="col col-md-8">
                                <h4>Observaciones: (Obligatorio)</h4>
                                <textarea id="obs" name="obs" class="form-control modal-text" maxlength="255" required></textarea>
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
    <!-- fin modal rechazar -->

</body>

<?php $this->load->view('plantillas/footer'); ?>
<script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/externo_area.js"></script>

</html>