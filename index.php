<?php
// versión 2: suma con función y manejo básico de errores

function sumar($x, $y) {
    return is_numeric($x) && is_numeric($y) ? $x + $y : null;
}

$suma = sumar($_GET['a'] ?? 0, $_GET['b'] ?? 0);

echo $suma !== null 
    ? "✅ " . $suma 
    : "❌ Ingresa dos números (ej: ?a=4&b=7)";
?>