<?php
/* 
3. Inversão de um Vetor
Criar 5 variáveis e adicione números a elas, armazene-os em um array 
e depois exiba os números na ordem inversa. */

$v1 = 15;
$v2 = 18;
$v3 = 22;
$v4 = 45;
$v5 = 87;

$vetvar = [];
array_push($vetvar, $v1, $v2, $v3, $v4, $v5);
print_r(array_reverse($vetvar));

?>