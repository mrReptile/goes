<!DOCTYPE html>

<head>
  <?php $this->load->view("plantillas/header"); ?>
</head>

<body>

  <!---- sideBar--------->
  <?php $this->load->view("plantillas/sideBar"); ?>


  <!---- HeaderBar ------>
  <section class="content">
    <?php $this->load->view("plantillas/headerBar"); ?>

    <div class="warper container-fluid">

      <div class="page-header">
        <h1>Aprobar requerimiento</h1>
                <p>Aprobación final de requerimientos ya aprobados por las áreas.</p>
      </div>

      <table id="tabla">
        <thead>
            <th>Folio</th>
            <th>Solicitante</th>
            <th>Fecha</th>
            <th>Estatus</th>
            <th>Tipo</th>
            <th>Ver detalles</th>
            <th>Aprobar</th>
        </thead>
        <tbody></tbody>
        <tbody></tbody>
      </table>
      <!-- Work Here -->

    </div>
    <!-- Warper Ends Here (working area) -->

  </section>
  <!-- Content Block Ends Here (right box)-->

  <!-- modal de detalle -->
  <div id="detalle" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4>Detalles de requerimiento externo</h4>
                </div>

                <div class="modal-body">
                    <div class="row inputs">
                        <div class="col col-md-4">
                            <h4>Folio:</h4>
                            <strong>
                                <h4 id="folio"></h4>
                            </strong>
                        </div>
                        <div class="col col-md-4">
                            <h4>Presupuesto:</h4>
                            <strong>
                                <h4 id="pres"></h4>
                            </strong>
                        </div>
                        <div class="col col-md-4">
                            <h4>Fecha enviado:</h4>
                            <strong>
                                <h4 id="fecha_enviado"></h4>
                            </strong>
                        </div>
                    </div>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <h4>Observaciones:</h4>
                            <h4 id="obs"></h4>
                        </div>
                    </div>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <h4>Justificación:</h4>
                            <h4 id="jus"></h4>
                        </div>
                    </div>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <a id="btn-pdf" class="btn btn-info btn-lg btn-block" target="_blank" href="">Previsualización</a>
                        </div>
                    </div>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <a id="btn_archivo" class="btn btn-warning btn-lg btn-block" target="_blank" href="">Descargar archivo adjunto</a>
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

  <?php $this->load->view('plantillas/footer'); ?>
  <script src="<?= base_url(); ?>static/js/custom-js/finalizar.js"></script>

</body>

</html>