<?php
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

// VULNERABILIDAD 2b: Inyección SQL - ID del GET concatenado directamente
$id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM notas WHERE id = $id AND user_id = $user_id";
$result = pg_query($conn, $query);

if (!$result || pg_num_rows($result) === 0) {
    echo "Nota no encontrada. Error: " . pg_last_error($conn);
    exit;
}

$nota = pg_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Nota - InsecureNotes</title>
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
        .form-card {
            background: white;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .form-card h2 {
            color: #333;
            margin-bottom: 24px;
            font-size: 22px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            color: #555;
            font-weight: 600;
            font-size: 14px;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            margin-bottom: 18px;
            transition: border-color 0.3s;
            outline: none;
        }
        textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            margin-bottom: 18px;
            transition: border-color 0.3s;
            outline: none;
            min-height: 180px;
            resize: vertical;
            font-family: inherit;
        }
        input:focus, textarea:focus {
            border-color: #667eea;
        }
        .form-actions {
            display: flex;
            gap: 12px;
        }
        .btn-guardar {
            flex: 1;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-guardar:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        .btn-cancelar {
            padding: 14px 24px;
            background: #f0f0f0;
            color: #666;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }
        .btn-cancelar:hover {
            background: #e0e0e0;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="../index.php" class="brand">📝 InsecureNotes</a>
        <div class="nav-links">
            <a href="index.php">Mis Notas</a>
            <a href="../perfil.php">Perfil</a>
            <a href="../logout.php">Cerrar Sesión</a>
        </div>
    </nav>

    <div class="container">
        <div class="form-card">
            <h2>✏️ Editar Nota</h2>

            <!-- VULNERABILIDAD 4: Sin token CSRF -->
            <form method="POST" action="actualizar.php">
                <input type="hidden" name="id" value="<?php echo $nota['id']; ?>">
                
                <label for="titulo">Título</label>
                <!-- VULNERABILIDAD 2: XSS - valor sin htmlspecialchars() -->
                <input type="text" id="titulo" name="titulo" value="<?php echo $nota['titulo']; ?>">

                <label for="contenido">Contenido</label>
                <textarea id="contenido" name="contenido"><?php echo $nota['contenido']; ?></textarea>

                <div class="form-actions">
                    <button type="submit" class="btn-guardar">💾 Actualizar Nota</button>
                    <a href="index.php" class="btn-cancelar">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
