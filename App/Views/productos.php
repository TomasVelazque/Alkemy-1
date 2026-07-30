<?php
require_once __DIR__ . '/../Controllers/ProductosController.php';

$controller = new ProductosController();
$productos = $controller->index();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php foreach ($productos as $producto): ?>

        <h1>Producto: <?= $producto->nombre_producto ?></h1>
        <p>Categoria: <?= $producto->categoria->nombre_categoria ?></p>
        <p>Stock: <?= $producto->stock ?></p>
        <p>Precio: $<?= number_format($producto->precio, 2) ?></p>
        <br>
    <?php endforeach; ?>
</body>
</html>