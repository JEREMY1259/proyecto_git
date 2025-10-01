<?php
// saludo_v3.php - versión final

$nombre = $_GET['n'] ?? 'amigo';
$hora = (int)date('G');
$saludo = $hora < 12 ? 'Buenos días' : ($hora < 20 ? 'Buenas tardes' : 'Buenas noches');

echo "$saludo, " . htmlspecialchars($nombre) . "!";
?>