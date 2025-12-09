<?php
session_start();
header('Content-Type: application/json');

require 'conectar.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['usuario']) || !isset($data['clave'])) {
    echo json_encode(['success' => false, 'message' => 'Faltan datos.']);
    exit;
}

$usuario_ingresado = $data['usuario'];
$clave_ingresada   = $data['clave'];

try {
    $bd = conectar("listado2");

    if ($bd) {
        $stmt = $bd->prepare("SELECT usuario, clave, nombre_real, apellido_real, rol FROM usuarios WHERE usuario = :usuario");
        $stmt->bindParam(':usuario', $usuario_ingresado);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $clave_hash_calculada = hash('sha256', $clave_ingresada);

            if ($clave_hash_calculada === $user['clave']) {
                
                // --- TUS VARIABLES DE SESIÓN ORIGINALES ---
                $_SESSION['usuario'] = $user['usuario'];
                // Concatenación exacta como la tenías
                $_SESSION['nombre_completo'] = $user['nombre_real'] . ' ' . $user['apellido_real']; 
                $_SESSION['rol']     = $user['rol'];
                
                // Respondemos éxito al frontend
                echo json_encode(['success' => true, 'redirect' => 'inicio.php']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Contraseña incorrecta.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => "El usuario '$usuario_ingresado' no existe."]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => "Error de conexión a la BD."]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => "Error del servidor."]);
}
?>