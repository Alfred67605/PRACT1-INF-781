<?php
require_once 'config.php';

// Verificación básica de sesión (sin middleware como en Laravel)
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// VULNERABILIDAD 2b: Inyección SQL en consulta de perfil
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = $user_id";
$result = pg_query($conn, $query);
$user = pg_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - InsecureNotes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 16px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            padding: 8px 16px;
            border-radius: 6px;
            transition: background 0.3s;
        }
        .navbar a:hover {
            background: rgba(255,255,255,0.2);
        }
        .navbar .brand {
            font-size: 22px;
            font-weight: 700;
        }
        .nav-links {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .profile-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            text-align: center;
        }
        .avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 42px;
            color: white;
        }
        .profile-card h2 {
            color: #333;
            margin-bottom: 8px;
            font-size: 24px;
        }
        .profile-card .email {
            color: #888;
            font-size: 15px;
            margin-bottom: 24px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-top: 1px solid #f0f0f0;
            font-size: 14px;
        }
        .info-row .label {
            color: #888;
            font-weight: 600;
        }
        .info-row .value {
            color: #333;
        }
        .warning-box {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 12px 16px;
            border-radius: 8px;
            margin-top: 24px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="brand">📝 InsecureNotes</a>
        <div class="nav-links">
            <a href="notas/index.php">Mis Notas</a>
            <a href="perfil.php">Perfil</a>
            <a href="logout.php">Cerrar Sesión</a>
        </div>
    </nav>

    <div class="container">
        <div class="profile-card">
            <div class="avatar">
                <?php echo mb_strtoupper(mb_substr($user['nombre'], 0, 1)); ?>
            </div>
            
            <!-- VULNERABILIDAD 2: XSS - Datos impresos sin htmlspecialchars() -->
            <h2><?php echo $user['nombre']; ?></h2>
            <p class="email"><?php echo $user['email']; ?></p>

            <div class="info-row">
                <span class="label">ID de Usuario</span>
                <span class="value"><?php echo $user['id']; ?></span>
            </div>
            <div class="info-row">
                <span class="label">Hash de Contraseña (MD5)</span>
                <!-- VULNERABILIDAD 3: Se muestra el hash MD5 directamente -->
                <span class="value" style="font-family: monospace; font-size: 12px;"><?php echo $user['password']; ?></span>
            </div>
            <div class="info-row">
                <span class="label">Session ID</span>
                <!-- VULNERABILIDAD 4: Se expone el ID de sesión -->
                <span class="value" style="font-family: monospace; font-size: 12px;"><?php echo session_id(); ?></span>
            </div>

            <div class="warning-box">
                ⚠️ <strong>Vulnerabilidades visibles:</strong> Hash MD5 expuesto, Session ID visible, 
                datos sin sanitizar. En una app segura, ninguno de estos datos sería accesible.
            </div>
        </div>
    </div>
</body>
</html>
