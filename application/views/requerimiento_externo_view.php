<!DOCTYPE html>
<html lang="es">

<head>
    <?php $this->load->view('plantillas/header'); ?>
</head>

<body>
    <?php $this->load->view("plantillas/sideBar"); ?>

    <section class="content">
        <?php $this->load->view("plantillas/headerBar"); ?>

        <div class="warper container-fluid">

            <div class="page-header">
                <h1>Crear requerimiento externo</h1>
            </div>

            <!-- panel de registro de inventario -->
            <div class="container form-agregar">
                <div class="row">

                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Registro
                            </div>
                            <form class="form-horizontal" role="form" action="<?= base_url(); ?>Requerimiento_externo/enviar" method="post" enctype="multipart/form-data">
                                <div class="panel-body">
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Dirección: </label>
                                        <div class="col-sm-2">
                                            <input type="text" class="form-control" value="<?= $this->session->dir_clave; ?>" disabled>
                                        </div>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" value="<?= $this->session->dir_nombre; ?>" disabled>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Empleado: </label>
                                        <div class="col-sm-2">
                                            <input type="text" class="form-control" value="<?= $this->session->NumEmp; ?>" disabled>
                                        </div>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" value="<?= $this->session->Nombre; ?> <?= $this->session->Apaterno;?> <?= $this->session->Amaterno;?>" disabled>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Presupuesto: </label>
                                        <div class="col-sm-2">
                                            <input id="pres" name="pres" type="number" class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Descripción: </label>
                                        <div class="col-sm-8">
                                            <textarea class="form-control modal-text" name="desc" id="desc" required></textarea>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Justificación: </label>
                                        <div class="col-sm-8">
                                            <textarea class="form-control modal-text" name="jus" id="jus" required></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="panel-footer">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Enviar </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- fin de area de trabajo -->

        </div>
    </section>

    <!-- modal para enviar requerimiento externo -->
    <div id="agregar" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <form action="#" onsubmit="agregar_producto();" method="post">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4>Agregar a requerimiento</h4>
                    </div>

                    <div class="modal-body">
                        <div class="row inputs">
                            <div class="col col-md-4">
                                <label for="agregar_cantidad">Cantidad:</label>
                                <input id="modal_cantidad" name="cantidad" type="text" class="form-control" min=1 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-12">
                                <label for="desc">Descripción:</label>
                                <textarea id="modal_desc" name="desc" class="form-control modal-text"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal"> Cancelar</button>
                        <button id="btn_agregar" name="btn_agregar" type="submit" class="btn btn-success" value="" onclick="agregar_servicio()"> Aceptar </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php $this->load->view("plantillas/footer"); ?>
    <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/requerimiento_externo.js"></script>
</body>

</html>