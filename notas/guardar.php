<?php
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // VULNERABILIDAD 2: Sin validación ni sanitización de entradas
    // No se usa trim(), strip_tags(), htmlspecialchars(), ni se valida longitud
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $user_id = $_SESSION['user_id'];

    // VULNERABILIDAD 2b: Inyección SQL por concatenación directa
    // En Laravel, Eloquent usaría: Note::create(['titulo' => $titulo, ...])
    // que internamente usa prepared statements con query bindings
    $query = "INSERT INTO notas (titulo, contenido, user_id) VALUES ('$titulo', '$contenido', $user_id)";
    $result = pg_query($conn, $query);

    if ($result) {
        header('Location: index.php?msg=guardada');
        exit;
    } else {
        // VULNERABILIDAD 1: Error de BD mostrado directamente
        echo "Error al guardar la nota: " . pg_last_error($conn);
    }
}
