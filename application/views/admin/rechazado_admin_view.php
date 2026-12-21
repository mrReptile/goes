<!DOCTYPE html>

<html>

<head>
    <?php $this->load->view('plantillas/header'); ?>
</head>

<body>
    <?php $this->load->view('plantillas/sideBar_admin'); ?>

    <section class="content">
        <?php $this->load->view('plantillas/headerBar'); ?>
        <div class="warper container-fluid">
            <div class="page-header">
                <h1>Requerimientos rechazados</h1>
                <p>Corrige la información y vuelve a enviar el requerimiento.</p>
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
                        <th>Fecha de recibido</th>
                        <th>Estatus</th>
                        <th>Ver detalles</th>
                        <th>Editar y reenviar</th>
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
                    <button class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- fin modal de detalle -->

    <!-- modal para editar geq-->
    <div id="editar_modal_geq" class="modal fade" role="dialog">
        <div class="modal-dialog modal-size">
            <form id="form_editar_geq" name="form_editar_geq" action="<?= base_url(); ?>admin/consulta_externo_admin/reenviar" method="post" role="form" enctype="multipart/form-data">
			<input id="token" name="token" class="form-control" value="<?= html_escape($_SESSION['token']) ?>" type="hidden">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4>Editar requerimiento</h4>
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
                            <div class="col col-md-4">
                                <label>Area responsable:</label>
                                <select id="area" name="area" class="form-control" required>
                                    <option value="" disabled selected>--Seleccione una opción--</option>
                                </select>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col-sm-12">
                                <table id="tabla_editar">
                                    <thead>
                                        <tr>
                                            <th>Descripción</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-4">
                                <label>Presupuesto:</label>
                                <div class="input-group">
                                    <div class="input-group-addon">
                                        $
                                    </div>
                                    <input id="pres_editar" name="pres_editar" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required />
                                </div>
                            </div>
                            <div class="col col-md-4">
                                <label >Archivo (opcional): </label>
                                <input name="archivo" id="archivo" type="file" class="form-control"/>
                            </div>
                            <div class="col col-md-2">
                                <label >Quitar archivo: </label>
                                <button type="button" class="btn btn-danger" onclick="borrar_archivo()"><i class="fa fa-trash"></i></button>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-12">
                            <label>Justificación:</label>
                            <textarea class="form-control modal-text" name="jus_editar" id="jus_editar" required></textarea>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-6">
                                <label>Nombre del contacto:</label>
                                <input id="nombreC_editar" name="nombreC_editar" class="form-control" type="text" required>
                            </div>
                            <div class="col col-md-6">
                                <label>Número o correo del contacto:</label>
                                <input id="numeroC_editar" name="numeroC_editar" class="form-control" type="text" required>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal"> Cerrar </button>
                        <button id="folio" name="folio" class="btn btn-success" type="submit" value=""> Reenviar </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- fin modal editar geq -->

    <!-- modal para editar fiprotur-->
    <div id="editar_modal_fiprotur" class="modal fade" role="dialog">
        <div class="modal-dialog modal-size">
            <form id="form_editar_fiprotur" name="form_editar_fiprotur" action="<?= base_url(); ?>admin/consulta_externo_admin/reenviar_fiprotur" method="post" role="form" enctype="multipart/form-data">
			<input id="token" name="token" class="form-control" value="<?= html_escape($_SESSION['token']) ?>" type="hidden">
                <div class="modal-content">
                    <div class="modal-header">
                        <button class="close" data-dismiss="modal">&times;</button>
                        <h4>Editar requerimiento</h4>
                    </div>

                    <div class="modal-body">
                        <div class="row inputs">
                            <div class="col col-md-12">
                                <h4>Folio:</h4>
                                <strong>
                                    <h4 id="folio_editar_fiprotur"></h4>
                                </strong>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-4">
                                <label>Area responsable:</label>
                                <select id="area_fiprotur" name="area_fiprotur" class="form-control" required>
                                    <option value="" disabled selected>--Seleccione una opción--</option>
                                </select>
                            </div>
                            <div class="col col-md-4">
                                <label>Proyecto:</label>
                                <select id="proyectos" name="proyectos" class="form-control" required>
                                    <option value="" disabled selected>--Seleccione una opción--</option>
                                </select>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col-sm-12">
                                <table id="tabla_editar_fiprotur">
                                    <thead>
                                        <tr>
                                            <th>Descripción</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-4">
                                <label>Presupuesto:</label>
                                <div class="input-group">
                                    <div class="input-group-addon">
                                        $
                                    </div>
                                    <input id="pres_editar_fiprotur" name="pres_editar_fiprotur" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required />
                                </div>
                            </div>
                            <div class="col col-md-4">
                                <label >Archivo (opcional): </label>
                                <input name="archivo_fiprotur" id="archivo_fiprotur" type="file" class="form-control"/>
                            </div>
                            <div class="col col-md-2">
                                <label >Quitar archivo: </label>
                                <button type="button" class="btn btn-danger" onclick="borrar_archivo_fiprotur()"><i class="fa fa-trash"></i></button>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-12">
                            <label>Justificación:</label>
                            <textarea class="form-control modal-text" name="jus_editar_fiprotur" id="jus_editar_fiprotur" required></textarea>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-6">
                                <label>Nombre del contacto:</label>
                                <input id="nombreC_editar_fiprotur" name="nombreC_editar_fiprotur" class="form-control" type="text" required>
                            </div>
                            <div class="col col-md-6">
                                <label>Número o correo del contacto:</label>
                                <input id="numeroC_editar_fiprotur" name="numeroC_editar_fiprotur" class="form-control" type="text" required>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal"> Cerrar </button>
                        <button id="folio_fiprotur" name="folio_fiprotur" class="btn btn-success" type="submit" value=""> Reenviar </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- fin modal editar fiprotur -->

</body>

<?php $this->load->view('plantillas/footer'); ?>
<script script.async = false; type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/rechazado_admin.js"></script>

</html>