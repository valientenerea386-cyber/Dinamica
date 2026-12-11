<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 2 - Bucles y funciones</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f7;
            margin: 0;
            padding: 20px;
            color: #222;
        }
        nav {
            background: #243b73;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        nav a {
            color: #fff;
            text-decoration: none;
            margin-right: 16px;
            font-weight: bold;
        }
        nav a:hover { text-decoration: underline; }
        h1 { color: #243b73; }
        section, div.bloque, p.bloque {
            background: #fff;
            border: 1px solid #c5d0e0;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 16px;
        }
        section h2, div.bloque h2, p.bloque strong {
            color: #243b73;
            margin-top: 0;
        }
        .lista {
            line-height: 1.7;
        }
    </style>
</head>
<body>
    <nav>
        <a href="#tabla">Tabla</a>
        <a href="#pares">Pares e impares</a>
        <a href="#factorial">Factorial</a>
        <a href="#digitos">Dígitos</a>
        <a href="#primo">Primo</a>
        <a href="#operar">Operar</a>
        <a href="#aleatorios">Aleatorios</a>
        <a href="ejercicio1.php">Ejercicio 1</a>
    </nav>

    <h1>Ejercicio 2</h1>

<?php
$numero = 7;
$n = 10;
?>
    <section id="tabla">
        <h2>1 y 2. Tabla de multiplicar de <?php echo $numero; ?> (while)</h2>
        <div class="lista">
<?php
$i = 1;
while ($i <= 10) {
    $resultado = $numero * $i;
    echo "$numero * $i = $resultado<br>";
    $i++;
}
?>
        </div>
    </section>

    <section id="pares">
        <h2>3. Primeros <?php echo $n; ?> pares (do-while) e impares (for)</h2>
        <div class="lista">
            <strong>Pares:</strong><br>
<?php
$contador = 0;
$i = 1;
do {
    if ($i % 2 == 0) {
        echo "$i es par<br>";
        $contador++;
    }
    $i++;
} while ($contador < $n);

echo "<br><strong>Impares:</strong><br>";
$contador = 0;
for ($i = 1; $contador < $n; $i++) {
    if ($i % 2 != 0) {
        echo "$i es impar<br>";
        $contador++;
    }
}
?>
        </div>
    </section>

    <div class="bloque" id="factorial">
        <h2>4. Factorial de <?php echo $numero; ?> (for)</h2>
<?php
$factorial = 1;
for ($i = 1; $i <= $numero; $i++) {
    $factorial = $factorial * $i;
}
echo "La operacion $numero! es $factorial";
?>
    </div>

    <div class="bloque" id="digitos">
        <h2>5. Suma de los digitos de <?php echo $numero; ?> (while)</h2>
<?php
$n1 = $numero;
$sumaDigitos = 0;
while ($n1 > 0) {
    $digito = $n1 % 10;
    $sumaDigitos += $digito;
    $n1 = (int)($n1 / 10);
}
echo "La suma de los digitos de $numero es: $sumaDigitos";
?>
    </div>

    <section id="primo">
        <h2>6. ¿Es primo? ¿Par o impar?</h2>
<?php
$primo = true;
if ($numero <= 1) {
    $primo = false;
} else {
    for ($i = 2; $i <= sqrt($numero); $i++) {
        if ($numero % $i == 0) {
            $primo = false;
            break;
        }
    }
}
if ($primo) {
    echo "$numero es un numero primo.<br>";
} else {
    echo "$numero no es un numero primo.<br>";
}
if ($numero % 2 == 0) {
    echo "$numero es par.";
} else {
    echo "$numero es impar.";
}
?>
    </section>

    <section id="operar">
        <h2>7 y 8. Funcion operar($a, $b)</h2>
        <div class="lista">
<?php
function operar($a, $b) {
    $suma = $a + $b;
    $resta = $a - $b;
    $producto = $a * $b;
    if ($b != 0) {
        $division = $a / $b;
    } else {
        $division = "no se puede dividir por cero";
    }
    return [
        "suma" => $suma,
        "resta" => $resta,
        "producto" => $producto,
        "division" => $division
    ];
}

$a = 10;
$b = 2;
$resultados = operar($a, $b);
$simbolos = [
    "suma" => "+",
    "resta" => "-",
    "producto" => "*",
    "division" => "/"
];

foreach ($resultados as $clave => $valor) {
    $simbolo = $simbolos[$clave];
    echo "La operacion $a $simbolo $b es $valor<br>";
}
?>
        </div>
    </section>

    <p class="bloque" id="aleatorios">
        <strong>9. Array de 10 numeros aleatorios (0 a 100)</strong><br><br>
<?php
$array = [];
for ($i = 0; $i < 10; $i++) {
    $array[] = rand(0, 100);
}

$suma = array_sum($array);
$promedio = $suma / count($array);

$cantidadMayores = 0;
foreach ($array as $num) {
    if ($num > $promedio) {
        $cantidadMayores++;
    }
}
sort($array);

echo "Array original ordenado de forma ascendente: " . implode(", ", $array) . "<br>";
echo "La suma total es: $suma<br>";
echo "El promedio es: " . number_format($promedio, 2) . "<br>";
echo "La cantidad de numeros mayores al promedio es: $cantidadMayores";
?>
    </p>
</body>
</html>
