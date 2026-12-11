<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1 - Notas de alumnos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            padding: 20px;
            color: #222;
        }
        nav {
            background: #1e3a5f;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 24px;
        }
        nav a {
            color: #fff;
            text-decoration: none;
            margin-right: 18px;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        h1, h2 {
            color: #1e3a5f;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: #fff;
            margin-bottom: 24px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #1e3a5f;
            color: #fff;
        }
        tr.aprobado {
            background-color: #c6efce;
        }
        tr.desaprobado {
            background-color: #ffc7ce;
        }
        .resumen {
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 16px;
            max-width: 480px;
        }
        .resumen p {
            margin: 8px 0;
        }
    </style>
</head>
<body>
    <nav>
        <a href="inicio.php">Inicio</a>
        <a href="notas.php">Notas</a>
        <a href="estadisticas.php">Estadísticas</a>
    </nav>

    <h1>Ejercicio 1 - Array de alumnos</h1>

<?php
$alumnos = [
    [
        "nombre" => "juan",
        "nota1" => 7,
        "nota2" => 8,
        "nota3" => 9,
        "asistencia" => true
    ],
    [
        "nombre" => "jhon",
        "nota1" => 8,
        "nota2" => 7,
        "nota3" => 9,
        "asistencia" => true
    ],
    [
        "nombre" => "homero",
        "nota1" => 4,
        "nota2" => 6,
        "nota3" => 7,
        "asistencia" => true
    ],
    [
        "nombre" => "david",
        "nota1" => 8,
        "nota2" => 7,
        "nota3" => 9,
        "asistencia" => true
    ],
    [
        "nombre" => "kira",
        "nota1" => 9,
        "nota2" => 9,
        "nota3" => 9,
        "asistencia" => true
    ],
    [
        "nombre" => "lucas",
        "nota1" => 7,
        "nota2" => 8,
        "nota3" => 5,
        "asistencia" => false
    ],
    [
        "nombre" => "goku",
        "nota1" => 6,
        "nota2" => 8,
        "nota3" => 7,
        "asistencia" => true
    ],
    [
        "nombre" => "peppa",
        "nota1" => 8,
        "nota2" => 9,
        "nota3" => 9,
        "asistencia" => true
    ]
];

function calcularPromedio($a, $b, $c) {
    return ($a + $b + $c) / 3;
}

$totalPromedios = 0;
$aprobados = 0;
$desaprobados = 0;
$mejorPromedio = -1;
$mejorAlumno = "";

// Primera pasada: cálculos generales
foreach ($alumnos as $alumno) {
    $promedio = calcularPromedio(
        $alumno["nota1"],
        $alumno["nota2"],
        $alumno["nota3"]
    );
    $totalPromedios += $promedio;

    if ($promedio >= 6 && $alumno["asistencia"] === true) {
        $aprobados++;
    } else {
        $desaprobados++;
    }

    if ($promedio > $mejorPromedio) {
        $mejorPromedio = $promedio;
        $mejorAlumno = $alumno["nombre"];
    }
}

$promedioGeneral = $totalPromedios / count($alumnos);
?>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Nota 1</th>
                <th>Nota 2</th>
                <th>Nota 3</th>
                <th>Promedio</th>
                <th>Condición</th>
                <th>Rango (6 a 8)</th>
            </tr>
        </thead>
        <tbody>
<?php
foreach ($alumnos as $alumno) {
    $promedio = calcularPromedio(
        $alumno["nota1"],
        $alumno["nota2"],
        $alumno["nota3"]
    );
    $promedioFormateado = number_format($promedio, 2);

    if ($promedio >= 6 && $alumno["asistencia"] === true) {
        $condicion = "Aprobado";
        $claseFila = "aprobado";
    } else {
        $condicion = "Desaprobado";
        $claseFila = "desaprobado";
    }

    if ($promedio >= 6 && $promedio <= 8) {
        $rango = "Entre 6 y 8";
    } else {
        $rango = "Fuera de ese rango";
    }

    $nombreMostrar = ucfirst($alumno["nombre"]);
?>
            <tr class="<?php echo $claseFila; ?>">
                <td><?php echo $nombreMostrar; ?></td>
                <td><?php echo $alumno["nota1"]; ?></td>
                <td><?php echo $alumno["nota2"]; ?></td>
                <td><?php echo $alumno["nota3"]; ?></td>
                <td><?php echo $promedioFormateado; ?></td>
                <td><?php echo $condicion; ?></td>
                <td><?php echo $rango; ?></td>
            </tr>
<?php
}
?>
        </tbody>
    </table>

    <div class="resumen">
        <h2>Resumen del curso</h2>
        <p><strong>Promedio general:</strong> <?php echo number_format($promedioGeneral, 2); ?></p>
        <p><strong>Aprobados:</strong> <?php echo $aprobados; ?></p>
        <p><strong>Desaprobados:</strong> <?php echo $desaprobados; ?></p>
        <p><strong>Mejor promedio:</strong> <?php echo ucfirst($mejorAlumno); ?> (<?php echo number_format($mejorPromedio, 2); ?>)</p>
    </div>
</body>
</html>
