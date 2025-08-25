<?php

$n1 = 5;
$n2 = 10;
$n3 = 15;

if ($n1 > $n2) {
    if ($n1 > $n3) {
        echo "$n1 é o maior número";
    } else {
        echo "$n3 é o maior número";
    }
} else {
    if ($n2 > $n3) {
        echo "$n2 é o maior número";
    } else {
        echo "$n3 é o maior número";
    }
    
}


?>