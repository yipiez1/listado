<?php
$ordenar_por = $_GET['sort'] ?? 'codigo';
$direccion = $_GET['dir'] ?? 'ASC';
$items_actual = $_GET['items'] ?? 10;
$termino_busqueda = $_GET['busqueda'] ?? '';

$current_file = basename($_SERVER['PHP_SELF']);

// Controles de Artículos por Página
echo "<td>";
    echo "<select id='items-per-page' class='paginacion-select' onchange=\"window.location.href='{$current_file}?sort={$ordenar_por}&dir={$direccion}&busqueda={$termino_busqueda}&items=' + this.value\">";
        echo "<option value='5' " . ($items_actual == 5 ? 'selected' : '') . ">5 Artículos</option>";
        echo "<option value='10' " . ($items_actual == 10 ? 'selected' : '') . ">10 Artículos</option>";
        echo "<option value='20' " . ($items_actual == 20 ? 'selected' : '') . ">20 Artículos</option>";
    echo "</select>";
echo "</td>";


if ($inicio > 0) {
	echo "<td>";
		echo "<form action='{$current_file}?sort={$ordenar_por}&dir={$direccion}&items={$items_actual}&busqueda={$termino_busqueda}' method='post'><input type='hidden' name='move' id='move' value='primero'>";
		echo "<button class='navegar' type='submit'><i class='fa-solid fa-angles-left'></i> PRIMERO</button>"; 
		echo "</form>";
	echo "</td>";
	echo "<td>";
		echo "<form action='{$current_file}?sort={$ordenar_por}&dir={$direccion}&items={$items_actual}&busqueda={$termino_busqueda}' method='post'><input type='hidden' name='move' id='move' value='anterior'>";
		echo "<button class ='navegar' type='submit'><i class='fa-solid fa-angle-left'></i> ANTERIOR</button>";
		echo "</form>";
	echo "</td>";		
} else {
    echo "<td></td><td></td>";
}

$pagina_actual = floor($inicio / $pagina) + 1;
$total_paginas = ceil($n_filas_totales / $pagina);

echo "<td style='padding: 5px 15px; border: none; color: rgba(255,255,255,0.8);'>Página {$pagina_actual} de {$total_paginas}</td>";


if ($inicio < $ultimo_inicio) {
	echo "<td>";
		echo "<form action='{$current_file}?sort={$ordenar_por}&dir={$direccion}&items={$items_actual}&busqueda={$termino_busqueda}' method='post'><input type='hidden' name='move' id='move' value='siguiente'>";
		echo "<button class='navegar' type='submit'>SIGUIENTE <i class='fa-solid fa-angle-right'></i></button>";
		echo "</form>";
	echo "</td>";
	echo "<td>";
		echo "<form action='{$current_file}?sort={$ordenar_por}&dir={$direccion}&items={$items_actual}&busqueda={$termino_busqueda}' method='post'><input type='hidden' name='move' id='move' value='ultimo'>";
		echo "<button class='navegar' type='submit'>ÚLTIMO <i class='fa-solid fa-angles-right'></i></button>"; 
		echo "</form>";
	echo "</td>";
} else {
    echo "<td></td><td></td>";
}
?>