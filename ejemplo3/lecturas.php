<?php

$xml = simplexml_load_file("colores.xml");

if ($xml === false) {
    die("Error: No se pudo cargar el archivo XML.");
}

echo "<h2>Resultado tras parsear el XML:</h2>";

foreach ($xml->color as $color) 
{
    echo "El color " . $color->nombre . " tiene el código hexadecimal " . $color->codigo_hexadecimal . "<br>";
}
?>