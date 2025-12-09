<?php
session_start();

if (isset($_GET['logout']) && $_GET['logout'] == 'true') {
    $_SESSION = array();
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    header("location: login.php");
    exit();
}

if (!isset($_SESSION['usuario'])) {
    header("location: login.php"); 
    exit();
}

$nombre_usuario = $_SESSION['nombre_completo'] ?? $_SESSION['usuario'];
$rol_id = $_SESSION['rol'] ?? 0;
$rol_texto = ($rol_id == 1) ? 'Administrador' : 'Cliente';

$es_admin = ($rol_id == 1); 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0; font-family: 'Poppins', sans-serif; height: 100vh;
            background: linear-gradient(135deg, #1e0532 0%, #4a0d67 50%, #00d2ff 100%);
            display: flex; justify-content: center; align-items: center; color: white;
            flex-direction: column;
        }
        .menu-box {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2); padding: 40px 60px; border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37); width: 350px; text-align: center;
        }
        h1 { margin-top: 0; font-weight: 700; letter-spacing: 1px; margin-bottom: 10px; }
        .saludo { font-size: 1.2rem; margin-bottom: 30px; opacity: 0.9; }
        .btn {
            display: block; width: 100%; padding: 15px; border: none; border-radius: 30px;
            font-weight: 700; font-size: 1rem; cursor: pointer; margin-top: 20px;
            transition: transform 0.2s, box-shadow 0.2s; text-decoration: none; box-sizing: border-box;
        }
        .btn-admin { background: #ffae00; color: #1e0532; margin-bottom: 20px; } 
        .btn-productos { background: #00d2ff; color: #1e0532; }
        .btn-productos:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0, 210, 255, 0.4); background: #fff; }
        .btn-logout { background: transparent; border: 2px solid #ff4b4b; color: #ff4b4b; margin-top: 15px; }
        .btn-logout:hover { background: rgba(255, 75, 75, 0.1); color: white; border-color: white; }
        .nombre-rol { font-size: 0.9rem; opacity: 0.7; }
    </style>
</head>
<body>
    <div class="menu-box">
        <h1>Bienvenido</h1>
        <div class="saludo">
            <?php echo htmlspecialchars($nombre_usuario); ?> - <?php echo htmlspecialchars($rol_texto); ?>
        </div>

        <?php if ($es_admin): ?>
            <a href="admin.php" class="btn btn-admin">Panel de Administración</a>
        <?php endif; ?>

        <a href="productos.php" class="btn btn-productos">Ver Listado de Productos</a>

        <a href="inicio.php?logout=true" class="btn btn-logout">Cerrar Sesión</a>
    </div>
</body>
</html>