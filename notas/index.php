<?php
require_once '../config.php';

// Verificación básica de sesión
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// VULNERABILIDAD 2b: Inyección SQL - concatenación directa sin prepared statements
$query = "SELECT * FROM notas WHERE user_id = $user_id ORDER BY created_at DESC";
$result = pg_query($conn, $query);

$notas = [];
if ($result) {
    while ($row = pg_fetch_assoc($result)) {
        $notas[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Notas - InsecureNotes</title>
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
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        .header h2 {
            color: #333;
            font-size: 24px;
        }
        .btn-crear {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-crear:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        .notas-grid {
            display: grid;
            gap: 16px;
        }
        .nota-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .nota-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        .nota-card h3 {
            color: #333;
            margin-bottom: 8px;
            font-size: 18px;
        }
        .nota-card p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 16px;
        }
        .nota-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #f0f0f0;
            padding-top: 12px;
        }
        .nota-fecha {
            color: #aaa;
            font-size: 13px;
        }
        .nota-acciones {
            display: flex;
            gap: 8px;
        }
        .nota-acciones a, .nota-acciones button {
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: background 0.2s;
        }
        .btn-editar {
            background: #e8f0fe;
            color: #1a73e8;
        }
        .btn-editar:hover {
            background: #d2e3fc;
        }
        .btn-eliminar {
            background: #fce8e6;
            color: #d93025;
        }
        .btn-eliminar:hover {
            background: #fad2cf;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #aaa;
        }
        .empty-state .icon {
            font-size: 60px;
            margin-bottom: 16px;
        }
        .empty-state p {
            font-size: 16px;
            margin-bottom: 20px;
        }
        .success-msg {
            background: #d4edda;
            color: #155724;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            border: 1px solid #c3e6cb;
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
        <div class="header">
            <h2>Mis Notas</h2>
            <a href="crear.php" class="btn-crear">+ Nueva Nota</a>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'eliminada'): ?>
            <div class="success-msg">✅ Nota eliminada correctamente.</div>
        <?php endif; ?>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'guardada'): ?>
            <div class="success-msg">✅ Nota guardada correctamente.</div>
        <?php endif; ?>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'actualizada'): ?>
            <div class="success-msg">✅ Nota actualizada correctamente.</div>
        <?php endif; ?>

        <?php if (count($notas) > 0): ?>
            <div class="notas-grid">
                <?php foreach ($notas as $nota): ?>
                    <div class="nota-card">
                        <!-- VULNERABILIDAD 2: XSS - Datos impresos sin htmlspecialchars() -->
                        <!-- En Laravel, Blade usa {{ }} que escapa automáticamente -->
                        <h3><?php echo $nota['titulo']; ?></h3>
                        <p><?php echo $nota['contenido']; ?></p>
                        
                        <div class="nota-meta">
                            <span class="nota-fecha">📅 <?php echo $nota['created_at']; ?></span>
                            <div class="nota-acciones">
                                <a href="editar.php?id=<?php echo $nota['id']; ?>" class="btn-editar">✏️ Editar</a>
                                <!-- VULNERABILIDAD 4: Sin token CSRF en eliminación -->
                                <form method="POST" action="eliminar.php" style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo $nota['id']; ?>">
                                    <button type="submit" class="btn-eliminar" onclick="return confirm('¿Eliminar esta nota?')">🗑️ Eliminar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="icon">📭</div>
                <p>No tienes notas aún. ¡Crea tu primera nota!</p>
                <a href="crear.php" class="btn-crear">+ Crear Nota</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
