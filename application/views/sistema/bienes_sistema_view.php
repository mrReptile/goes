<!DOCTYPE html>

<head>
    <?php $this->load->view('plantillas/header'); ?>
</head>

<body>
    <!-- sidebar -->
    <?php $this->load->view('plantillas/sideBar_sistema'); ?>

    <section class="content">
        <?php $this->load->view('plantillas/headerBar'); ?>

        <div class="warper container-fluid">
            <div class="page-header">
                <h1>Lista de bienes</h1>
            </div>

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
                    <th>Transferir</th>
                    <th>Agregar</th>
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
                    <h4>Detalles del bien menso jjsjsjsj</h4>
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
</body>

<?php $this->load->view('plantillas/footer'); ?>
<script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/bienes_sistema.js"></script>

</html>