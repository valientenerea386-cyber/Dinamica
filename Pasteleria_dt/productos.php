<?php
session_start();
require_once __DIR__ . '/includes/conexion.php';

$sql = "SELECT p.codigo, p.nombre, p.descripcion, p.precio, p.stock, c.nombre AS categoria
        FROM productos p INNER JOIN categorias c ON p.categoria_id = c.id
        ORDER BY c.nombre, p.nombre";
$resultado = mysqli_query($conexion, $sql);
if (!$resultado) {
    die('No se pudieron cargar los productos.');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - Dulce Tentación</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
<header>
    <h1>Nuestros productos</h1>
    <p>Descubrí nuestras delicias</p>
    <nav>
        <a href="index.php">Inicio</a>
        <a href="productos.php">Productos</a>
        <?php if (isset($_SESSION['usuario_id'])): ?>
            <span class="saludo">Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></span>
            <a href="logout.php">Cerrar sesión</a>
        <?php else: ?>
            <a href="registro.php">Registrarse</a>
            <a href="login.php">Iniciar sesión</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
    <h2>Productos de nuestra pastelería</h2>
    <?php if (mysqli_num_rows($resultado) > 0): ?>
        <div class="productos-grid">
        <?php while ($producto = mysqli_fetch_assoc($resultado)): ?>
            <article class="producto">
                <span class="categoria"><?= htmlspecialchars($producto['categoria']) ?></span>
                <h3><?= htmlspecialchars($producto['nombre']) ?></h3>
                <p><?= htmlspecialchars($producto['descripcion'] ?? '') ?></p>
                <p class="precio">$<?= number_format((float)$producto['precio'], 2, ',', '.') ?></p>
                <p class="stock"><?= (int)$producto['stock'] > 0 ? 'Disponible' : 'Sin stock' ?></p>
            </article>
        <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="mensaje">Todavía no hay productos cargados en la base de datos.</p>
    <?php endif; ?>
</main>
<footer><p>Dulce Tentación · Pastelería</p></footer>
</body>
</html>
