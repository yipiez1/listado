<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 1) {
    header("location: login.php");
    exit();
}

$conexion = mysqli_connect("localhost", "root", "", "listado2");

$categorias_query = mysqli_query($conexion, "SELECT id, nombre FROM categorias ORDER BY nombre");
$categorias_options = "";
while ($cat = mysqli_fetch_assoc($categorias_query)) {
    $categorias_options .= "<option value='{$cat['id']}'>{$cat['nombre']}</option>";
}
mysqli_free_result($categorias_query);


if (isset($_POST['guardar'])) {
    $codigo      = mysqli_real_escape_string($conexion, $_POST['codigo']);
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
    $id_categoria = mysqli_real_escape_string($conexion, $_POST['id_categoria']);
    $precio      = mysqli_real_escape_string($conexion, $_POST['precio']);
    $stock       = mysqli_real_escape_string($conexion, $_POST['stock']);
    
    $sql = "INSERT INTO productos (codigo, descripcion, id_categoria, precio, stock) 
            VALUES ('$codigo', '$descripcion', '$id_categoria', '$precio', '$stock')";
            
    if(mysqli_query($conexion, $sql)){
        echo "<script>
            alert('Producto añadido con éxito.');
            window.location.href = 'admin.php';
        </script>";
        exit();
    } else {
        echo "<script>alert('Error: El código ya existe o hubo un problema al insertar.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Añadir Producto</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0; font-family: 'Poppins', sans-serif; height: 100vh;
            background: linear-gradient(135deg, #1e0532 0%, #4a0d67 50%, #00d2ff 100%);
            background-size: 200% 200%; animation: gradientMove 15s ease infinite;
            display: flex; justify-content: center; align-items: center; color: white;
        }
        @keyframes gradientMove { 0% {background-position:0% 50%} 50% {background-position:100% 50%} 100% {background-position:0% 50%} }

        form {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px);
            padding: 40px; border-radius: 20px; width: 320px; border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }
        h2 { text-align: center; margin-top: 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.2); }
        input, select { 
            width: 100%; padding: 12px; margin-bottom: 15px; border-radius: 25px; border: none; background: rgba(255,255,255,0.2); 
            color: white; /* Color del texto cuando no está desplegado */
            outline:none; box-sizing: border-box; 
        }
        select { border-radius: 25px; appearance: none; background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3e%3cpath fill='white' d='M10.293 3.293L6 7.586 1.707 3.293A1 1 0 00.293 4.707l5 5a1 1 0 001.414 0l5-5a1 1 0 00-1.414-1.414z'/%3e%3c/svg%3e"); background-repeat: no-repeat; background-position: right 15px center; }
        ::placeholder { color: rgba(255,255,255,0.6); }

        /* Estilo para las opciones del desplegable */
        select option {
            color: black;
        }
        
        .btn { width: 100%; padding: 12px; border-radius: 20px; border: none; font-weight: bold; cursor: pointer; margin-top: 10px; transition: 0.3s; font-size: 1rem;}
        .btn-save { background: #00d2ff; color: #1e0532; }
        .btn-save:hover { background: white; transform: translateY(-2px); }
        
        .cancelar { display: block; text-align: center; margin-top: 20px; color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.9rem; }
        .cancelar:hover { color: white; }
    </style>
</head>
<body>
    <form method="post">
        <h2>Nuevo Producto</h2>
        
        <input type="text" name="codigo" placeholder="Código" required autocomplete="off">
        <input type="text" name="descripcion" placeholder="Descripción" required autocomplete="off">
        
        <select name="id_categoria" required>
            <option value="" disabled selected>Seleccione Categoría</option>
            <?php echo $categorias_options; ?>
        </select>

        <input type="number" step="0.01" name="precio" placeholder="Precio" required>
        <input type="number" name="stock" placeholder="Stock" required>
        
        <button type="submit" name="guardar" class="btn btn-save">Añadir</button>
        <a href="admin.php" class="cancelar">Cancelar</a>
    </form>
</body>
</html>