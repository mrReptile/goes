<!DOCTYPE html>

<html lang="es">

<head>
    <?php $this->load->view("plantillas/header"); ?>
</head>

<body>
    <?php $this->load->view("plantillas/sideBar_sistema"); ?>

    <section class="content">
        <?php $this->load->view("plantillas/headerBar"); ?>

        <div class="warper container-fluid">
            <div class="page-header">
                <h1>Crear requerimiento por FIPROTUR</h1>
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

            <!-- panel de registro de inventario -->
            <div class="container form-agregar">
                <div class="row">

                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Registro
                            </div>
                            <form class="form-horizontal" role="form" action="<?= base_url(); ?>sistema/externo_sistema/enviar_fiprotur" method="post" enctype="multipart/form-data">
							<input id="token" name="token" class="form-control" value="<?= $_SESSION['token']; ?>" type="hidden">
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
                                        <label class="col-sm-2 control-label">Área responsable:</label>
                                        <div class="col-sm-4">
                                            <select name="area" id="area" class="form-control" required>
                                                <option value="" disabled selected>--Selecciona una opción--</option>
                                            </select>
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

                                    <div class="form-group" hidden>
                                        <label class="col-sm-2 control-label">Sesión:</label>
                                        <div class="col-sm-8">
                                            <select name="reunion" id="reunion" class="form-control" required>
                                                <option disabled>--Seleccione una opción--</option>
                                                <option value="PRIMERA" selected>PRIMERA</option>
                                                <option value="SEGUNDA">SEGUNDA</option>
                                                <option value="TERCERA">TERCERA</option>
                                                <option value="CUARTA">CUARTA</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Descripción</label>
                                        <label for=""><small>(Para agregar una descripción, presione el botón de más)</small></label>
                                        <div class="col-sm-8">
                                            <table id="tabla">
                                                <thead>                                                    
                                                        <th>Descripción</th>
                                                        <th>Editar</th>
                                                        <th>Borrar</th>                                                    
                                                </thead>
                                                <tbody>

                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-sm-2">
                                            <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#agregar">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger" onclick="eliminar()"><i class="fa fa-trash"></i></button>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Presupuesto: </label>
                                        <div class="col-sm-4">
                                            <div class="input-group">
                                                <div class="input-group-addon">
                                                    $
                                                </div>
                                                <input id="pres" name="pres" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required />
                                            </div>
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
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Archivo (opcional): </label>
                                        <div class="col-sm-6">
                                            <input name="archivo" id="archivo" type="file" class="form-control"/>
                                        </div>
                                        <div class="col-sm-2">
                                            <button type="button" class="btn btn-danger" onclick="borrar_archivo()"><i class="fa fa-trash"></i></button>                                            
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

    <!-- modal para añadir descripcion -->
    <div id="agregar" class="modal fade" role="dialog">
        <div class="modal-dialog modal-size">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>Agregar descripción</h4>
                </div>

                <div class="modal-body">
                    <div class="row inputs">
                        <div class="col col-md-8">
                            <label for="obs">Descripción: </label>
                            <textarea id="desc" name="desc" class="form-control modal-text" maxlength="500"></textarea>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-danger" data-dismiss="modal"> Cancelar </button>
                    <button class="btn btn-success" type="submit" onclick="agregar_descripcion()"> Guardar </button>
                </div>
            </div>
        </div>
    </div>

    <!-- modal para añadir descripcion -->
    <div id="editar" class="modal fade" role="dialog" data-backdrop="static">
        <div class="modal-dialog modal-size">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>Editar descripción</h4>
                </div>

                <div class="modal-body">
                    <div class="row inputs">
                        <div class="col col-md-8">
                            <label for="obs">Descripción: </label>
                            <textarea id="editar_desc" name="editar_desc" class="form-control modal-text" maxlength="500"></textarea>
                            <input id="id_fiprotur" type="text" value="" hidden>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-danger" data-dismiss="modal"> Cancelar </button>
                    <button class="btn btn-success" type="submit" onclick="editar_descripcion()"> Guardar </button>
                </div>
            </div>
        </div>
    </div>

    <?php $this->load->view("plantillas/footer"); ?>
    <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/requerimiento_fiprotur_sistema.js"></script>
</body>

</html>