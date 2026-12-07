<?php
require_once 'conexion.php';

// Caso 1: Incrementar likes vía petición fetch (AJAX)
if (isset($_POST['accion']) && $_POST['accion'] === 'dar_like') {
    header('Content-Type: application/json; charset=utf-8');
    $id = intval($_POST['id']);
    $sql = "UPDATE articulos SET likes = likes + 1 WHERE id = $id";
    
    if ($conn->query($sql)) {
        // Devolvemos el nuevo total de likes
        $res = $conn->query("SELECT likes FROM articulos WHERE id = $id");
        $fila = $res->fetch_assoc();
        echo json_encode(['ok' => true, 'likes' => $fila['likes']]);
    } else {
        echo json_encode(['ok' => false]);
    }
    exit;
}

// Caso 2: Guardar un artículo nuevo desde el modal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['titulo'])) {
    // Limpiamos los datos de entrada para prevenir inyección SQL
    $titulo    = $conn->real_escape_string(trim($_POST['titulo']));
    $categoria = $conn->real_escape_string(trim($_POST['categoria']));
    $autor     = $conn->real_escape_string(trim($_POST['autor']));
    $resumen   = $conn->real_escape_string(trim($_POST['resumen']));
    $contenido = $conn->real_escape_string(trim($_POST['contenido']));
    $imagen    = trim($_POST['imagen_url']);

    // Si el usuario no puso imagen, asignamos una por defecto
    if (empty($imagen)) {
        $imagen = "https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=800&q=80";
    } else {
        $imagen = $conn->real_escape_string($imagen);
    }

    $sql = "INSERT INTO articulos (titulo, categoria, autor, resumen, contenido, imagen_url) 
            VALUES ('$titulo', '$categoria', '$autor', '$resumen', '$contenido', '$imagen')";

    if ($conn->query($sql)) {
        header("Location: index.php?mensaje=publicado");
        exit;
    } else {
        echo "Error al guardar la noticia: " . $conn->error;
    }
}
?>
