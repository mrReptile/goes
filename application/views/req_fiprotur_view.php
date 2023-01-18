<!DOCTYPE html>

<html lang="es">

<head>
    <?php $this->load->view("plantillas/header"); ?>
</head>

<body>
    <?php $this->load->view("plantillas/sideBar"); ?>

    <section class="content">
        <?php $this->load->view("plantillas/headerBar"); ?>

        <div class="warper container-fluid">
            <div class="page-header">
                <h1>Crear requerimiento por FIPROTUR</h1>
            </div>

            <!-- panel de registro de inventario -->
            <div class="container form-agregar">
                <div class="row">

                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Registro
                            </div>
                            <form class="form-horizontal" role="form" action="<?= base_url(); ?>Requerimiento_externo/enviar_fiprotur" method="post" enctype="multipart/form-data">
                                <div class="panel-body">
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Empleado: </label>
                                        <div class="col-sm-2">
                                            <input type="text" class="form-control" value="<?= $this->session->NumEmp; ?>" disabled>
                                        </div>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" value="<?= $this->session->Nombre; ?> <?= $this->session->Apaterno; ?> <?= $this->session->Amaterno; ?>" disabled>
                                        </div>
                                    </div>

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
                                        <label class="col-sm-2 control-label">Presupuesto: </label>
                                        <div class="col-sm-4">
                                            <div class="input-group">
                                                <div class="input-group-addon">
                                                    $
                                                </div>
                                                <input id="pres" name="pres" type="text" class="form-control" required />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Proyecto:</label>
                                        <div class="col-sm-8">
                                            <select name="proyecto" id="proyecto" class="form-control" required>
                                                <option disabled selected>--Seleccione una opción--</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Reunion:</label>
                                        <div class="col-sm-8">
                                            <select name="reunion" id="reunion" class="form-control" required>
                                                <option disabled selected>--Seleccione una opción--</option>
                                                <option value="PRIMERA">PRIMERA</option>
                                                <option value="SEGUNDA">SEGUNDA</option>
                                                <option value="TERCERA">TERCERA</option>
                                                <option value="CUARTA">CUARTA</option>
                                            </select>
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

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Nombre del contacto: </label>
                                        <div class="col-sm-4">
                                            <input id="nombreC" name="nombreC" type="text" class="form-control" required />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Número o correo del contacto: </label>
                                        <div class="col-sm-4">
                                            <input id="numeroC" name="numeroC" type="text" class="form-control" required />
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
    </section>

    <?php $this->load->view("plantillas/footer"); ?>
    <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/requerimiento_externo_fiprotur.js"></script>
</body>

</html>