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

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 1) {
    header("location: login.php"); 
    exit();
}

$conexion = mysqli_connect("localhost", "root", "", "listado2");

$nombre_usuario = $_SESSION['nombre_completo'] ?? $_SESSION['usuario'];
$rol_id = $_SESSION['rol'] ?? 0;
$rol_texto = ($rol_id == 1) ? 'Administrador' : 'Cliente';

$termino_busqueda = $_GET['busqueda'] ?? '';
$where_clause = '';

if (!empty($termino_busqueda)) {
    $termino_seguro = mysqli_real_escape_string($conexion, $termino_busqueda);
    
    // MODIFICADO: Se añade "OR c.nombre LIKE..." al final
    $where_clause = " WHERE p.descripcion LIKE '%$termino_seguro%' 
                      OR p.codigo LIKE '%$termino_seguro%' 
                      OR c.nombre LIKE '%$termino_seguro%' ";
}

$columnas_validas = ['codigo', 'descripcion', 'categoria', 'precio', 'stock'];
$ordenar_por = 'codigo';
$direccion = 'ASC';

if (isset($_GET['sort']) && in_array($_GET['sort'], $columnas_validas)) {
    $ordenar_por = $_GET['sort'];
    if (isset($_GET['dir']) && ($_GET['dir'] == 'ASC' || $_GET['dir'] == 'DESC')) {
        $direccion = $_GET['dir'];
    } else {
        $direccion = 'ASC';
    }
}
$columna_sql = ($ordenar_por == 'categoria') ? 'c.nombre' : 'p.' . $ordenar_por;

$resultado_total = mysqli_query($conexion, "SELECT COUNT(*) AS total FROM productos p JOIN categorias c ON p.id_categoria = c.id {$where_clause}");
$fila_total = mysqli_fetch_assoc($resultado_total);
$n_filas_totales = $fila_total['total'];


$pagina = 10;
if (isset($_GET['items'])) {
    $items_por_pagina = (int)$_GET['items'];
    if (in_array($items_por_pagina, [5, 10, 20])) {
        $pagina = $items_por_pagina;
    }
}
$items_actual = $pagina;

$ultimo_inicio = max(0, $n_filas_totales - $pagina);

$reset_inicio = false;
if (isset($_SESSION['items_per_page']) && $_SESSION['items_per_page'] != $pagina) {
    $reset_inicio = true; 
}
$_SESSION['items_per_page'] = $pagina;

if (isset($_SESSION['inicio']) && empty($termino_busqueda) && !$reset_inicio) { 
    $inicio = $_SESSION['inicio'];
} else {
    $inicio = 0;
}
$_SESSION['inicio'] = $inicio;


if (isset($_POST['move'])) {
    $move = $_POST['move'];
    if ($move == 'primero') {
        $inicio = 0;
    } elseif ($move == 'anterior') {
        $inicio = max(0, $inicio - $pagina);
    } elseif ($move == 'siguiente') {
        $inicio = min($n_filas_totales, $inicio + $pagina);
    } elseif ($move == 'ultimo') {
        $inicio = $ultimo_inicio;
    }
    $_SESSION['inicio'] = $inicio;
    
    $params = http_build_query(['sort' => $ordenar_por, 'dir' => $direccion, 'busqueda' => $termino_busqueda, 'items' => $pagina]);
    header("Location: admin.php?" . $params); 
    exit();
}

$eliminado_exitoso = false;
if (isset($_POST['borrar_masivo'])) {
    if (!empty($_POST['marcados'])) {
        $codigos = $_POST['marcados']; 
        $lista_segura = array_map(function($c) use ($conexion) {
            return "'" . mysqli_real_escape_string($conexion, $c) . "'";
        }, $codigos);
        $cadena_in = implode(',', $lista_segura);
        
        if (mysqli_query($conexion, "DELETE FROM productos WHERE codigo IN ($cadena_in)")) {
            $eliminado_exitoso = true;
        }
    }
    header("Location: admin.php" . ($eliminado_exitoso ? "?success=deleted" : ""));
    exit();
}

if (isset($_POST['delete_single']) && isset($_POST['codigo_eliminar'])) {
    $codigo_eliminar = mysqli_real_escape_string($conexion, $_POST['codigo_eliminar']);
    $sql_delete = "DELETE FROM productos WHERE codigo = '$codigo_eliminar'";
    
    if (mysqli_query($conexion, $sql_delete)) {
        header("Location: admin.php?success=single_deleted");
        exit();
    }
}


$mensaje_confirmacion = '';
if (isset($_GET['success']) && $_GET['success'] == 'deleted') {
    $mensaje_confirmacion = "<script>alert('Productos eliminados con éxito.'); window.history.replaceState({}, document.title, 'admin.php');</script>";
}
if (isset($_GET['success']) && $_GET['success'] == 'single_deleted') {
    $mensaje_confirmacion = "<script>alert('Producto eliminado con éxito.'); window.history.replaceState({}, document.title, 'admin.php');</script>";
}

$consulta_sql = "
    SELECT 
        p.codigo, 
        p.descripcion, 
        c.nombre AS categoria, 
        p.precio, 
        p.stock 
    FROM productos p
    JOIN categorias c ON p.id_categoria = c.id
    {$where_clause}
    ORDER BY {$columna_sql} {$direccion}
    LIMIT {$pagina} OFFSET {$inicio}";
    
$productos = mysqli_query($conexion, $consulta_sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin - Inventario</title>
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
        .saludo-user { font-size: 1.1rem; opacity: 0.8; }
        
        table { width: 100%; border-collapse: collapse; background: rgba(0,0,0,0.2); border-radius: 10px; overflow: hidden; margin-top: 20px;}
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); font-size: 0.9rem;}
        th { background: rgba(0,210,255,0.2); text-transform: uppercase; }
        
        .btn { padding: 10px 20px; border-radius: 20px; border: none; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block; text-align: center; transition: 0.2s;}
        .btn-add { background: #00d2ff; color: #1e0532; font-size: 1rem; padding: 12px 25px; margin-right: 10px;}
        .btn-del { background: #ff4b4b; color: white; font-size: 0.9rem; padding: 10px 20px;}
        .logout { background: #ff4b4b; color: white; font-size: 0.8rem; padding: 8px 15px; margin-left: 10px;}
        .btn-back { background: #ffae00; color: #1e0532; font-size: 0.9rem; padding: 8px 15px; } 
        
        .search-form { display: flex; gap: 10px; align-items: center; margin-bottom: 20px; }
        .search-form input[type="text"] {
            padding: 10px 15px; border-radius: 20px; border: none; background: rgba(255,255,255,0.2); color: white; outline: none; flex-grow: 1; max-width: 400px;
        }
        .search-form button {
            padding: 10px 20px; border-radius: 20px; border: none; font-weight: bold; cursor: pointer; background: #00d2ff; color: #1e0532; transition: 0.2s;
        }
        .search-form button:hover { background: #fff; transform: translateY(-2px); }

        .sortable { cursor: pointer; text-decoration: none; color: white; display: flex; align-items: center; justify-content: space-between;}
        .sort-indicator { margin-left: 8px; font-size: 0.7em; }

        .action-cell {
            display: flex;
            gap: 5px; 
            align-items: center;
        }

        .btn-edit { 
            background: #ffae00; 
            color: #1e0532; 
            font-size: 0.8rem; 
            padding: 8px 15px; 
            border-radius: 10px; 
        }
        .btn-edit:hover {
            background: #ffc107;
        }

        .btn-icon {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 35px;
            height: 35px;
            padding: 0;
            border: none;
            border-radius: 10px; 
            background: #ff4b4b; 
            cursor: pointer;
            transition: 0.2s;
            text-decoration: none;
        }
        .btn-icon img {
            width: 20px; 
            height: 20px;
            display: block;
        }
        .btn-icon:hover {
            background: #fff;
            transform: translateY(-1px);
        }

        .navegar {
            background: #ffae00; 
            color: #1e0532; 
            padding: 10px 15px; 
            border: none; 
            border-radius: 25px; 
            font-weight: bold; 
            cursor: pointer; 
            transition: 0.2s;
            margin: 5px 0;
            white-space: nowrap;
        }
        .navegar:hover {
            background: #ffc107;
            transform: translateY(-1px);
        }
        
        .paginacion-select { 
            background: rgba(255, 255, 255, 0.2); 
            color: white; /* Color del texto cuando no está desplegado */
            padding: 8px 12px; 
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            appearance: none;
            cursor: pointer;
            font-weight: bold;
        }
        
        .paginacion-select option {
            color: black; /* Color del texto en el menú desplegable (opciones) */
        }
    </style>
</head>
<body>
    <?php echo $mensaje_confirmacion; ?>

    <div class="container">
        <div class="top-bar">
            <div>
                 <a href="inicio.php" class="btn btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Volver al Menú
                </a>
            </div>
            <div class="saludo-user">
                Bienvenido <?php echo htmlspecialchars($nombre_usuario); ?> - <?php echo htmlspecialchars($rol_texto); ?>
            </div>
            <div>
                <a href="admin.php?logout=true" class="btn logout">Cerrar Sesión</a>
            </div>
        </div>
        
        <h1>Panel de Administración</h1>
        
        <form method="GET" action="admin.php" class="search-form">
            <input type="text" name="busqueda" placeholder="Buscar por código o descripción..." value="<?php echo htmlspecialchars($termino_busqueda); ?>">
            <button type="submit">
                <i class="fa-solid fa-magnifying-glass"></i> Buscar
            </button>
            <a href="admin.php" class="btn btn-add" style="padding: 10px 15px; margin-right: 0;">Mostrar Todo</a>
        </form>
        <form method="POST" action="admin.php?sort=<?php echo $ordenar_por; ?>&dir=<?php echo $direccion; ?>&busqueda=<?php echo urlencode($termino_busqueda); ?>&items=<?php echo $pagina; ?>">
            
            <div class="top-bar">
                <div>
                    <a href="añadir.php" class="btn btn-add"><i class="fa-solid fa-plus"></i> Añadir Nuevo Producto</a>
                </div>
                <div>
                    <button type="submit" name="borrar_masivo" class="btn btn-del" onclick="return confirm('¿Seguro que quieres borrar los productos seleccionados?')">
                         <i class="fa-solid fa-trash"></i> Borrar Marcados
                    </button>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 40px; text-align: center;">
                            <input type="checkbox" id="select-all" style="width: 18px; height: 18px; cursor: pointer;">
                        </th>
                        <?php
                        $cols = ['codigo', 'descripcion', 'categoria', 'precio', 'stock'];
                        $titles = ['Código', 'Descripción', 'Categoría', 'Precio', 'Stock'];

                        foreach (array_combine($cols, $titles) as $col => $title) {
                            $nueva_direccion = ($ordenar_por == $col && $direccion == 'ASC') ? 'DESC' : 'ASC';
                            $indicador = ($ordenar_por == $col) ? 
                                         ($direccion == 'ASC' ? '<i class="fa-solid fa-caret-up sort-indicator"></i>' : '<i class="fa-solid fa-caret-down sort-indicator"></i>') : '';
                            
                            echo "<th>";
                            echo "<a href='admin.php?sort={$col}&dir={$nueva_direccion}&busqueda={$termino_busqueda}&items={$pagina}' class='sortable'>";
                            echo "{$title} {$indicador}";
                            echo "</a>";
                            echo "</th>";
                        }
                        ?>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $n_resultados_tabla = mysqli_num_rows($productos);
                    if ($n_resultados_tabla > 0):
                        while ($prod = mysqli_fetch_assoc($productos)) { ?>
                        <tr>
                            <td style="text-align: center;">
                                <input type="checkbox" name="marcados[]" value="<?php echo $prod['codigo']; ?>" class="product-checkbox" style="width: 18px; height: 18px; cursor: pointer;">
                            </td>
                            <td><strong><?php echo $prod['codigo']; ?></strong></td>
                            <td><?php echo $prod['descripcion']; ?></td>
                            <td><?php echo $prod['categoria']; ?></td>
                            <td><?php echo $prod['precio']; ?>€</td>
                            <td><?php echo $prod['stock']; ?></td>
                            <td class="action-cell">
                                <a href="editar.php?cod=<?php echo $prod['codigo']; ?>" class="btn btn-edit">Editar</a>
                                
                                <form method="POST" onsubmit="return confirmDelete('<?php echo $prod['codigo']; ?>')">
                                    <input type="hidden" name="delete_single" value="1">
                                    <input type="hidden" name="codigo_eliminar" value="<?php echo $prod['codigo']; ?>">
                                    <button type="submit" class="btn-icon">
                                        <img src="compartimiento.png" alt="Eliminar">
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php } 
                    else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">
                                <?php echo empty($termino_busqueda) ? 'No hay productos registrados.' : 'No se encontraron resultados para "'.htmlspecialchars($termino_busqueda).'".'; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </form>
        
        <?php if (empty($termino_busqueda) || $n_filas_totales > $pagina): ?>
        <div class="navegacion">
            <table>
                <tr>
                    <?php 
                    include 'pasarpagina.php'; 
                    ?>
                </tr>
            </table>
        </div>
        <?php endif; ?>

    <script>
        function confirmDelete(codigo) {
            return confirm('¿Estás seguro de que quieres eliminar el producto con código ' + codigo + '?');
        }

        document.addEventListener('DOMContentLoaded', function() {
            const selectAllCheckbox = document.getElementById('select-all');
            const productCheckboxes = document.querySelectorAll('.product-checkbox');
            const itemsSelect = document.getElementById('items-per-page');
            const currentParams = new URLSearchParams(window.location.search);

            selectAllCheckbox.addEventListener('change', function() {
                productCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
            });

            productCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    if (!this.checked) {
                        selectAllCheckbox.checked = false;
                    } else {
                        const allChecked = Array.from(productCheckboxes).every(cb => cb.checked);
                        selectAllCheckbox.checked = allChecked;
                    }
                });
            });

            if (itemsSelect) {
                itemsSelect.addEventListener('change', function() {
                    currentParams.set('items', this.value);
                    currentParams.set('inicio', 0);
                    window.location.search = currentParams.toString();
                });
            }
        });
    </script>
        
    </div>

</body>
</html>
<?php
mysqli_close($conexion);
?>