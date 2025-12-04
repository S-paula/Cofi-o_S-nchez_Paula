<?php

require_once("./config/db.php");

if(isset($_GET["id"])){
    $id = $_GET["id"];
}

$query = 'SELECT * FROM books WHERE ID = :id';
$consulta = $conn -> prepare($query);
$consulta-> bindParam(":id", $id);
$consulta-> execute();
$libro = $consulta->fetch(PDO::FETCH_ASSOC);

if (isset($_GET["action"]) && $_GET["action"] == "delete"){
    $query = 'DELETE FROM books WHERE id = :id';
    $consulta = $conn-> prepare($query);
    $consulta-> bindParam(":id", $id);

    if($consulta->execute()){
        if($consulta->rowCount()>0){
            header("location: index.php");
        }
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
    <p><a href="./delete_book.php?id= <?= $id ?>&action=delete">Borrar</a></p>
    
</body>

</html>