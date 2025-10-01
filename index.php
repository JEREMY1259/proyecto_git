<?php
// ejemplo_v3.php
// Versión 3: saludo personalizado (modo consola)

echo "¿Cómo te llamas? ";
$nombre = trim(fgets(STDIN));

echo "\n¡Hola, " . ucfirst($nombre) . "!\n";
echo "Hoy es: " . date("d/m/Y") . "\n";
echo "Gracias por probar la versión 3 :v\n";
?>