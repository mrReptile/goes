<!DOCTYPE html>

<head>
    <?php $this->load->view('plantillas/header'); ?>
</head>

<body>
    <!-- sidebar     -->
    <?php $this->load->view('plantillas/sideBar_sistema'); ?>

    <section class="content">
        <?php $this->load->view('plantillas/headerBar'); ?>

        <!-- inicio de area de trabajo -->
        <div class="warper container-fluid">

            <div class="page-header">
                <h3>Registro de producto</h3>
                <p>Alta de un producto nuevo en el almacén.</p>
            </div>

            <!-- mensaje para cuando se ha realizado una operacion de forma correcta -->
            <?php if ($this->session->flashdata('mensaje_alta_correcto')) { ?>
                <div class="alert alert-success" role="alert"><?= html_escape($this->session->flashdata('mensaje_alta_correcto')) ?></div>
            <?php } ?>

            <!-- mensaje de error para cualquier fallo en formulario -->
            <?php if ($this->session->flashdata('mensaje_alta_error')) { ?>
                <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('mensaje_alta_error')) ?></div>
            <?php } ?>

            <!-- panel de registro de inventario -->
            <div class="container form-agregar">
                <div class="row">

                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Registro
                            </div>
                            <form role="form" action="<?= base_url(); ?>sistema/Agregar_inventario/alta_producto" method="post" enctype="multipart/form-data">
							<input id="token" name="token" class="form-control" value="<?= html_escape($_SESSION['token']) ?>" type="hidden">
                                <div class="panel-body">
                                    <div class="form-grid">

                                    <div class="field w-4">
                                        <label for="num_orden">No. orden de compra:<span class="required-mark">*</span></label>
                                        <input id="num_orden" name="num_orden" type="text" class="form-control" required>
                                    </div>

                                    <div class="field w-4">
                                        <label for="clave">Clave:<span class="required-mark">*</span></label>
                                        <input id="clave" name="clave" type="text" class="form-control" required>
                                    </div>

                                    <div class="field">
                                        <label for="desc">Descripción:<span class="required-mark">*</span></label>
                                        <textarea class="form-control modal-text" name="desc" id="desc" required></textarea>
                                    </div>

                                    <div class="field w-6">
                                        <label for="categoria">Categoría:<span class="required-mark">*</span></label>
                                        <select name="categoria" id="categoria" class="form-control" required>
                                                <option disabled selected value>--seleccione una opción----</option>
                                            </select>
                                    </div>

                                    <div class="field w-6">
                                        <label for="tipo_unidad">Tipo de unidad:<span class="required-mark">*</span></label>
                                        <select name="tipo_unidad" id="tipo_unidad" class="form-control" required>
                                                <option disabled selected value>--seleccione una opción----</option>
                                                <option value="PAQUETE">PAQUETE</option>
                                                <option value="CAJA">CAJA</option>
                                                <option value="PIEZA">PIEZA</option>
                                                <option value="HOJA">HOJA</option>
                                                <option value="JUEGO">JUEGO</option>
                                                <option value="BOLSA">BOLSA</option>
                                                <option value="BOTE">BOTE</option>
                                            </select>
                                    </div>


                                    <div class="field w-4">
                                        <label for="cantidad">Cantidad:<span class="required-mark">*</span></label>
                                        <input id="cantidad" name="cantidad" class="form-control" type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required>
                                    </div>
                                    </div>
                                </div>

                                <div class="panel-footer">
                                    <div class="form-actions">
                                        <button type="submit" class="btn btn-success btn-lg"><i class="fas fa-check"></i> Guardar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- fin de area de trabajo -->
    </section>

    <footer>
        <!-- se cargan los js requeridos para la página  -->
        <?php $this->load->view('plantillas/footer'); ?>

        <!-- se carga el js personalizado de la pagina -->
        <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/alta_producto.js"></script>
    </footer>

</body>

</html>