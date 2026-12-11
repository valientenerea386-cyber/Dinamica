<?php
session_start();
require_once __DIR__ . '/includes/conexion.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($usuario === '' || $password === '') {
        $error = 'Completá los dos campos para ingresar.';
    } else {
        $consulta = mysqli_prepare($conexion, 'SELECT id, nombre, username, password FROM usuarios WHERE email = ? OR username = ? LIMIT 1');
        mysqli_stmt_bind_param($consulta, 'ss', $usuario, $usuario);
        mysqli_stmt_execute($consulta);
        $resultado = mysqli_stmt_get_result($consulta);
        $cuenta = mysqli_fetch_assoc($resultado);
        mysqli_stmt_close($consulta);

        if ($cuenta && password_verify($password, $cuenta['password'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = $cuenta['id'];
            $_SESSION['nombre'] = $cuenta['nombre'];
            $_SESSION['username'] = $cuenta['username'];
            header('Location: index.php');
            exit;
        }
        $error = 'El usuario o la contraseña son incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - Dulce Tentación</title>
    <link rel="stylesheet" href="estilo.css">
    <script src="validaciones.js" defer></script>
</head>
<body>
<header><h1>Iniciar sesión</h1><nav><a href="index.php">Inicio</a><a href="productos.php">Productos</a><a href="registro.php">Registrarse</a></nav></header>
<main class="container">
<form class="formulario" id="formLogin" method="post" action="login.php" novalidate>
    <?php if (isset($_GET['registro'])): ?><p class="mensaje exito">Tu cuenta se creó correctamente. Ya podés iniciar sesión.</p><?php endif; ?>
    <?php if ($error !== ''): ?><p class="mensaje error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <div class="campo"><label for="usuario">Usuario o correo electrónico:</label><input id="usuario" name="usuario" type="text" maxlength="100" required value="<?= htmlspecialchars($_POST['usuario'] ?? '', ENT_QUOTES, 'UTF-8') ?>"><small class="error-msg"></small></div>
    <div class="campo"><label for="password">Contraseña:</label><input id="password" name="password" type="password" required><small class="error-msg"></small></div>
    <button class="btn" type="submit">Ingresar</button>
    <p class="debajo">¿No tenés cuenta? <a href="registro.php">Registrate</a></p>
</form>
</main>
</body>
</html>
