<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio01 de PHP</title>

    <h1>Qual é o seu animal preferido?</h1>
</head>
<body>

<?php

$nomes = array("Gato","Peixe","Cachorro","Passarinho");
var_dump($nomes);

$animaisfavoritos = array("gato","peixe","cachorro","passarinho");

foreach ($animaisfavoritos as $value) {
    echo "$value <br>";
}

for ($x = 1; $x <= 1; $x++) {
    echo " gato: $x <br>";
}

for ($x = 2; $x <= 2; $x++) {
    echo " peixe: $x <br>";
}

for ($x = 3; $x <= 3; $x++) {
    echo " cachorro: $x <br>";
}

for ($x = 4; $x <= 4; $x++) {
    echo " passarinho: $x <br>";
}

$animaisfavoritos = "gato";

switch ($animaisfavoritos) {
    case "gato":
      echo "Seu animal favorito é o gato!";
      break;

    case "peixe":
    echo "Seu animal favorito é o peixe!";
    break;

    case "cachorro":
    echo "Seu animal favorito é o cachorro!";
    break;

   case "passarinho":
    echo "Your favorite color is green!";
    break;

    default:
    echo "Seu animal favorito não é nem o gato, nem o peixe,nem o cachorro, nem o passarinho!";
}
    
    









?>

</body>
</html>