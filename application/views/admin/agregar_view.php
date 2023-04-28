<!DOCTYPE html>

<head>
    <?php $this->load->view('plantillas/header'); ?>
</head>

<body>

    <!---- sideBar--------->
    <?php $this->load->view("plantillas/sideBar_admin"); ?>

    <section class="content">

        <?php $this->load->view('plantillas/headerBar'); ?>


        <div class="warper container-fluid">

            <div class="page-header">
                <h3>Registro de producto</h3>
            </div>

            <!-- mensaje para cuando se ha realizado una operacion de forma correcta -->
            <?php if ($this->session->flashdata('mensaje_alta_correcto')) { ?>
                <div class="alert alert-success" role="alert"><?= $this->session->flashdata('mensaje_alta_correcto') ?></div>
            <?php } ?>

            <!-- mensaje de error para cualquier fallo en formulario -->
            <?php if ($this->session->flashdata('mensaje_alta_error')) { ?>
                <div class="alert alert-danger" role="alert"><?= $this->session->flashdata('mensaje_alta_error') ?></div>
            <?php } ?>

            <!-- panel de registro de inventario -->
            <div class="container form-agregar">
                <div class="row" >

                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Registro
                            </div>
                            <form class="form-horizontal" role="form" action="<?= base_url(); ?>admin/Agregar/alta_producto" method="post" enctype="multipart/form-data">
								<input id="token" name="token" class="form-control" value="<?= $_SESSION['token']; ?>" type="hidden">
                                <div class="panel-body">

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">No. orden de compra: </label>
                                        <div class="col-sm-2">
                                            <input type="text" name="num_orden" id="num_orden" class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Clave: </label>
                                        <div class="col-sm-2">
                                            <input id="clave" name="clave" type="text" class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Descripción: </label>
                                        <div class="col-sm-8">
                                            <textarea class="form-control modal-text" name="desc" id="desc" maxlength="255" placeholder="Máximo 255 caracteres" required></textarea>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Categoría: </label>
                                        <div class="col-sm-4">
                                            <select name="categoria" id="categoria" class="form-control" required>
                                                <option disabled selected value>--seleccione una opción----</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Tipo de unidad: </label>
                                        <div class="col-sm-4">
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
                                    </div>


                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Cantidad: </label>
                                        <div class="col-sm-2">
                                            <input id="cantidad" name="cantidad" class="form-control" type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required>
                                        </div>
                                    </div>

                                </div>

                                <div class="panel-footer">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Guardar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>


        </div>
        <!-- Warper Ends Here (working area) -->

    </section>
    <!-- Content Block Ends Here (right box)-->

    <?php $this->load->view('plantillas/footer'); ?>
    <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/alta_producto_admin.js"></script>

</body>

</html>