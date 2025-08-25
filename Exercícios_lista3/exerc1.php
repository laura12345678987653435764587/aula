<?php
/* 1. Soma dos Elementos de um Vetor
Crie um array com 10 números inteiros aleatórios e utilize um loop para calcular 
a soma de todos os elementos.
 */

$inteiros = [50, 60, 88, 10, 5, 9, 65, 78, 23, 100];
$soma = 0;

for ($i=0; $i < count($inteiros); $i++) { 
   $soma = $soma + $inteiros[$i]; 
}

foreach ($inteiros as $key => $value) {
    $soma = $soma + $inteiros[$key];
}

$soma = array_sum($inteiros);

echo "O valor total da soma é: $soma";

?>