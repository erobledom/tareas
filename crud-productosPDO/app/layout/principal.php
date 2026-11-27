<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>CRUD DE PRODUCTOS</title>
<link href="web/default.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="web/js/funciones.js"></script>
</head>
<body>
<div id="container" >
<div id="header">
<h1>GESTIÓN DE PRODUCTOS + BD (PDO)</h1>
</div>
<div id="content">
<?php if ($msg != ""): ?>
<p class="mensaje"><?= $msg ?></p>
<?php endif; ?>
<?= $contenido ?>
<p class="leyenda">En rojo: productos con stock por debajo del mínimo.</p>
<form>
<button name="orden" value="Nuevo"> ➕ Nuevo Producto </button>
<button name="orden" value="Terminar"> 🚪 Salir </button>
</form>
</div>
</div>
</body>
</html>
