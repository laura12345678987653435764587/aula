<?php
/* 2. Contagem de Números Pares
Crie um vetor com 20 números aleatórios entre 1 e 100. 
Utilize um loop para contar quantos números são pares.
 */

 $vetnumeros = [];
 $contapares = 0;

 // Estrutura de repetição para carregar 20 número aleatórios no vetor
 for ($i=0; $i < 20; $i++) { 
    array_push($vetnumeros, rand(1,100));
 }

 //Estrutura de repetição para contar quantos números são pares
 foreach ($vetnumeros as $key => $value) {
    if ($value % 2 == 0 ) {
        $contapares++;
    }
 }

 echo "O total de pares é $contapares";
?>