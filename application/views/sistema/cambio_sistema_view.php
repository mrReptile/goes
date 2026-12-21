<!DOCTYPE html>
<head>
    <?php $this->load->view('plantillas/header'); ?>
</head>
<body>
    <?php $this->load->view('plantillas/sideBar_sistema'); ?>

    <section class="content">
        <?php $this->load->view("plantillas/headerBar"); ?>

        <div class="warper container-fluid">
            <div class="page-header">
                <h1>Cambio de resguardo completo</h1>
                <p>Cambia todos los bienes de un empleado a otro resguardante.</p>
            </div>
            
            <table id="tabla">
                <thead>
                    <th>No. empleado</th>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                    <th>Ver bienes</th>
                    <th>Cambiar bienes</th>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>

    <!-- modal de detalle -->
    <div id="detalles" class="modal fade" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4>Resguardos del empleado</h4>
                </div>
                <div class="modal-body">
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <h4>Selecciona al nuevo resguardante:</h4>

                            <table id="bienes" class="display">
                                <thead>
                                    <th>Etiqueta</th>
                                    <th>Descripción</th>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <a id="btn_pdf" class="btn btn-info btn-lg btn-block" target="_blank" href="">Imprimir bienes</a>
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
    <div id="cambio" class="modal fade" role="dialog" data-backdrop="static">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4>Cambiar de resguardo</h4>
                </div>

                <div class="modal-body">
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <h4>Resguardante actual:</h4>
                            <h4 id="empleado_actual"></h4>
                        </div>
                    </div>
                    <div class="row inputs">
                        <div class=" col col-md-12">
                            <h4>Resguardante nuevo: </h4>
                            <table id="nuevo_empleado" class="display">
                                <thead>
                                    <th>Num.</th>
                                    <th>Nombre</th>
                                    <th>Eliminar</th>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <form role="form" action="<?= base_url(); ?>sistema/bienes_sistema/transferir_bienes_completo" method="post">
                        <div class="row inputs">
                            <input id="empleado_anterior" name="empleado_anterior" type="text" value="" hidden>
                            <div class="col col-md-12">
                                <label for="obs">Observaciones (opcional): </label>
                                <textarea id="observaciones" name="observaciones" class="form-control modal-text" maxlength="500"></textarea>
                            </div>
                        </div>
                        <div class="row inputs">
                            <div class="col col-md-12">
                                <button type="submit" class="btn btn-success">Guardar</button>
                            </div>
                        </div>
                    </form>
                    <hr>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <h4>Selecciona al nuevo resguardante:</h4>

                            <table id="empleados" class="display">
                                <thead>
                                    <th>Num.</th>
                                    <th>Nombre</th>
                                    <th>Agregar</th>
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
    <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/cambio_sistema.js"></script>
</html>