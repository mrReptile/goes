<!DOCTYPE html>

<head>
  <?php $this->load->view("plantillas/header"); ?>

  <!-- google charts -->
  <script src="https://www.gstatic.com/charts/loader.js"></script>
</head>

<body>

  <!---- sideBar--------->
  <?php $this->load->view("plantillas/sideBar_admin"); ?>


  <!---- HeaderBar ------>
  <section class="content">
    <?php $this->load->view("plantillas/headerBar"); ?>

    <div class="warper container-fluid">

      <div class="page-header">
        <h3>Bienvenido <?= html_escape($_SESSION["Nombre"]) ?> <?= html_escape($_SESSION["Apaterno"]) ?></h3> <a href="<?= base_url(); ?>static/secreto.gif" class="btn btn-warning" style="display:none;">No</a>
        <p>Estado de los requerimientos administrativos y del almacén.</p>
      </div>

      <ul class="nav nav-tabs goes-tabs" role="tablist">
        <li role="presentation" class="active"><a href="#tab-admvos" id="link-admvos" aria-controls="tab-admvos" role="tab" data-toggle="tab"><i class="fa-solid fa-chart-pie" aria-hidden="true"></i> <span><span class="goes-tabs__extra">Requerimientos </span>administrativos</span></a></li>
        <li role="presentation"><a href="#tab-almacen" id="link-almacen" aria-controls="tab-almacen" role="tab" data-toggle="tab"><i class="fa-solid fa-boxes-stacked" aria-hidden="true"></i> Almacén</a></li>
      </ul>

      <div class="tab-content">
        <div class="tab-pane active" id="tab-admvos" role="tabpanel" aria-labelledby="link-admvos">
          <div class="goes-grid">
            <div class="card span-5">
              <div class="card-header">Total de administrativos</div>
              <div class="card-body chart-box">
                <div id="chart"></div>
              </div>
            </div>
            <div class="card span-7">
              <div class="card-header">Total de administrativos por área</div>
              <div class="card-body chart-box">
                <div id="chart2"></div>
              </div>
            </div>
          </div>
        </div>

        <div class="tab-pane" id="tab-almacen" role="tabpanel" aria-labelledby="link-almacen">
          <div class="goes-grid">
            <div class="card span-7">
              <div class="card-header">Productos con pocas unidades <small>(5 o menos)</small></div>
              <div class="card-body">
                <table id="tabla" class="display goes-list" style="width:100%">
                  <thead>
                    <tr>
                      <th>Clave</th>
                      <th>Producto</th>
                      <th>Saldo actual</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>
            <div class="card span-5">
              <div class="card-header">Total de almacén</div>
              <div class="card-body chart-box">
                <div id="myPieChart"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
    <!-- Warper Ends Here (working area) -->

  </section>
  <!-- Content Block Ends Here (right box)-->

  <!-- modal de pendientes -->
  <div id="pendientes" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4>Pendientes</h4>
                </div>
                <div class="modal-body">
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <strong>
                                <h3 id="cantidad"></h3>
                            </strong>
                        </div>
                    </div>
                    <div class="row inputs">
                        <h4>Requerimientos: </h4>
                        <table id="tabla_pendientes">
                            <thead>
                                <th>Folio</th>
                                <th>Solicitante</th>
                                <th>Fecha de recibido</th>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <div class="row inputs">
                        <div class="col col-md-12">
                            <a id="btn_archivo" class="btn btn-warning btn-lg btn-block" href="<?= base_url(); ?>/admin/consulta_externo_admin/externo_area">Ir a pendientes</a>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- fin modal de pendientes -->

  <?php $this->load->view('plantillas/footer'); ?>
  <script src="<?= base_url(); ?>static/js/app/goes-charts.js?v=2"></script>
  <script src="<?= base_url(); ?>static/js/custom-js/inicio_admin.js?v=4"></script>

  <?php if($_SESSION["idArea"] != 8) { ?>	
  <script src="<?= base_url(); ?>static/js/custom-js/alerta_admin.js?v=2"></script>
  <?php } ?>

</body>

</html>