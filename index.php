<?php
// archivo: suma_segura.php

$a = $_GET['a'] ?? 0;
$b = $_GET['b'] ?? 0;

if (is_numeric($a) && is_numeric($b)) {
    echo "Resultado: " . ($a + $b);
} else {
    echo "Error: ambos valores deben ser números.";
}
?>