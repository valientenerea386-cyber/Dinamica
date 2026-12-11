<?php
session_start();
require_once __DIR__ . '/includes/conexion.php';

$errores = [];
$datos = ['nombre' => '', 'apellido' => '', 'email' => '', 'username' => '', 'telefono' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($datos as $campo => $valor) {
        $datos[$campo] = trim($_POST[$campo] ?? '');
    }
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (mb_strlen($datos['nombre']) < 2 || mb_strlen($datos['nombre']) > 50 || preg_match('/\d/', $datos['nombre'])) {
        $errores['nombre'] = 'Ingresá un nombre de entre 2 y 50 caracteres, sin números.';
    }
    if (mb_strlen($datos['apellido']) < 2 || mb_strlen($datos['apellido']) > 50 || preg_match('/\d/', $datos['apellido'])) {
        $errores['apellido'] = 'Ingresá un apellido de entre 2 y 50 caracteres, sin números.';
    }
    if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($datos['email']) > 100) {
        $errores['email'] = 'Ingresá un correo electrónico válido.';
    }
    if (mb_strlen($datos['username']) < 4 || mb_strlen($datos['username']) > 20 || preg_match('/\s/', $datos['username'])) {
        $errores['username'] = 'El usuario debe tener entre 4 y 20 caracteres y no llevar espacios.';
    }
    if (strlen($password) < 8 || strlen($password) > 72) {
        $errores['password'] = 'La contraseña debe tener al menos 8 caracteres.';
    }
    if ($password !== $password2) {
        $errores['password2'] = 'Las contraseñas no coinciden.';
    }
    if ($datos['telefono'] !== '' && !preg_match('/^[0-9+() -]{8,20}$/', $datos['telefono'])) {
        $errores['telefono'] = 'Revisá el número de teléfono.';
    }
    if (!isset($_POST['terminos'])) {
        $errores['terminos'] = 'Tenés que aceptar los términos y condiciones.';
    }

    if (!$errores) {
        $consulta = mysqli_prepare($conexion, 'SELECT id FROM usuarios WHERE email = ? OR username = ?');
        mysqli_stmt_bind_param($consulta, 'ss', $datos['email'], $datos['username']);
        mysqli_stmt_execute($consulta);
        mysqli_stmt_store_result($consulta);
        if (mysqli_stmt_num_rows($consulta) > 0) {
            $errores['email'] = 'Ese correo o nombre de usuario ya está registrado.';
        }
        mysqli_stmt_close($consulta);
    }

    if (!$errores) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $consulta = mysqli_prepare($conexion, 'INSERT INTO usuarios (nombre, apellido, email, username, password, telefono) VALUES (?, ?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($consulta, 'ssssss', $datos['nombre'], $datos['apellido'], $datos['email'], $datos['username'], $hash, $datos['telefono']);
        if (mysqli_stmt_execute($consulta)) {
            mysqli_stmt_close($consulta);
            header('Location: login.php?registro=ok');
            exit;
        }
        $errores['general'] = 'No se pudo completar el registro. Intentá nuevamente.';
        mysqli_stmt_close($consulta);
    }
}
function valor(string $campo, array $datos): string {
    return htmlspecialchars($datos[$campo] ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta - Dulce Tentación</title>
    <link rel="stylesheet" href="estilo.css">
    <script src="validaciones.js" defer></script>
</head>
<body>
<header><h1>Crear una cuenta</h1><nav><a href="index.php">Inicio</a><a href="productos.php">Productos</a><a href="login.php">Iniciar sesión</a></nav></header>
<main class="container">
<form class="formulario" id="formRegistro" method="post" action="registro.php" novalidate>
    <?php if (isset($errores['general'])): ?><p class="mensaje error-msg-general"><?= htmlspecialchars($errores['general']) ?></p><?php endif; ?>
    <div class="campo"><label for="nombre">Nombre:</label><input id="nombre" name="nombre" type="text" minlength="2" maxlength="50" required value="<?= valor('nombre', $datos) ?>"><small class="error-msg"><?= htmlspecialchars($errores['nombre'] ?? '') ?></small></div>
    <div class="campo"><label for="apellido">Apellido:</label><input id="apellido" name="apellido" type="text" minlength="2" maxlength="50" required value="<?= valor('apellido', $datos) ?>"><small class="error-msg"><?= htmlspecialchars($errores['apellido'] ?? '') ?></small></div>
    <div class="campo"><label for="email">Correo electrónico:</label><input id="email" name="email" type="email" maxlength="100" required value="<?= valor('email', $datos) ?>"><small class="error-msg"><?= htmlspecialchars($errores['email'] ?? '') ?></small></div>
    <div class="campo"><label for="username">Nombre de usuario:</label><input id="username" name="username" type="text" minlength="4" maxlength="20" required value="<?= valor('username', $datos) ?>"><small class="error-msg"><?= htmlspecialchars($errores['username'] ?? '') ?></small></div>
    <div class="campo"><label for="password">Contraseña:</label><input id="password" name="password" type="password" minlength="8" maxlength="72" required><small class="error-msg"><?= htmlspecialchars($errores['password'] ?? '') ?></small></div>
    <div class="campo"><label for="password2">Confirmar contraseña:</label><input id="password2" name="password2" type="password" minlength="8" maxlength="72" required><small class="error-msg"><?= htmlspecialchars($errores['password2'] ?? '') ?></small></div>
    <div class="campo"><label for="telefono">Teléfono (opcional):</label><input id="telefono" name="telefono" type="tel" maxlength="20" value="<?= valor('telefono', $datos) ?>"><small class="error-msg"><?= htmlspecialchars($errores['telefono'] ?? '') ?></small></div>
    <div class="campo"><label class="terminos"><input id="terminos" type="checkbox" name="terminos" value="1" <?= isset($_POST['terminos']) ? 'checked' : '' ?>> Acepto los términos y condiciones</label><small class="error-msg" id="error-terminos"><?= htmlspecialchars($errores['terminos'] ?? '') ?></small></div>
    <button class="btn" type="submit">Registrarme</button>
    <p class="debajo">¿Ya tenés cuenta? <a href="login.php">Iniciá sesión</a></p>
</form>
</main>
</body>
</html>
