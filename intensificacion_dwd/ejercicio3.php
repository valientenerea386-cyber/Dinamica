<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 3 - Consultas SQL</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 20px;
        }
        nav {
            background: #1e3a5f;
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
        h1, h2 { color: #1e3a5f; }
        pre {
            background: #1e1e1e;
            color: #d4d4d4;
            padding: 16px;
            border-radius: 8px;
            overflow-x: auto;
            line-height: 1.5;
        }
        section {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <nav>
        <a href="inicio.php">Inicio</a>
        <a href="ejercicio1.php">Ejercicio 1</a>
        <a href="ejercicio2.php">Ejercicio 2</a>
        <a href="ejercicio3.php">Ejercicio 3</a>
    </nav>

    <h1>Ejercicio 3 - Consultas SQL (base peliculas)</h1>
    <p>Las mismas consultas están en el archivo <strong>consultas.txt</strong>.</p>

    <section>
        <h2>1) Actores en películas después del 2006</h2>
        <pre>SELECT DISTINCT a.nombre, a.apellido, a.pais
FROM actores a
INNER JOIN actores_por_peliculas ap ON a.id_actor = ap.id_actor
INNER JOIN peliculas p ON ap.id_pelicula = p.id_pelicula
WHERE p.anio_estreno > 2006;</pre>
    </section>

    <section>
        <h2>2) Películas de Hugh Jackman</h2>
        <pre>SELECT p.nombre_pelicula, p.anio_estreno
FROM peliculas p
INNER JOIN actores_por_peliculas ap ON p.id_pelicula = ap.id_pelicula
INNER JOIN actores a ON ap.id_actor = a.id_actor
WHERE a.nombre = 'Hugh' AND a.apellido = 'Jackman';</pre>
    </section>

    <section>
        <h2>3) Género de cada película</h2>
        <pre>SELECT p.nombre_pelicula, g.genero
FROM peliculas p
INNER JOIN generos g ON p.id_genero = g.id_genero;</pre>
    </section>

    <section>
        <h2>4) Cantidad de películas por género</h2>
        <pre>SELECT g.genero, COUNT(p.id_pelicula) AS cantidad_peliculas
FROM generos g
LEFT JOIN peliculas p ON g.id_genero = p.id_genero
GROUP BY g.id_genero, g.genero;</pre>
    </section>

    <section>
        <h2>5) Películas con más de un actor</h2>
        <pre>SELECT p.nombre_pelicula, COUNT(ap.id_actor) AS cantidad_actores
FROM peliculas p
INNER JOIN actores_por_peliculas ap ON p.id_pelicula = ap.id_pelicula
GROUP BY p.id_pelicula, p.nombre_pelicula
HAVING COUNT(ap.id_actor) > 1;</pre>
    </section>

    <section>
        <h2>6) Cuántas películas hizo cada actor</h2>
        <pre>SELECT a.nombre, a.apellido, COUNT(ap.id_pelicula) AS cantidad_peliculas
FROM actores a
LEFT JOIN actores_por_peliculas ap ON a.id_actor = ap.id_actor
GROUP BY a.id_actor, a.nombre, a.apellido
ORDER BY cantidad_peliculas DESC;</pre>
    </section>
</body>
</html>
