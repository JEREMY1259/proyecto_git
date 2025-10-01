<?php
// versión 4: mini calculadora de 2 números por GET

$a = @$_GET['a']; // @ evita warning si no existe (solo para ejemplos simples)
$b = @$_GET['b'];

echo is_numeric($a) && is_numeric($b) ? $a + $b : 'usa ?a=2&b=3';
?>