<?php
// Problema: Ordenar lista de palabras con Merge Sort (alfabéticamente)

function mergeSort($arr) {
    if (count($arr) <= 1) {
        return $arr;
    }
    $middle = intval(count($arr) / 2);
    $left = array_slice($arr, 0, $middle);
    $right = array_slice($arr, $middle);

    $left = mergeSort($left);
    $right = mergeSort($right);

    return merge($left, $right);
}

function merge($left, $right) {
    $result = [];
    while (count($left) > 0 && count($right) > 0) {
        if (strcasecmp($left[0], $right[0]) <= 0) {
            $result[] = array_shift($left);
        } else {
            $result[] = array_shift($right);
        }
    }
    return array_merge($result, $left, $right);
}

$palabras = ["perro", "gato", "elefante", "abeja", "zorro", "león"];
echo "Lista original:\n";
print_r($palabras);

$ordenadas = mergeSort($palabras);

echo "Lista ordenada (Merge Sort alfabético):\n";
print_r($ordenadas);
?>