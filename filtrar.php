<?php
session_start();
// Si no hay sesión, redirige al login
if (!isset($_SESSION['usuario'])) {
    header("location: login.php");
    exit();
}

$conexion = mysqli_connect("localhost", "root", "", "listado2");

$termino_busqueda = "";
$productos = null;
$n_resultados = 0;

// 1. Manejar la solicitud de búsqueda
if (isset($_GET['buscar']) && !empty($_GET['termino'])) {
    
    $termino_busqueda = mysqli_real_escape_string($conexion, $_GET['termino']);
    
    $consulta_sql = "
        SELECT 
            p.codigo, 
            p.descripcion, 
            c.nombre AS categoria, 
            p.precio, 
            p.stock 
        FROM productos p
        JOIN categorias c ON p.id_categoria = c.id
        WHERE p.descripcion LIKE '%$termino_busqueda%'
		WHERE c.nombre LIKE '%$termino_busqueda%'
        ORDER BY p.codigo";
        
    $productos = mysqli_query($conexion, $consulta_sql);
    
    if ($productos) {
        $n_resultados = mysqli_num_rows($productos);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscar Productos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0; font-family: 'Poppins', sans-serif; min-height: 100vh;
            background: linear-gradient(135deg, #1e0532 0%, #4a0d67 50%, #00d2ff 100%);
            background-size: 200% 200%; animation: gradientMove 15s ease infinite;
            display: flex; justify-content: center; align-items: flex-start; padding-top: 50px; color: white;
        }
        @keyframes gradientMove { 0% {background-position:0% 50%} 50% {background-position:100% 50%} 100% {background-position:0% 50%} }
        
        .container {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2); padding: 40px; border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37); width: 95%; max-width: 1000px; margin-bottom: 50px;
        }
        
        h1 { margin-top: 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.2); }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;}
        
        /* Estilo para el formulario de búsqueda */
        .search-form { display: flex; gap: 10px; margin-bottom: 20px; align-items: center; }
        .search-form input[type="text"] {
            padding: 10px 15px; border-radius: 20px; border: none; background: rgba(255,255,255,0.2); color: white; outline: none; flex-grow: 1; max-width: 400px;
        }
        .search-form button {
            padding: 10px 20px; border-radius: 20px; border: none; font-weight: bold; cursor: pointer; background: #00d2ff; color: #1e0532; transition: 0.2s;
        }
        .search-form button:hover { background: #fff; transform: translateY(-2px); }

        /* Estilos de tabla */
        table { width: 100%; border-collapse: collapse; background: rgba(0,0,0,0.2); border-radius: 10px; overflow: hidden; margin-top: 20px;}
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); font-size: 0.9rem;}
        th { background: rgba(0,210,255,0.2); text-transform: uppercase; }
        
        /* Botones de navegación */
        .btn { padding: 10px 20px; border-radius: 20px; border: none; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block; text-align: center; transition: 0.2s;}
        .logout { float: right; background: #ff4b4b; color: white; font-size: 0.8rem; padding: 8px 15px; margin-left: 10px;}
        .back-link { color: white; text-decoration: none; font-size: 0.9rem; margin-right: 20px; }
    </style>
</head>
<body>
    <div class="container">
        
        <div class="top-bar">
            <div>
                <a href="inicio.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Volver al menú</a>
            </div>
        </div>

        <h1>Búsqueda de Productos</h1>
        
        <form method="GET" action="filtrar.php" class="search-form">
            <input type="text" name="termino" placeholder="Buscar por nombre o descripción..." value="<?php echo htmlspecialchars($termino_busqueda); ?>" required>
            <button type="submit" name="buscar"><i class="fa-solid fa-magnifying-glass"></i> Buscar</button>
        </form>
        
        <?php if (isset($_GET['buscar'])): ?>
            <h2>Resultados (<?php echo $n_resultados; ?> encontrados)</h2>
            
            <?php if ($n_resultados > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Descripción</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($prod = mysqli_fetch_assoc($productos)): ?>
                        <tr>
                            <td><?php echo $prod['codigo']; ?></td>
                            <td><?php echo $prod['descripcion']; ?></td>
                            <td><?php echo $prod['categoria']; ?></td>
                            <td><?php echo $prod['precio']; ?>€</td>
                            <td><?php echo $prod['stock']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php mysqli_free_result($productos); ?>
            <?php else: ?>
                <p>No se encontraron productos que coincidan con "<?php echo htmlspecialchars($termino_busqueda); ?>".</p>
            <?php endif; ?>
            
        <?php else: ?>
            <p>Introduce un término de búsqueda para comenzar.</p>
        <?php endif; ?>
        
    </div>
</body>
</html>
<?php
mysqli_close($conexion);
?>