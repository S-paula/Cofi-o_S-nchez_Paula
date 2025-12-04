<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Libros</title>
</head>

<body>
    <h1>Ver Libros</h1>
    <p><a href="insert_book.php">Añadir un nuevo libro</a></p>

    <h2>Libros ordenados alfabéticamente por título</h2>
    <table border="1" cellpadding="10" cellspacing="10">
        <thead>
            <tr>
                <th>Título</th>
                <th>Autor</th>
            </tr>
        </thead>
        <tbody>
            <?php

            // Listado de libros

            ?>
        </tbody>
    </table>

    <h2>Libros ordenados alfabéticamente por autor</h2>
    <table border="1" cellpadding="10" cellspacing="10">
        <thead>
            <tr>
                <th>Autor</th>
                <th>Título</th>
            </tr>
        </thead>
        <tbody>
            <?php

            // Listado de libros

            ?>
        </tbody>
    </table>
</body>

</html>