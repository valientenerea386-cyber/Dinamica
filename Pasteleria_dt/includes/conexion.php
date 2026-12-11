<?php
$host = 'localhost';
$usuario = 'root';
$clave = '';
$basedatos = 'dulce_tentacion';

$conexion = mysqli_connect($host, $usuario, $clave, $basedatos);

if (!$conexion) {
    die('No se pudo conectar con la base de datos. Revisá que MySQL esté iniciado y que hayas importado el archivo SQL.');
}

mysqli_set_charset($conexion, 'utf8mb4');
