<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>404 Página no encontrada</title>
	<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@700;800&family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
	<link href="<?= base_url() ?>static/css/fontawesome/css/all.min.css" rel="stylesheet">
	<link rel="stylesheet" href="<?= base_url(); ?>static/css/app/goes-ui.css?v=10">
</head>

<body>
	<main class="empty-state">
		<div class="empty-state__code">404</div>
		<h1>Página no encontrada</h1>
		<p>La dirección no existe o cambió. Da clic aquí para regresar al Inicio.</p>
		<a class="btn btn-success btn-lg" href="<?= base_url(); ?>"><i class="fa-solid fa-house"></i> Ir al inicio</a>
	</main>
</body>

</html>
