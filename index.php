<?php
require_once 'config.php';

// Redirigir según el estado de autenticación
if (isset($_SESSION['user_id'])) {
    header('Location: notas/index.php');
    exit;
} else {
    header('Location: login.php');
    exit;
}
