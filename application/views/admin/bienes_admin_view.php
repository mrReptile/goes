<!DOCTYPE html>

<head>
    <?php $this->load->view('plantillas/header'); ?>
</head>

<body>
    <!-- sidebar -->
    <?php $this->load->view('plantillas/sideBar_admin'); ?>

    <section class="content">
        <?php $this->load->view('plantillas/headerBar'); ?>

        <div class="warper container-fluid">
            <div class="page-header">
                <h1>Lista de bienes</h1>
                <p>Busca por etiqueta, serie, marca o modelo. Usa los botones de cada fila para ver, editar, cambiar resguardo o dar de baja.</p>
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

            <table id="tabla" class="display" style="width:100%">
                <thead>
                    <th>Etiqueta</th>
                    <th>Descripción</th>
                    <th>No. serie</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Comentario</th>
                    <th>Detalles</th>
                    <th>Editar</th>
                    <th>Agregar</th>
                    <th>Dar de baja</th>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>

    <!-- modal de detalle -->
    <div id="detalle" class="modal fade" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4>Detalles del bien</h4>
                </div>

                <div class="modal-body">
                    <dl class="detail-grid">
                        <div><dt>Etiqueta</dt><dd id="etiqueta"></dd></div>
                        <div style="grid-column:span 2"><dt>Resguardante</dt><dd id="resguardante"></dd></div>
                        <div><dt>Factura</dt><dd id="factura"></dd></div>
                        <div><dt>Fecha de factura</dt><dd id="fecha_factura"></dd></div>
                        <div><dt>Proveedor</dt><dd id="proveedor"></dd></div>
                        <div><dt>Modelo</dt><dd id="modelo"></dd></div>
                        <div class="full"><dt>Descripción</dt><dd id="desc"></dd></div>
                        <div class="full"><dt>Observaciones</dt><dd id="obs"></dd></div>
                        <div class="full"><dt>Comentarios</dt><dd id="comentarios"></dd></div>
                    </dl>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- fin modal de detalle -->

    <!-- modal de cambio -->
    <div id="mover" class="modal fade" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4>Cambiar de resguardo</h4>
                </div>

                <div class="modal-body">
                    <dl class="detail-grid">
                        <div><dt>Etiqueta</dt><dd id="etiqueta_2"></dd></div>
                        <div style="grid-column:span 2"><dt>Resguardante actual</dt><dd id="resguardante_2"></dd></div>
                    </dl>
                    <input type="text" id="resguardante_actual" value="" hidden>
                    <div class="form-group">
                        <label for="observaciones">Observaciones (opcional): </label>
                        <textarea id="observaciones" name="desc" class="form-control modal-text" maxlength="500"></textarea>
                    </div>
                    <h4>Selecciona al nuevo resguardante:</h4>
                    <table id="empleados">
                        <thead>
                            <th>Num.</th>
                            <th>Nombre</th>
                            <th>Aceptar</th>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- fin modal de cambio -->

    <!-- modal para eliminar -->
    <div id="eliminar_modal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-size">
            <form id="form_rechazar" name="form_rechazar" action="<?= base_url(); ?>sistema/bienes_sistema/baja_bien" method="post" role="form">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4>Dar de baja</h4>
                    </div>

                    <div class="modal-body">
                        <div class="alert alert-warning" role="note">El bien dejará de aparecer en la lista activa.</div>
                        <dl class="detail-grid">
                            <div><dt>Etiqueta del bien</dt><dd id="etiqueta_baja"></dd></div>
                        </dl>
                        <input id="id_bien" name="id_bien" type="text" value="" hidden>
                        <label for="comentarios">Comentarios: (Opcional)</label>
                        <textarea id="comentarios" name="comentarios" class="form-control modal-text" maxlength="500"></textarea>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal"> Cancelar </button>
                        <button class="btn btn-warning" type="submit" value=""> Eliminar </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- fin modal eliminar -->

    <!--- modal de editar ---->
    <div id="editar" class="modal fade" role="dialog" data-backdrop="static">
        <div class="modal-dialog modal-lg">
            <form id="form" name="form" role="form" action="<?= base_url(); ?>admin/bienes_admin/modificar_bien" method="post">
                <input id="token" name="token" class="form-control" value="<?= html_escape($_SESSION['token']) ?>" type="hidden">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4>Editar bien</h4>
                        <input id="id_modal" name="id_modal" hidden>
                    </div>

                    <div class="modal-body">
                        <div class="form-grid">
                            <div class="form-section-title">Datos del bien</div>
                            <div class="field w-6">
                                <label for="etiqueta_modal"> Etiqueta: </label>
                                <input id="etiqueta_modal" name="etiqueta_modal" type="text" class="form-control" required pattern="\S(.*\S)?">
                            </div>
                            <div class="field w-6">
                                <label for="categoria_modal"> Categoria: </label>
                                <select id="categoria_modal" name="categoria_modal" type="text" class="form-control" required>
                                </select>
                            </div>
                            <div class="field">
                                <label for="descripcion_modal">Descripción:</label>
                                <textarea id="descripcion_modal" name="descripcion_modal" type="text" class="form-control modal-text" style="white-space: pre-line;" maxlength="255" required></textarea>
                            </div>
                            <div class="field w-4">
                                <label for="fabricante_modal">Fabricante:</label>
                                <input id="fabricante_modal" name="fabricante_modal" type="text" class="form-control">
                            </div>
                            <div class="field w-4">
                                <label for="modelo_modal">Modelo:</label>
                                <input id="modelo_modal" name="modelo_modal" type="text" class="form-control">
                            </div>
                            <div class="field w-4">
                                <label for="serie_modal">Serie:</label>
                                <input id="serie_modal" name="serie_modal" type="text" class="form-control">
                            </div>

                            <div class="form-section-title">Compra</div>
                            <div class="field w-4">
                                <label for="factura_modal">Factura:</label>
                                <input id="factura_modal" name="factura_modal" type="text" class="form-control">
                            </div>
                            <div class="field w-4">
                                <label for="fecha_modal">Fecha de factura:</label>
                                <input id="fecha_modal" name="fecha_modal" type="text" class="form-control">
                            </div>
                            <div class="field w-4">
                                <label for="orden_compra_modal">Orden de compra:</label>
                                <input id="orden_compra_modal" name="orden_compra_modal" type="text" class="form-control">
                            </div>
                            <div class="field w-8">
                                <label for="proveedor_modal">Proveedor:</label>
                                <input id="proveedor_modal" name="proveedor_modal" type="text" class="form-control">
                            </div>
                            <div class="field w-4">
                                <label for="ubicacion_modal">Ubicación:</label>
                                <input id="ubicacion_modal" name="ubicacion_modal" type="text" class="form-control">
                            </div>

                            <div class="form-section-title">Notas</div>
                            <div class="field w-6">
                                <label for="comentarios_modal">Comentarios:</label>
                                <textarea id="comentarios_modal" name="comentarios_modal" type="text" class="form-control modal-text" style="white-space: pre-line;" maxlength="255" required></textarea>
                            </div>
                            <div class="field w-6">
                                <label for="observaciones_modal">Observaciones:</label>
                                <textarea id="observaciones_modal" name="observaciones_modal" type="text" class="form-control modal-text" style="white-space: pre-line;" maxlength="255" required></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal"><i class="fa fa-x"></i> Cancelar</button>
                        <button id="btn" name="btn" class="btn btn-success" value=""><i class="fa fa-check"></i> Guardar </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!--- fin modal editar ---->


</body>

<?php $this->load->view('plantillas/footer'); ?>
<script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/bienes_admin.js"></script>

</html>