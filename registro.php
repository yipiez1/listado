<?php
$conexion = mysqli_connect("localhost", "root", "", "listado2");

if (isset($_POST['registrarse'])) {
    $usuario     = mysqli_real_escape_string($conexion, $_POST['usuario']);
    $clave       = $_POST['clave'];
    $nombre_real = mysqli_real_escape_string($conexion, $_POST['nombre_real']); // NUEVO
    $apellido_real = mysqli_real_escape_string($conexion, $_POST['apellido_real']); // NUEVO
    
    $check = mysqli_query($conexion, "SELECT * FROM usuarios WHERE usuario = '$usuario'");
    
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Error: El nombre de usuario ya existe.');</script>";
    } else {
        $clave_hash = hash('sha256', $clave);
        $sql = "INSERT INTO usuarios (usuario, clave, nombre_real, apellido_real, rol) VALUES ('$usuario', '$clave_hash', '$nombre_real', '$apellido_real', 0)";
        
        if (mysqli_query($conexion, $sql)) {
            echo "<script>
                alert('Cuenta creada con éxito.');
                window.location = 'login.php'; 
            </script>";
        } else {
            echo "<script>alert('Error al registrar.');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Cuenta</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0; font-family: 'Poppins', sans-serif; height: 100vh;
            display: flex; justify-content: center; align-items: center;
            background: linear-gradient(135deg, #1e0532 0%, #4a0d67 50%, #00d2ff 100%);
            background-size: 200% 200%; animation: gradientMove 15s ease infinite;
        }
        @keyframes gradientMove { 0% {bg-pos:0% 50%} 50% {bg-pos:100% 50%} 100% {bg-pos:0% 50%} }
        form {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2); padding: 40px; border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37); width: 320px; text-align: center; color: white;
        }
        h1 { margin-top: 0; margin-bottom: 20px; }
        input {
            width: 100%; padding: 12px; margin-bottom: 20px; border: none; border-radius: 30px;
            background: rgba(255, 255, 255, 0.15); color: white; outline: none; box-sizing: border-box;
        }
        input:focus { background: rgba(255, 255, 255, 0.25); box-shadow: 0 0 10px rgba(0, 210, 255, 0.5); }
        ::placeholder { color: rgba(255,255,255,0.6); }
        .btn { width: 100%; padding: 12px; border-radius: 30px; border: none; cursor: pointer; font-weight: bold; font-size: 1rem; margin-top: 5px; }
        .btn-save { background: #00d2ff; color: #1e0532; transition: 0.3s; }
        .btn-save:hover { background: white; transform: translateY(-2px); }
        .link-back { display: block; margin-top: 15px; color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.9rem; }
        .link-back:hover { color: white; }
    </style>
</head>
<body>
    <form method="post">
        <h1>Registro</h1>
        <input type="text" name="nombre_real" placeholder="Nombre real" required autocomplete="off">
        <input type="text" name="apellido_real" placeholder="Apellido real" required autocomplete="off">
        <input type="text" name="usuario" placeholder="Usuario" required autocomplete="off">
        <input type="password" name="clave" placeholder="Contraseña" required>
        <button type="submit" name="registrarse" class="btn btn-save">Registrarse</button>
        <a href="login.php" class="link-back">Ya tengo cuenta</a> 
    </form>
</body>
</html>