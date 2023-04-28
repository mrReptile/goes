<!DOCTYPE html>

<head>
  <?php $this->load->view("plantillas/header"); ?>
</head>

<body>

  <!---- sideBar--------->
  <?php $this->load->view("plantillas/sideBar_sistema"); ?>


  <!---- HeaderBar ------>
  <section class="content">
        <?php $this->load->view("plantillas/headerBar"); ?>
        
        <?php $this->load->view("plantillas/ayuda"); ?>

    </section>
  <!-- Content Block Ends Here (right box)-->

  <?php $this->load->view('plantillas/footer'); ?>

</body>

</html>