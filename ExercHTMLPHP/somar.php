<?php

$total = array_sum($_POST);

session_start(); // Inicializa uma sessão no site

// cria e armazena no vetor $_SESSION o valor da soma
$_SESSION['resposta'] = "<h1>Resultado da soma = " . $total . "</h1>";

//comando de redirecionamento no PHP
header("Location: dadosseparados.php");

?>