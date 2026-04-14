<?php
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // VULNERABILIDAD 2: Sin validación ni sanitización
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $user_id = $_SESSION['user_id'];

    // VULNERABILIDAD 2b: Inyección SQL por concatenación directa
    $query = "UPDATE notas SET titulo = '$titulo', contenido = '$contenido' WHERE id = $id AND user_id = $user_id";
    $result = pg_query($conn, $query);

    if ($result) {
        header('Location: index.php?msg=actualizada');
        exit;
    } else {
        // VULNERABILIDAD 1: Error de BD mostrado directamente
        echo "Error al actualizar: " . pg_last_error($conn);
    }
}
