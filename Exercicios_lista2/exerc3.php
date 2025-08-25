<?php
/* 3 - Crie um loop que imprima os números ímpares de 1 a 10. */
for ($i=1; $i <=10; $i+=2) { 
    echo "Ímpares de 2 em 2 = $i<br>";
}

echo "<br>-------------------------------<br>";
for ($i=1; $i <=10; $i++) { 
   if ($i % 2 <> 0) {
    echo "Ímpares de 2 em 2 = $i<br>";  
   }
}
echo "<br>-------------------------------<br>";
$impar = [1,3,5,7,9];
foreach ($impar as $key => $value) {
    echo "$value<br>";
}

?>