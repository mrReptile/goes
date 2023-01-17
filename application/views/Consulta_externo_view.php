<!DOCTYPE html>

<html lang="es">

<head>
    <?php $this->load->view('plantillas/header'); ?>
</head>

<body>
    <?php $this->load->view("plantillas/sideBar"); ?>
    <section class="content">
        <?php $this->load->view('plantillas/headerBar'); ?>

        <div class="warper container-fluid">
            <div class="page-header">
                <h1>Consulta requerimientos</h1>
            </div>

            <table id="tabla">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <Th>Fecha de solicitud</Th>
                        <th>Estatus</th>
                        <th>Tipo</th>
                        <th>Ver detalles</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>

    <!-- modal de detalle -->
    <div id="detalle" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <form action="#" onsubmit="agregar_producto();" method="post">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4>Agregar a requerimiento</h4>
                    </div>

                    <div class="modal-body">
                        <div class="row inputs">
                            <div class="col col-md-12">
                                <h4>Folio:</h4>
                                <strong>
                                    <h4 id="folio"></h4>
                                </strong>
                            </div>
                            <div class="col col-md-12">
                                <h4>Presupuesto:</h4>
                                <strong>
                                    <h4 id="pres"></h4>
                                </strong>
                            </div>
                            <div class="col col-md-12">
                                <h4>Descripcion:</h4>
                                <strong>
                                    <h4 id="desc"></h4>
                                </strong>
                            </div>
                            <div class="col col-md-12">
                                    <button class="btn btn-info btn-lg btn-block">Imprimir PDF</button>
                            </div>
                        </div>

                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal"> Cancelar</button>
                        <button id="btn_agregar" name="btn_agregar" type="submit" class="btn btn-success" value="" onclick="enviar()"> Aceptar </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- fin modal de detalle -->

    <?php $this->load->view("plantillas/footer"); ?>
    <script type="text/javascript" src="<?= base_url(); ?>static/js/custom-js/consulta_externo.js"></script>
</body>

</html>