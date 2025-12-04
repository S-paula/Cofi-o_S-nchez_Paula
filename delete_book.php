<?php
// conexión a la base de datos 
require_once('db.php');

// Verifica si existe "id"
if(isset($_GET['id'])){
    // Almacena el valor"id" en la variable $id
    $id = $_GET['id'];
}

// seleccionar libro de la base de datos db con tabla: books
$query = "SELECT * FROM books WHERE id = :id";
// Prepara la consulta 
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $id);
// Ejecuta la consulta preparada
$stmt->execute();
// Obtiene el resultado
$libro = $stmt->fetch(PDO::FETCH_ASSOC);

// Verifica si existe un parámetro "action" en la URL y si su valor es "delete"
if(isset($_GET['action']) && $_GET['action'] == 'delete'){
    // Consulta SQL para eliminar el libro 
    $query = "DELETE FROM books WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);

    // Ejecuta la consulta preparada
    if($stmt->execute()){
        // Verifica si se eliminó algún registro
        if($stmt->rowCount() > 0){
            header("location: index.php");
            exit();
        }
    }else{
        // Muestra un mensaje de error si la ejecución falla
        echo "Error al eliminar el libro";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrar libro</title>
</head>

<body>
    <h1>Borrar libro</h1>
    <p><a href="view_books.php">Listado de libros</a></p>
    <!-- Mostrar la información del libro
     y dos enlaces:
     uno para confirmar el borrado
    otro para cancelar dicho borrado-->
    <!-- Muestra el título y autor del libro seleccionado -->
    <p><?= $libro["title"] ?>, <?= $libro["author"] ?></p>
    <!-- Enlace para cancelar la acción -->
    <p><a href="./index.php">Cancelar</a></p>
    <!-- Enlace para confirmar la eliminación del libro -->
    <p><a href="./delete.php?id= <?= $id ?>&action=delete">Borrar</a></p>
    ?>
</body>

</html>