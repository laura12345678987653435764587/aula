<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Somar</title>
</head>
<body>
    <h1>Calculadora de soma</h1>
    <p>Digite os valores nos campos abaixo para poder obter 
        o resultada da soma de todos os números.
    </p>
    <form action="" method="get">
        <input type="number" name="n1" id=""><br>
        <input type="number" name="n2" id=""><br>
        <input type="number" name="n3" id=""><br>
        <input type="number" name="n4" id=""><br>
        <input type="submit" value="Somar"><br>
    </form>
</body>
</html>

<?php
// Exibe o conteúdo na tela da variável $_POST
//print_r($_POST);
$n1 = $_GET["n1"];
$n2 = $_GET["n2"];
$n3 = $_GET["n3"];
$n4 = $_GET["n4"];
$total = $n1 + $n2 + $n3 + $n4;

echo "<h1>Resultado da soma = $total</h1>";

//como resolvar mais rápido
echo "<h1>Resultado = " . array_sum($_GET) . "</h1>";
?>