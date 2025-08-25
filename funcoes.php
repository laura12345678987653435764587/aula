<?php

/* Receber o nome do aluno, suas notas, calcular a média e apresentar
se ele está aprovado ou reprovado */

ExibeStatus(CalMedia(5, 8, 3, 9), "Joaquim");


function CalMedia($n1, $n2, $n3, $n4){
    $media = ($n1 + $n2 + $n3 + $n4) / 4;

    return $media;
}

function ExibeStatus($media, $nome) {
    if ($media >= 5) {
        echo "$nome Aprovado";
    } else {
        echo "$nome Reprovado";
    }
    
}

?>