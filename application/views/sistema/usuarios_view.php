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
                <p>Empleados con acceso al sistema. Edita sus datos, rol o estado.</p>
            </div>
            <?php if ($this->session->flashdata('mensaje_usuario_1')) { ?>
                <div class="alert alert-success" role="alert"><?= html_escape($this->session->flashdata('mensaje_usuario_1')) ?>
                    <a href="" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                </div>
            <?php } ?>

            <?php if ($this->session->flashdata('mensaje_usuario_2')) { ?>
                <div class="alert alert-danger" role="alert"> <?= html_escape($this->session->flashdata('mensaje_usuario_2')) ?>
                    <a href="" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                </div>
            <?php } ?>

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
            <form id="form_alta" name="form_alta" role="form" action="<?= base_url(); ?>sistema/Usuarios_sistema/modificar_usuario" method="post" enctype="multipart/form-data">
			<input id="token" name="token" class="form-control" value="<?= html_escape($_SESSION['token']) ?>" type="hidden">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4>Editar empleado</h4><input type="hidden" id="id_producto" name="id_producto" hidden>
                        <?php if ($this->session->flashdata('mensaje_error_modal')) { ?>
                            <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('mensaje_error')) ?></div>
                        <?php } ?>
                    </div>

                    <div class="modal-body">

                        <p>Datos del empleado:</p>


                        <div class="row inputs">
                            <div class="div-pfp">
                                <img id="pfp" class="img-pfp" src="<?= base_url(); ?>static/images/empleados/no-foto.jpg" onerror="if (this.src != 'error.jpg') this.src = '<?= base_url(); ?>static/images/empleados/no-foto.jpg';" class="img-circle" alt="...">

                                <label for="image_pfp">
                                    <i class="fa fa-edit i-pfp"></i>
                                </label>
                                <input id="image_pfp" name="image_pfp" type="file" style="display: none;" />

                                <!-- Este input es que contiene el nombre del archivo, de aqui se envia al controller para comprobación -->
                                <input id="image_name" name="image_name" type="text" hidden>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-6">
                                <label> Número de empleado: </label>
                                <input id="num_modal" name="num_modal" type="text" class="form-control" required pattern="\S(.*\S)?">
                            </div>
                            <div class="col col-md-6">
                                <label>Nivel de usuario: </label>
                                <select name="nivel_usuario" id="nivel_usuario" class="form-control">
                                    <option value="1">Administrador</option>
                                    <option value="2">Usuario</option>
                                    <option value="3">Administrador de sistema</option>
                                </select>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-6">
                                <label> Dirección: </label>
                                <select id="direccion_modal" name="direccion_modal" class="form-control" required>
                                </select>
                            </div>
                            <div class="col col-md-6">
                                <label>Jefe de área: </label>
                                <select name="area_usuario" id="area_usuario" class="form-control">
                                    <option value="8" selected>empleado</option>
                                </select>
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-6">
                                <label>Departamento:</label>
                                <select id="dpto_modal" name="dpto_modal" class="form-control" required></select>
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
                            <div class="col col-md-12">
                                <label>Puesto:</label>
                                <input id="puesto_modal" name="puesto_modal" class="form-control" type="text" required oninput="this.value = this.value.toUpperCase()">
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-12">
                                <label>Plaza:</label>
                                <input id="plaza_modal" name="plaza_modal" class="form-control" type="text" required oninput="this.value = this.value.toUpperCase()">
                            </div>
                        </div>

                        <div class="row inputs">
                            <div class="col col-md-12">
                                <label>Correo eléctronico:</label>
                                <input id="correo_modal" name="correo_modal" class="form-control" type="mail" required>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal"><i class="fa fa-x"></i> Cancelar</button>
                        <button id="btn_alta" name="btn_alta" type="submit" class="btn btn-success" value=""><i class="fa fa-check"></i> Guardar </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div id="baja" class="modal fade" role="dialog">
        <div class="modal-dialog modal-size">
            <form id="form_baja" name="form_baja" action="<?= base_url(); ?>/sistema/usuarios_sistema/baja_usuario" method="post" role="form">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">&times;</button>
                        <h4>¡Atención!</h4>
                    </div>

                    <div class="modal-body">
                        <h3>¿Esta seguro que quiere dar de BAJA a este empleado?</h3>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal"> Cancelar</button>
                        <button id="btn_baja" name="btn_baja" class="btn btn-success" value=""> Aceptar </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div id="activar" class="modal fade" role="dialog">
        <div class="modal-dialog modal-size">
            <form id="form_activar" name="form_activar" action="<?= base_url(); ?>/sistema/usuarios_sistema/activar_usuario" method="post" role="form">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">&times;</button>
                        <h4>¡Atención!</h4>
                    </div>

                    <div class="modal-body">
                        <h3>¿Esta seguro que quiere ACTIVAR a este empleado?</h3>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal"> Cancelar</button>
                        <button id="btn_activar" name="btn_activar" class="btn btn-success" value=""> Aceptar </button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <?php $this->load->view('plantillas/footer'); ?>
    <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/usuarios.js?v=2"></script>
</body>

</html>