<?php
// conexión a la base de datos
require_once("./config/db.php");
?>
 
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
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Consulta para obtener los libros ordenados por título
            $query_titulo = "SELECT id, title, author FROM books ORDER BY title ASC";
            $stmt_titulo = $conn->query($query_titulo);
            // Bucle para mostrar cada libro en una fila de la tabla
            while ($row = $stmt_titulo->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                echo "<td>" . htmlspecialchars($row['author']) . "</td>";
                echo "<td><a href='delete_book.php?id={$row['id']}'>Eliminar libro</a></td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
            
    <h2>Libros ordenados alfabéticamente por autor</h2>
    <table border="1" cellpadding="10" cellspacing="10">
        <thead>
            <tr>
                <th>Autor</th>
                <th>Título</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Consulta para obtener los libros ordenados por autor
            $query_autor = "SELECT id, title, author FROM books ORDER BY author ASC";
            $stmt_autor = $conn->query($query_autor);
            // Bucle para mostrar cada libro en una fila de la tabla
            while ($row = $stmt_autor->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                // Nota: Se invierte el orden de título y autor en las celdas
                echo "<td>" . htmlspecialchars($row['author']) . "</td>";
                echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                echo "<td><a href='delete_book.php?id={$row['id']}'>Eliminar libro</a></td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>


 
 