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
                    <div class="row inputs">
                        <div class="col col-md-3">
                            <h4>Etiqueta</h4>
                            <h4 id="etiqueta"></h4>
                        </div>
                        <div class="col col-md-9">
                            <h4>Resguardante:</h4>
                            <h4 id="resguardante"></h4>
                        </div>
                    </div>
                    <hr>
                    <div class="row inputs">
                        <div class="col col-md-3">
                            <h4>Factura:</h4>
                            <strong>
                                <h4 id="factura"></h4>
                            </strong>
                        </div>
                        <div class="col col-md-4">
                            <h4>Fecha de factura:</h4>
                            <strong>
                                <h4 id="fecha_factura"></h4>
                            </strong>
                        </div>
                        <div class="col col-md-5">
                            <h4>Proveedor:</h4>
                            <strong>
                                <h4 id="proveedor"></h4>
                            </strong>
                        </div>
                    </div>
                    <hr>
                    <div class="row inputs">
                        <div class="col col-md-3">
                            <h4>Modelo:</h4>
                            <h4 id="modelo"></h4>
                        </div>
                        <div class="col col-md-9">
                            <h4>Descripción:</h4>
                            <h4 id="desc"></h4>
                        </div>
                    </div>
                    <hr>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <h4>Observaciones:</h4>
                            <h4 id="obs"></h4>
                        </div>
                    </div>
                    <hr>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <h4>Comentarios:</h4>
                            <h4 id="comentarios"></h4>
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

    <!-- modal de cambio -->
    <div id="mover" class="modal fade" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4>Cambiar de resguardo</h4>
                </div>

                <div class="modal-body">
                    <div class="row inputs">
                        <div class="col col-md-3">
                            <h4>Etiqueta</h4>
                            <h4 id="etiqueta_2"></h4>
                        </div>
                        <div class="col col-md-9">
                            <h4>Resguardante actual:</h4>
                            <h4 id="resguardante_2"></h4>
                            <input type="text" id="resguardante_actual" value="" hidden>
                        </div>
                    </div>
                    <hr>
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
                                    <th>Aceptar</th>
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
                        <div class="row inputs">
                            <div class="col col-md-12">
                                <h4>Etiqueta del bien:</h4>
                                <strong>
                                    <h4 id="etiqueta_baja"></h4>
                                    <input id="id_bien" name="id_bien" type="text" value="" hidden>
                                </strong>
                            </div>
                        </div>
                        <div class="row inputs">
                            <div class="col col-md-8">
                                <h4>Comentarios: (Opcional)</h4>
                                <textarea id="comentarios" name="comentarios" class="form-control modal-text" maxlength="500"></textarea>
                            </div>
                        </div>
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
                <input id="token" name="token" class="form-control" value="<?= $_SESSION['token']; ?>" type="hidden">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h2>Editar bien</h2>
                        <input id="id_modal" name="id_modal" hidden>
                    </div>

                    <div class="modal-body">
                        <p>Datos del bien</p>
                        <div class="row inputs">
                            <div class="col col-md-6">
                                <label> Etiqueta: </label>
                                <input id="etiqueta_modal" name="etiqueta_modal" type="text" class="form-control" required pattern="\S(.*\S)?">
                            </div>
                            <div class="col col-md-6">
                                <label> Categoria: </label>
                                <select id="categoria_modal" name="categoria_modal" type="text" class="form-control" required>
                                </select>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-12">
                                <label>Descripción:</label>
                                <textarea id="descripcion_modal" name="descripcion_modal" type="text" class="form-control modal-text" style="white-space: pre-line;" maxlength="255" required></textarea>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-12">
                                <label>Comentarios:</label>
                                <textarea id="comentarios_modal" name="comentarios_modal" type="text" class="form-control modal-text" style="white-space: pre-line;" maxlength="255" required></textarea>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-4">
                                <label>fabricante:</label>
                                <input id="fabricante_modal" name="fabricante_modal" type="text" class="form-control">
                            </div>
                            <div class="col col-md-4">
                                <label>Modelo:</label>
                                <input id="modelo_modal" name="modelo_modal" type="text" class="form-control">
                            </div>

                            <div class="col col-md-4">
                                <label>Serie:</label>
                                <input id="serie_modal" name="serie_modal" type="text" class="form-control">
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-4">
                                <label>Factura:</label>
                                <input id="factura_modal" name="factura_modal" type="text" class="form-control">
                            </div>
                            <div class="col col-md-4">
                                <label>Fecha de factura:</label>
                                <input id="fecha_modal" name="fecha_modal" type="text" class="form-control">
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-8">
                                <label>Proveedor:</label>
                                <input id="proveedor_modal" name="proveedor_modal" type="text" class="form-control">
                            </div>
                            <div class="col col-md-4">
                                <label>Orden de compra:</label>
                                <input id="orden_compra_modal" name="orden_compra_modal" type="text" class="form-control">
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-8">
                                <label>Ubicación:</label>
                                <input id="ubicacion_modal" name="ubicacion_modal" type="text" class="form-control">
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-12">
                                <label>Observaciones:</label>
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