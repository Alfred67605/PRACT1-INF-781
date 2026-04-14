<?php
require_once 'config.php';

// Destruir la sesión sin protecciones adicionales
$_SESSION = array();
session_destroy();

header('Location: login.php');
exit;
