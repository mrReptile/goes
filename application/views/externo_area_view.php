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
                <p>Requerimientos asignados a tu área. Revisa el detalle antes de aprobar o rechazar.</p>
            </div>

            <?php if ($this->session->flashdata('mensaje_success')) { ?>
                <div class="alert alert-success" role="alert"><?= html_escape($this->session->flashdata('mensaje_success')) ?>
                    <a href="" class="close" data-dismiss="alert" class="close">&times;</a>
                </div>
            <?php } ?>

            <?php if ($this->session->flashdata('mensaje_error')) { ?>
                <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('mensaje_error')) ?>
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
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">&times;</button>
                    <h4>Detalles de requerimiento externo</h4>
                </div>

                <div class="modal-body">
                    <dl class="detail-grid">
                        <div><dt>Folio</dt><dd id="folio"></dd></div>
                        <div><dt>Presupuesto</dt><dd id="pres"></dd></div>
                        <div><dt>Fecha enviado</dt><dd id="fecha_enviado"></dd></div>
                        <div class="full"><dt>Observaciones</dt><dd id="obs"></dd></div>
                        <div class="full"><dt>Justificación</dt><dd id="jus"></dd></div>
                    </dl>
                    <div class="detail-actions">
                        <a id="btn-pdf" class="btn btn-info btn-lg btn-block" target="_blank" href=""><i class="fa-solid fa-file-pdf"></i> Previsualización</a>
                        <a id="btn_archivo" class="btn btn-warning btn-lg btn-block" target="_blank" href=""><i class="fa-solid fa-paperclip"></i> Descargar archivo adjunto</a>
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
				<!-- <input id="token" name="token" class="form-control" value="<?= html_escape($_SESSION['token']) ?>" > -->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4>Aprobar requerimiento</h4>
                    </div>

                    <div class="modal-body">
                        <dl class="detail-grid">
                            <div><dt>Folio</dt><dd id="folio_aprobar"></dd></div>
                            <div><dt>Solicita</dt><dd id="solicitante"></dd></div>
                        </dl>
                        <h4>Descripciones del requerimiento:</h4>
                        <table id="tabla_desc">
                            <thead>
                                <tr>
                                    <th>Descripción</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                        <hr class="gradient">
                        <h4>Cuentas y montos</h4>
                        <div class="form-grid" style="align-items:end;margin-bottom:12px">
                            <div class="field w-6">
                                <label for="cuenta">Cuenta: </label>
                                <input id="cuenta" type="text" class="form-control">
                            </div>
                            <div class="field w-4">
                                <label for="monto">Monto: </label>
                                <div class="input-group">
                                    <div class="input-group-addon">$</div>
                                    <input id="monto" name="monto" class="form-control" inputmode="decimal" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" />
                                </div>
                            </div>
                            <div class="field w-2">
                                <button type="button" class="btn btn-success btn-block" onclick="agregar_monto()" title="Agregar"><i class="fa fa-check"></i> Agregar</button>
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
                        <div style="margin-top:10px;text-align:right">
                            <button type="button" class="btn btn-danger" onclick="eliminar_monto()"><i class="fa fa-trash"></i> Eliminar cuentas </button>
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
				<input id="token" name="token" class="form-control" value="<?= html_escape($_SESSION['token']) ?>" type="hidden">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">&times;</button>
                        <h4>Rechazar requerimiento</h4>
                    </div>

                    <div class="modal-body">
                        <dl class="detail-grid">
                            <div><dt>Folio</dt><dd id="folio_rechazar"></dd></div>
                            <div><dt>Solicita</dt><dd id="solicita_rechazo"></dd></div>
                        </dl>
                        <label for="obs">Observaciones: (Obligatorio)</label>
                        <textarea id="obs" name="obs" class="form-control modal-text" maxlength="255" required placeholder="Explica al solicitante qué debe corregir"></textarea>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal"> Cancelar </button>
                        <button id="folio" name="folio" class="btn btn-warning" type="submit" value=""><i class="fa fa-x"></i> Rechazar </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- fin modal rechazar -->

</body>

<?php $this->load->view('plantillas/footer'); ?>
<script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/externo_area.js?v=2"></script>

</html>