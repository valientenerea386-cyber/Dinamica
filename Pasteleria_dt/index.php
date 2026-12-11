<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - Dulce Tentación</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
<header>
    <h1>Dulce Tentación</h1>
    <p>Los sabores más ricos para disfrutar</p>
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
    <section class="presentacion">
        <h2>Bienvenidos a nuestra pastelería</h2>
        <p>Preparamos tortas, cupcakes, alfajores y muchas cosas dulces para compartir en cualquier momento.</p>
        <a class="btn enlace-btn" href="productos.php">Ver nuestros productos</a>
    </section>
    <section class="bloque">
        <h2>Un momento dulce para cada ocasión</h2>
        <div class="tarjetas">
            <article class="tarjeta"><h3>Tortas</h3><p>Opciones para cumpleaños, reuniones y celebraciones especiales.</p></article>
            <article class="tarjeta"><h3>Cupcakes</h3><p>Pequeñas delicias con distintos sabores y decoraciones.</p></article>
            <article class="tarjeta"><h3>Alfajores y cookies</h3><p>Preparaciones artesanales ideales para acompañar algo rico.</p></article>
        </div>
    </section>
</main>
<footer><p>Dulce Tentación · Pastelería</p></footer>
</body>
</html>
