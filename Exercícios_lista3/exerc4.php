<?php
/* 4. Dicionário de Alunos e Notas
Crie um array onde as chaves são nomes de alunos e os valores são suas notas.
Utilize um loop para exibir cada aluno e sua respectiva nota.
 */

$vetnotas = [
                "Joaquim" => 6,
                "Maria" => 8,
                "Manoel" => 4,
                "Joaquina"=> 10
];

foreach ($vetnotas as $key => $value) {
    echo "Nota do aluno $key é $value";
}


?>