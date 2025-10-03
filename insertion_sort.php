<?php
// Problema: Ordenar lista de nombres con Insertion Sort (alfabéticamente)

function insertionSort(&$arr) {
    $n = count($arr);
    for ($i = 1; $i < $n; $i++) {
        $key = $arr[$i];
        $j = $i - 1;

        while ($j >= 0 && strcasecmp($arr[$j], $key) > 0) {
            $arr[$j + 1] = $arr[$j];
            $j--;
        }
        $arr[$j + 1] = $key;
    }
}

$nombres = ["Carlos", "Ana", "Pedro", "Beatriz", "andrea", "Luis"];
echo "Lista original:\n";
print_r($nombres);

insertionSort($nombres);

echo "Lista ordenada (Insertion Sort alfabético):\n";
print_r($nombres);
?>