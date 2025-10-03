<?php
// Problema: Ordenar lista de números descendente con Bubble Sort

function bubbleSortDesc(&$arr) {
    $n = count($arr);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] < $arr[$j + 1]) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
    }
}

$numeros = [5, -3, 9, 1, 5, -7, 10, 0];
echo "Lista original:\n";
print_r($numeros);

bubbleSortDesc($numeros);

echo "Lista ordenada (Bubble Sort descendente):\n";
print_r($numeros);
?>