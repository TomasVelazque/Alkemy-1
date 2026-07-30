<?php
require_once __DIR__ . '/../../vendor/autoload.php';
// IMPORTAMOS EL CONTROLADOR
use App\Controllers\ProductosController;

// INSTANCIAMOS EL CONTROLADOR
$controller = new ProductosController();
// OBTENEMOS EL ARRAY CON TODOS LOS PRODUCTOS
$productos = $controller->index();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Productos</title>
</head>
<body>
    <h1>Lista de productos</h1>
    <?php foreach ($productos as $producto): ?>

        <h2>Producto: <?= $producto->nombre_producto ?></h2>
        <p>Categoria: <?= $producto->categoria->nombre_categoria ?></p>
        <p>Stock: <?= $producto->stock ?></p>
        <p>Precio: $<?= number_format($producto->precio, 2) ?></p>
        <br>
    <?php endforeach; ?>
</body>
</html>