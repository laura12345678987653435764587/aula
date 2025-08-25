<?php

// Comentário de uma linha

/* 
Comentário de várias linhas

Em TODOS os finais de comando é necessário utilizar o ponto e vírgula (;)

*/

$nomedavariavel; //cria uma variável - quando ela é criada no ínicio do código
                // ela ganha o nome de váriavel global

$nomedavariavel = 10; // atribuição de valores na variável - se utiliza o (=)
$nomedavariavel = "texto"; // todo o valor texto no PHP precisa estar entre aspas ('') ou ("") 
const varconstante = 10; // variável constante

$nomevetor = [10,5,8,7,55]; // criação e atribuição de valor a um vetor no formato de lista
// Os vetores tem índice que começa em 0 e vai até n...
echo $nomevetor[0]; // nesse caso mostra na tela o valor 0 do vetor acima;

if ($nomedavariavel == "texto") { //ESTRUTURA CONDICIONAL SIMPLES
    echo $nomedavariavel; // executa esse código se a condição for verdadeira (true)
}

if ($nomedavariavel == "texto") { // ESTRUTURA CONDICIONAL COMPOSTA (true/false)
    echo $nomedavariavel; // executa esse código se a condição for verdadeira (true)
} else {
    echo "O valor não é correspondente!"; //executa aqui se a condição for falsa (false)
}

/* ESTRUTURAS DE REPETIÇÃO */
$a = 0;
$nomevetor = [10,5,8,7,55,4];
//WHILE - repete enquanto a condição for verdadeira
while ($a <= 10) { 
    echo "<br>Contagem: $a <br>";
    echo "Valores do vetor: " . $nomevetor[$a];

    $a = $a + 1; // contador de valores
    /* $a+= 1;
       $a++;   incremento de 1 a cada ciclo repetição*/
}

$nomevetor = [10,5,8,7,55,4,99];
/* FOREACH - repete de acordo com quantidade de elementos de um vetor */
foreach ($nomevetor as $key => $value) {
    echo "<br>Key = $key";
    echo "Valor = $value<br>";
}

/* FOR - repete de acordo com uma condição */
for ($i=0; $i <= 10; $i++) { 
    echo "Contagem do for: $i<br>";
}

/* CRIAÇÃO DE DICIONÁRIOS
    O DICIONÁRIO É VETOR QUE UTILIZA UMA CHAVE PARA IDENTIFICAR OS DADOS ARMAZENADOS
*/
$dicionario = [
    "nome" => "Joaquim",
    "cidade" => "Bauru",
    "idade" => 25,
    "status" => false,
    "salario" => 1312.54,
    1 => "exemplo"
];

/* PARA IMPRIMIR UM DICIONÁRIO OU VETOR NA TELA, PODE-SE UTILIZAR OS COMANDOS
    PRINT_R E VAR_DUMP
*/
print_r($dicionario); // imprime os valores na tela
var_dump($dicionario); // imprime os valores e identifica os tipos de dados de cada um

/* FUNÇÕES PARA UTILIZAR COM VETORES */
$vet = [15, 10, 5];

/* ARRAY PUSH - ADICIONA VALORES NO FINAL DO VETOR */
array_push($vet, 35, 23, 32 ); //sintaxe array_push(vetor a ser adicionado, valores, valores)

/* ARRAY REVERSE - INVERTE A ORDEM DOS DADOS DOS VETOR */
array_reverse($vet);

/* ARRAY SUM — Calcula a soma dos elementos de um array */
array_sum($vet);

/* COUNT — Conta todos os elementos de um array*/
count($vet);

/* SORT - Ordena os valores do array em ordem ascendente, modificando o array. */
sort($vet);


/* FUNÇÕES 
UMA FUNÇÃO CORRESPONDE A CONSTRUÇÃO DE UM ALGORITMO QUE PODE SER
REUTILIZADO. UMA FUNÇÃO TEM A POSSIBILIDADE DE RECEBER DADOS (PARÂMETROS)
E DEVOLVER VALORES. */

/* Conceito mais simples - resolve tudo dentro da função */
function VerificacaoAprovado() {
    $nota = 5;

    if ($nota >= 5) {
        echo "Aluno Aprovado";
    } else {
        echo "Aluno Reprovado";
    }
}

/* Conceito de função que recebe dados externos */
function VerificaAprovadoRecebendoNota($nota){
    
    if ($nota >= 5) {
        echo "Aluno Aprovado";
    } else {
        echo "Aluno Reprovado";
    }
}

/* Conceito de função de recebe e envia dados (+completo)*/
function VerificaAprovadoRecebendoEnviandoDados($nota, $nome) {
    if ($nota >= 5) {
        echo "Estudante $nome - Aprovado";
        $dados = "Estudante $nome - Aprovado";
    } else {
        echo "Estudante $nome - Reprovado";
        $dados = "Estudante $nome - Reprovado";
    }
    return $dados;
}

/* Chamada de função sem dados e sem devolver valores */
VerificacaoAprovado();

/* Chamada de função com passagem de parâmetros */
VerificaAprovadoRecebendoNota(8);

/* Chamade função passando parâmetros e recebendo dados */
$status = VerificaAprovadoRecebendoEnviandoDados(7, "Joaquim");

?>