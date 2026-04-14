<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // VULNERABILIDAD 2: Sin validación ni sanitización de entradas
    // No se valida tipo de dato, longitud, ni formato de ningún campo
    $nombre = $_POST['nombre'];     // Sin trim(), sin strip_tags(), sin validación
    $email = $_POST['email'];       // Sin validar formato de email
    $password = $_POST['password']; // Sin validar fortaleza (acepta "123" o "a")

    // VULNERABILIDAD 3: Hashing inseguro con MD5
    // En Laravel se usaría Hash::make() con bcrypt/Argon2id
    $hash = md5($password);

    // VULNERABILIDAD 2b: Inyección SQL por concatenación directa
    // En Laravel, Eloquent usa query bindings que previenen esto automáticamente
    $query = "INSERT INTO users (nombre, email, password) VALUES ('$nombre', '$email', '$hash')";
    $result = pg_query($conn, $query);

    if ($result) {
        $success = 'Usuario registrado exitosamente. Ahora puedes iniciar sesión.';
    } else {
        // VULNERABILIDAD 1: El error de BD se muestra directamente al usuario
        $error = 'Error al registrar: ' . pg_last_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - InsecureNotes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 420px;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 8px;
            font-size: 28px;
        }
        .subtitle {
            text-align: center;
            color: #888;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .warning-badge {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 12px;
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            color: #555;
            font-weight: 600;
            font-size: 14px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            margin-bottom: 18px;
            transition: border-color 0.3s;
            outline: none;
        }
        input:focus {
            border-color: #667eea;
        }
        button {
            width: 100%;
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
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
            border: 1px solid #f5c6cb;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
            border: 1px solid #c3e6cb;
        }
        .links {
            text-align: center;
            margin-top: 20px;
        }
        .links a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 InsecureNotes</h1>
        <p class="subtitle">Crear una cuenta nueva</p>
        <div class="warning-badge">⚠️ Aplicación educativa — Solo uso local</div>

        <?php if ($error): ?>
            <!-- VULN 1: El error puede mostrar información sensible de la BD -->
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

        <!-- VULNERABILIDAD 4: Sin token CSRF en el formulario -->
        <form method="POST" action="registro.php">
            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre" placeholder="Tu nombre completo">

            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" placeholder="correo@ejemplo.com">

            <label for="password">Contraseña</label>
            <!-- VULN 3: Sin requisitos de fortaleza, acepta cualquier contraseña -->
            <input type="password" id="password" name="password" placeholder="Cualquier contraseña sirve...">

            <button type="submit">Registrarse</button>
        </form>

        <div class="links">
            <p>¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a></p>
        </div>
    </div>
</body>
</html>
