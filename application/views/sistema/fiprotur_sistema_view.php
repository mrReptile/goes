<!DOCTYPE html>
<html lang="es">

<head>
    <?php $this->load->view('plantillas/header'); ?>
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
                <div class="alert alert-success" role="alert"><?= html_escape($this->session->flashdata('mensaje_success')) ?>
                    <a href="" class="close" data-dismiss="alert" class="close">&times;</a>
                </div>
            <?php } ?>

            <?php if ($this->session->flashdata('mensaje_error')) { ?>
                <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('mensaje_error')) ?>
                    <a href="" class="close" data-dismiss="alert" class="close">&times;</a>
                </div>
            <?php } ?>

            <!-- Formulario en una sola tarjeta, agrupado por secciones. Mismos ids, names y acción. -->
            <div class="form-agregar form-agregar--wide">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        Registro
                    </div>
                    <form role="form" data-goes-form action="<?= base_url(); ?>sistema/externo_sistema/enviar_fiprotur" method="post" enctype="multipart/form-data">
                        <input id="token" name="token" class="form-control" value="<?= html_escape($_SESSION['token']) ?>" type="hidden">
                        <div class="panel-body">
                            <div class="form-grid">

                                <div class="form-section-title">Solicitante</div>
                                <div class="field w-3 xl-2">
                                    <label>Dirección: </label>
                                    <input type="text" class="form-control" value="<?= html_escape($this->session->dir_clave) ?>" disabled>
                                </div>
                                <div class="field w-9 xl-4">
                                    <label class="hidden-xs">&nbsp;</label>
                                    <input type="text" class="form-control" value="<?= html_escape($this->session->dir_nombre) ?>" disabled>
                                </div>
                                <div class="field w-3 xl-2">
                                    <label>Empleado: </label>
                                    <input type="text" class="form-control" value="<?= html_escape($this->session->NumEmp) ?>" disabled>
                                </div>
                                <div class="field w-9 xl-4">
                                    <label class="hidden-xs">&nbsp;</label>
                                    <input type="text" class="form-control" value="<?= html_escape($this->session->Nombre) ?> <?= html_escape($this->session->Apaterno) ?> <?= html_escape($this->session->Amaterno) ?>" disabled>
                                </div>

                                <div class="form-section-title">Requerimiento</div>
                                <div class="field w-6 xl-3">
                                    <label for="area">Área responsable:<span class="required-mark">*</span></label>
                                    <select name="area" id="area" class="form-control" required>
                                        <option value="" disabled selected>--Selecciona una opción--</option>
                                    </select>
                                </div>
                                <div class="field w-6 xl-3">
                                    <label for="proyecto">Proyecto:<span class="required-mark">*</span></label>
                                    <select name="proyecto" id="proyecto" class="form-control" required>
                                        <option value="" disabled selected>--Seleccione una opción--</option>
                                    </select>
                                </div>
                                <div class="field w-6 xl-3">
                                    <label for="reunion">Sesión:<span class="required-mark">*</span></label>
                                    <select name="reunion" id="reunion" class="form-control" required>
                                        <option disabled>--Seleccione una opción--</option>
                                        <option value="PRIMERA" selected>PRIMERA</option>
                                        <option value="SEGUNDA">SEGUNDA</option>
                                        <option value="TERCERA">TERCERA</option>
                                        <option value="CUARTA">CUARTA</option>
                                    </select>
                                </div>
                                <div class="field w-6 xl-3">
                                    <label for="pres">Presupuesto:<span class="required-mark">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-addon">$</div>
                                        <input id="pres" name="pres" class="form-control" inputmode="decimal" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required />
                                    </div>
                                </div>

                                <div class="field xl-7 field-desc">
                                    <label>Descripción:<span class="required-mark">*</span></label>
                                    <div class="inline-list">
                                        <div class="inline-list__toolbar">
                                            <span>Para agregar una descripción, presione el botón de más</span>
                                            <span class="gap-actions">
                                                <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#agregar">
                                                    <i class="fa fa-plus"></i> Agregar
                                                </button>
                                                <button type="button" class="btn btn-danger" onclick="eliminar()"><i class="fa fa-trash"></i> Borrar todo</button>
                                            </span>
                                        </div>
                                        <table id="tabla">
                                            <thead>
                                                <th>Descripción</th>
                                                <th>Editar</th>
                                                <th>Borrar</th>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="field xl-5 field-jus">
                                    <label for="jus">Justificación:<span class="required-mark">*</span></label>
                                    <textarea class="form-control modal-text" name="jus" id="jus" required></textarea>
                                </div>

                                <div class="form-section-title">Contacto</div>
                                <div class="field w-6">
                                    <label for="nombreC">Nombre del contacto:<span class="required-mark">*</span></label>
                                    <input id="nombreC" name="nombreC" type="text" class="form-control" required />
                                </div>
                                <div class="field w-6">
                                    <label for="numeroC">Número o correo del contacto:<span class="required-mark">*</span></label>
                                    <input id="numeroC" name="numeroC" type="text" class="form-control" required />
                                </div>

                                <div class="form-section-title">Adjunto</div>
                                <div class="field">
                                    <label for="archivo">Archivo (opcional): </label>
                                    <div style="display:flex;gap:8px">
                                        <input name="archivo" id="archivo" type="file" class="form-control" style="flex:1 1 auto"/>
                                        <button type="button" class="btn btn-danger" onclick="borrar_archivo()" title="Quitar archivo" aria-label="Quitar archivo"><i class="fa fa-trash"></i></button>
                                    </div>
                                    <span class="form-hint">PDF, Word, Excel, PowerPoint o CSV.</span>
                                </div>
                            </div>
                        </div>

                        <div class="panel-footer">
                            <div class="form-actions">
                                <button type="submit" class="btn btn-success btn-lg"><i class="fas fa-check"></i> Enviar </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- fin de area de trabajo -->
        </div>
    </section>

    <!-- modal para añadir descripcion -->
    <div id="agregar" class="modal fade" role="dialog">
        <div class="modal-dialog modal-size">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">&times;</button>
                    <h4>Agregar descripción</h4>
                </div>

                <div class="modal-body">
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <label for="desc">Descripción: </label>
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

    <!-- modal para editar descripcion -->
    <div id="editar" class="modal fade" role="dialog" data-backdrop="static">
        <div class="modal-dialog modal-size">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>Editar descripción</h4>
                </div>

                <div class="modal-body">
                    <div class="row inputs">
                        <div class="col col-md-12">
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
    <!-- fin modal de editar descripcion -->

    <?php $this->load->view("plantillas/footer"); ?>
    <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/requerimiento_fiprotur_sistema.js"></script>
    <script src="<?= base_url(); ?>static/js/app/goes-form.js?v=1"></script>
</body>

</html>