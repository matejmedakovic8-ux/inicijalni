<?php

function kvadrat($broj) {
    return $broj * $broj;
}

echo kvadrat(7) . "<br>";
echo kvadrat(kvadrat(2)) . "<br>";

function formatirajCijenu($iznos) {
    return number_format($iznos, 2, ",", ".") . " €";
}

echo formatirajCijenu(1234.5) . "<br>";

function a($x) {
    echo $x * 2;
}

function b($x) {
    return $x * 2;
}

echo b(5) + 1 . "<br>";

a(5);
echo "<br>";

$r = a(5);
echo "<br>";
var_dump($r);
echo "<br>";

echo b(b(3)) . "<br>";

function ukupnoSPdv($cijena, $stopa = 0.25) {
    return $cijena * (1 + $stopa);
}

echo ukupnoSPdv(100) . "<br>";
echo ukupnoSPdv(100, 0.13) . "<br>";

function trajanje($minute) {
    $sati = intdiv($minute, 60);
    $ostatakMinuta = $minute % 60;

    if ($sati > 0) {
        return $sati . " h " . $ostatakMinuta . " min";
    }
    return $ostatakMinuta . " min";
}

echo trajanje(135) . "<br>";
echo trajanje(45) . "<br>";


$brojac = 5;

function povecaj($brojac) {
    $brojac++;
    return $brojac;
}


echo povecaj($brojac) . "<br>";
echo $brojac . "<br>";
