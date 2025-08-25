<?php
/* 2 - Crie um loop que imprima os números pares de 1 a 10. */
for ($i=2; $i <= 10; $i+=2) { 
    echo "Contando de 2 em 2 = $i<br>";
}
echo "<br>---------------------------------<br>";
for ($i=2; $i <=10; $i++) { 
    if ($i % 2 == 0) {
        echo "Contando de 2 em 2 = $i<br>";
    }
}


?>