<?php
require_once '../config.php';

// Verificación básica de sesión (sin middleware)
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // VULNERABILIDAD 2b: Inyección SQL - ID concatenado directamente
    $id = $_POST['id'];
    $user_id = $_SESSION['user_id'];

    // VULNERABILIDAD 4: Sin verificación de token CSRF
    // Cualquier sitio puede enviar un POST a este endpoint
    // y eliminar notas del usuario si tiene sesión activa
    $query = "DELETE FROM notas WHERE id = $id AND user_id = $user_id";
    $result = pg_query($conn, $query);

    if ($result) {
        header('Location: index.php?msg=eliminada');
        exit;
    } else {
        // VULNERABILIDAD 1: Error de BD mostrado
        echo "Error al eliminar: " . pg_last_error($conn);
    }
}
