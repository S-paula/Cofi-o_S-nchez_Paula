<?php
header('Location: view_books.php');
//conexión a la base de datos
require_once('./config/db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Libros</title>
</head>
<body>
    <!-- Encabezado para el listado de libros -->
    <h1>Listado de libros</h1>
    <!-- Tabla para mostrar los libros -->
    <table border="1">
        <thead>
            <th>Titulos</th>
            <th>Autor</th>
            <th>Acciones</th>
        </thead>
        <tbody>
            <!-- Bucle que recorre cada libro obtenido de la base de datos 
             esto hace que podamos ver las tablas sin los libros eliminados-->
            <?php foreach($libros as $libro): ?>
            <tr>
                <td><?= $libro["id"] ?></td>
                <td><?= $libro["title"] ?></td>
                <td><?= $libro["author"] ?></td>
                <td>
                    <a href="delete_book.php?id=<?= $libro["id"] ?>">Borrar</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>