<?php
    session_start();
?>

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
    <form action="somar.php" method="post">
        <input type="number" name="n1" id=""><br>
        <input type="number" name="n2" id=""><br>
        <input type="number" name="n3" id=""><br>
        <input type="number" name="n4" id=""><br>
        <input type="submit" value="Somar"><br>
    </form>

    <?php
        // verifica se tem valores dentro de $_SESSION['responta']
        // e mostra
        if ($_SESSION['resposta']) {
            echo $_SESSION['resposta'];
        }

    ?>
</body>
</html>