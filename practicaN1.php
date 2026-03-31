<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Uso de Foreach</title>
</head>
<body>
      <h1> Ejemplo de uso de Foreach</h1>

      <?php
           $equipo = array("portero" => "Cech", "defensa" => "Terry ", "medio"  => " Lamparad", "delantero"=> "Torres");
           foreach ($equipo as $posicion => $jugador) {
           echo "El " . $jugador . " es " . $posicion . "<br>";
           }
      ?>
</body>
</html>