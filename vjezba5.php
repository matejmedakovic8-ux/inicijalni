<?php

$cijena = 450;
echo $cijena . "<br>";
var_dump($cijena);
echo "<br>";
var_dump("450");
echo "<br><br>";

$ukupno_minuta = 135;
$sati = intdiv($ukupno_minuta, 60);
$minuta = $ukupno_minuta % 60;
echo $sati . " h " . $minuta . " min<br><br>";

$tvrtka = "Čistoća";
echo "Duljina sa strlen: " . strlen($tvrtka) . "<br>";
echo "Duljina sa mb_strlen: " . mb_strlen($tvrtka) . "<br>";
echo "strtoupper: " . strtoupper($tvrtka) . "<br>";
echo "mb_strtoupper: " . mb_strtoupper($tvrtka) . "<br><br>";

$cijena_marza = 12500.75;
$konacna_cijena = $cijena_marza * 1.10; 
echo number_format($konacna_cijena, 2, ',', '.') . "<br><br>";

$trenutno_vrijeme = time(); 
echo date("j. n. Y. \u H:i", $trenutno_vrijeme);
?>
