<?php
session_start();
// Tu comprobación original para redirigir si ya está logueado
if (isset($_SESSION['usuario'])) {
    header("location: inicio.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    
    <style>
        /* TUS ESTILOS ORIGINALES */
        body {
            margin: 0; padding: 0; font-family: 'Poppins', sans-serif; height: 100vh;
            display: flex; justify-content: center; align-items: center;
            background: linear-gradient(135deg, #1e0532 0%, #4a0d67 50%, #00d2ff 100%);
            background-size: 200% 200%; animation: gradientMove 15s ease infinite;
        }
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        form {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2); padding: 40px; border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37); width: 320px; text-align: center; color: white;
        }
        h1 { margin-top: 0; margin-bottom: 25px; }
        .error {
            background: #ff4b4b; color: white; padding: 10px; border-radius: 5px; margin-bottom: 20px;
            font-size: 0.9rem; display: none; /* Oculto inicialmente */
        }
        input {
            width: 100%; padding: 12px; margin-bottom: 20px; border: none; border-radius: 30px;
            background: rgba(255, 255, 255, 0.15); color: white; outline: none; 
            box-sizing: border-box; transition: 0.3s ease;
        }
        input:focus { background: rgba(255, 255, 255, 0.25); box-shadow: 0 0 10px rgba(0, 210, 255, 0.5); }
        ::placeholder { color: rgba(255, 255, 255, 0.5); }
        .btn {
            width: 100%; padding: 12px; border: none; border-radius: 30px;
            font-weight: 700; font-size: 1rem; cursor: pointer; margin-top: 10px;
            transition: transform 0.2s, box-shadow 0.2s; text-decoration: none; display: inline-block; box-sizing: border-box;
        }
        .btn-login { background: #00d2ff; color: #1e0532; }
        .btn-login:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0, 210, 255, 0.4); background: #fff; }
        .btn-register { background: transparent; border: 2px solid #00d2ff; color: #00d2ff; margin-top: 15px; }
        .btn-register:hover { background: rgba(0, 210, 255, 0.1); color: white; border-color: white; }
    </style>
</head>
<body>
    <form id="loginForm">
        <h1>Iniciar Sesión</h1>
        
        <div id="msgError" class="error"></div>

        <input type="text" id="usuario" name="usuario" placeholder="Usuario" required autocomplete="off">
        <input type="password" id="clave" name="clave" placeholder="Contraseña" required>
        
        <button type="submit" class="btn btn-login">
            Iniciar Sesión
        </button>
        
        <a href="registro.php" class="btn btn-register">
            Crear Cuenta
        </a>
    </form>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault(); // Evitamos que recargue la página

            const usuario = document.getElementById('usuario').value;
            const clave = document.getElementById('clave').value;
            const msgError = document.getElementById('msgError');

            // Limpiamos mensajes previos
            msgError.style.display = 'none';
            msgError.innerText = '';

            try {
                const response = await fetch('login_api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ usuario: usuario, clave: clave })
                });

                const data = await response.json();

                if (data.success) {
                    // Login correcto: Redirigimos igual que antes
                    window.location.href = data.redirect;
                } else {
                    // Error: Mostramos el mensaje
                    msgError.innerText = data.message;
                    msgError.style.display = 'block';
                }
            } catch (error) {
                msgError.innerText = 'Error de conexión';
                msgError.style.display = 'block';
            }
        });
    </script>
</body>
</html>