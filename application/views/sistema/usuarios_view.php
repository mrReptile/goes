<!DOCTYPE html>
<html lang="es">

<head>
    <?php $this->load->view("plantillas/header"); ?>
</head>

<body>
    <?php $this->load->view("plantillas/sideBar_sistema") ?>

    <section class="content">

        <?php $this->load->view("plantillas/headerBar"); ?>

        <div class="warper container-fluid">
            <div class="page-header">
                <h1> Lista de usuarios </h1>
            </div>

            <table id="tabla">
                <thead>
                    <tr>
                        <th>Clave</th>
                        <th>Nombre</th>
                        <th>Apellidos</th>
                        <th>Puesto</th>
                        <th>Activo</th>
                        <th>Editar</th>
                    </tr>
                </thead>

                <tbody> </tbody>
            </table>
        </div>

    </section>

    <div id="editar" class="modal fade" role="dialog">
        <div class="modal-dialog modal-size">
            <form id="form" name="form" role="form" action="<?= base_url(); ?>sistema/inventario_sistema/modificar_producto" method="post">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h2>Editar empleado</h2><input type="hidden" id="id_producto" name="id_producto" hidden>
                        <?php if ($this->session->flashdata('mensaje_error_modal')) { ?>
                            <div class="alert alert-danger" role="alert"><?= $this->session->flashdata('mensaje_error') ?></div>
                        <?php } ?>
                    </div>

                    <div class="modal-body">

                        <p>Datos del empleado:</p>
                        <div class="row inputs">
                            <div class="col col-md-6">
                                <label> Número de empleado: </label>
                                <input id="num_modal" name="clave_modal" type="text" class="form-control" required pattern="\S(.*\S)?">
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-6">
                                <label> Dependencia: </label>
                                <select id="dependencia_modal" name="dependencia_modal" type="text" class="form-control" required>
                                </select>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-6">
                                <label> Dirección: </label>
                                <select id="direccion_modal" name="direccion_modal" type="text" class="form-control" required>
                                </select>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-12">
                                <label>Nombre:</label>
                                <input id="nombre_modal" name="nombre_modal" class="form-control" type="text" required>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-6">
                                <label>Apellido paterno:</label>
                                <input id="apaterno_modal" name="apaterno_modal" class="form-control" type="text" required>
                            </div>
                            <div class="col col-md-6">
                                <label>Apellido materno:</label>
                                <input id="amaterno_modal" name="amaterno_modal" class="form-control" type="text" required>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-8">
                                <label>Puesto:</label>
                                <input id="puesto_modal" name="puesto_modal" class="form-control" type="text" required>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-8">
                                <label>Correo eléctronico:</label>
                                <input id="correo_modal" name="correo_modal" class="form-control" type="mail" required>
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


    <?php $this->load->view('plantillas/footer'); ?>
    <script type="text/javascript" src="<?= base_url(); ?>static/assets/js/custom-js/usuarios.js"></script>
</body>

</html>