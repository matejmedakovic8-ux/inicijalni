<?php
$dani = [
    "Ponedjeljak",
    "Utorak",
    "Srijeda",
    "Četvrtak",
    "Petak",
    "Subota",
    "Nedjelja"
];

echo "<p>Prvi dan: " . $dani[0] . "</p>";
echo "<p>Zadnji dan: " . $dani[count($dani) - 1] . "</p>";

echo "<ul>";
for ($i = 0; $i < count($dani); $i++) {
    echo "<li>" . $dani[$i] . "</li>";
}
echo "</ul>";

echo "<ol>";
foreach ($dani as $dan) {
    echo "<li>$dan</li>";
}
echo "</ol>";

$tvrtka = [
    "naziv"         => "InfoSigurnost d.o.o.",
    "grad"          => "Daruvar",
    "godinaOsnutka" => 2021
];

echo "<p>{$tvrtka['naziv']} iz grada {$tvrtka['grad']} radi od {$tvrtka['godinaOsnutka']}.</p>";

$tvrtka["email"] = "info@infosigurnost.hr";

foreach ($tvrtka as $kljuc => $vrijednost) {
    echo "$kljuc: $vrijednost<br>";
}

$usluge = [
    ["naziv" => "Procjena rizika",       "cijena" => 450],
    ["naziv" => "Sigurnosna analiza",    "cijena" => 1280],
    ["naziv" => "Edukacija zaposlenika", "cijena" => 300],
];

$zbroj = 0;
$najskuplja = $usluge[0];
$jeftinijeOd500 = 0;

foreach ($usluge as $usluga) {
    $zbroj += $usluga["cijena"];

    if ($usluga["cijena"] > $najskuplja["cijena"]) {
        $najskuplja = $usluga;
    }

    if ($usluga["cijena"] < 500) {
        $jeftinijeOd500++;
    }
}

echo "<p>Zbroj svih cijena: $zbroj €</p>";
echo "<p>Najskuplja usluga: {$najskuplja['naziv']} ({$najskuplja['cijena']} €)</p>";
echo "<p>Broj usluga jeftinijih od 500 €: $jeftinijeOd500</p>";

$ocjene = [4, 5, 3, 5, 2];
$prosjek = array_sum($ocjene) / count($ocjene);
echo "<p>Prosjek ocjena: " . number_format($prosjek, 2, ",", ".") . "</p>";

rsort($ocjene);
echo "<p>Ocjene silazno: " . implode(", ", $ocjene) . "</p>";

$tekst = "HTML,CSS,PHP,SQL";
$tehnologije = explode(",", $tekst);

echo "<ul>";
foreach ($tehnologije as $tehnologija) {
    echo "<li>$tehnologija</li>";
}
echo "</ul>";
?>
