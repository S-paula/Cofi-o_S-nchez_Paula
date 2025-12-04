<?php
// conexión a la base de datos 
require_once('./config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $author = $_POST["author"];

    $query = "INSERT INTO books (title, author) VALUES (:title, :author)";
    $consulta = $conn->prepare($query);
    $consulta->bindParam(":title", $title);
    $consulta->bindParam(":author", $author);

    if ($consulta->execute()) {
        header("Location: view_books.php");
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Añadir libro</title>
</head>

<body>
    <h1>Añadir libro</h1>
    <p><a href="view_books.php">Listado de libros</a></p>
    <?php
    // Imprimir mensaje de éxito si se ha guardado el libro
    if (isset($_GET['success']) && $_GET['success'] == 1) {
        echo "<p style='color: green;'>Libro añadido con éxito.</p>";
    }
    ?>
    <form method="post">
        <label>Título:</label>
        <input type="text" name="title" required><br>
        <label>Autor:</label>
        <input type="text" name="author" required><br>
        <button type="submit">Añadir libro</button>
    </form>
    <p><a href="view_books.php">Volver al listado</a></p>
</body>
</html>
