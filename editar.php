<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 1) {
    header("location: login.php");
    exit();
}

$conexion = mysqli_connect("localhost", "root", "", "listado2");

// Consultar categorías para el formulario
$categorias_query = mysqli_query($conexion, "SELECT id, nombre FROM categorias ORDER BY nombre");
$categorias_data = [];
while ($cat = mysqli_fetch_assoc($categorias_query)) {
    $categorias_data[] = $cat;
}


if (isset($_POST['actualizar'])) {
    $codigo_orig = mysqli_real_escape_string($conexion, $_POST['codigo_original']);
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
    $id_categoria = mysqli_real_escape_string($conexion, $_POST['id_categoria']);
    $precio      = mysqli_real_escape_string($conexion, $_POST['precio']);
    $stock       = mysqli_real_escape_string($conexion, $_POST['stock']);
    
    $sql = "UPDATE productos SET descripcion='$descripcion', id_categoria='$id_categoria', precio='$precio', stock='$stock' WHERE codigo='$codigo_orig'";
    
    if (mysqli_query($conexion, $sql)) {
        echo "<script>
            alert('Producto actualizado con éxito.');
            window.location.href = 'admin.php';
        </script>";
        exit();
    } else {
        echo "<script>alert('Error al actualizar el producto.');</script>";
    }
}

// Obtener datos del producto a editar
if (isset($_GET['cod'])) {
    $cod = mysqli_real_escape_string($conexion, $_GET['cod']);
    $resultado = mysqli_query($conexion, "SELECT * FROM productos WHERE codigo='$cod'");
    $fila = mysqli_fetch_assoc($resultado);
    if (!$fila) {
        header("Location: admin.php");
        exit();
    }
} else {
    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0; font-family: 'Poppins', sans-serif; height: 100vh;
            background: linear-gradient(135deg, #1e0532 0%, #4a0d67 50%, #00d2ff 100%);
            display: flex; justify-content: center; align-items: center; color: white;
        }
        form {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px);
            padding: 40px; border-radius: 20px; width: 320px; border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }
        h2 { text-align: center; margin-top: 0; }
        p { margin: 5px 0; font-size: 0.9rem; opacity: 0.8; }
        input, select { 
            width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 20px; border: none; background: rgba(255,255,255,0.2); 
            color: white; /* Color del texto cuando no está desplegado */
            outline:none; box-sizing: border-box; 
        }
        select { border-radius: 20px; appearance: none; background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3e%3cpath fill='white' d='M10.293 3.293L6 7.586 1.707 3.293A1 1 0 00.293 4.707l5 5a1 1 0 001.414 0l5-5a1 1 0 00-1.414-1.414z'/%3e%3c/svg%3e"); background-repeat: no-repeat; background-position: right 15px center; }
        
        /* Estilo para las opciones del desplegable */
        select option {
            color: black;
        }

        input[readonly] { background: rgba(0,0,0,0.3); cursor: not-allowed; }
        
        .btn { width: 100%; padding: 12px; border-radius: 20px; border: none; background: #00d2ff; font-weight: bold; cursor: pointer; margin-top: 10px; transition: 0.3s;}
        .btn:hover { background: white; transform: translateY(-2px); }
        .cancelar { display: block; text-align: center; margin-top: 15px; color: white; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>
    <form method="post">
        <h2>Editar Producto</h2>
        
        <p>Código</p>
        <input type="text" value="<?php echo $fila['codigo']; ?>" readonly>
        <input type="hidden" name="codigo_original" value="<?php echo $fila['codigo']; ?>">

        <p>Descripción</p>
        <input type="text" name="descripcion" value="<?php echo $fila['descripcion']; ?>" required>
        
        <p>Categoría</p>
        <select name="id_categoria" required>
            <?php foreach ($categorias_data as $cat) {
                $selected = ($cat['id'] == $fila['id_categoria']) ? 'selected' : '';
                echo "<option value='{$cat['id']}' {$selected}>{$cat['nombre']}</option>";
            } ?>
        </select>

        <p>Precio</p>
        <input type="number" step="0.01" name="precio" value="<?php echo $fila['precio']; ?>" required>
        
        <p>Stock</p>
        <input type="number" name="stock" value="<?php echo $fila['stock']; ?>" required>
        
        <input type="submit" name="actualizar" value="Guardar Cambios" class="btn">
        <a href="admin.php" class="cancelar">Cancelar</a>
    </form>
</body>
</html>