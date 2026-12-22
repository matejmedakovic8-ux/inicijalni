<?php
const PDV = 0.25;

$usluge = [
    [
        "naziv"  => "Procjena rizika",
        "opis"   => "Pregled sustava i identifikacija sigurnosnih ranjivosti.",
        "cijena" => 450
    ],
    [
        "naziv"  => "Sigurnosna analiza",
        "opis"   => "Detaljno testiranje mreže, poslužitelja i aplikacija.",
        "cijena" => 1280
    ],
    [
        "naziv"  => "Edukacija zaposlenika",
        "opis"   => "Radionica o prepoznavanju napada i sigurnom radu.",
        "cijena" => 300
    ],
];

$ukupniZbroj = 0;
?>

<?php $trenutnaStranica = "usluge.php"; include "zaglavlje.php"; ?>

<main>
    <h1>Usluge</h1>

    <table>
        <thead>
            <tr>
                <th>Usluga</th>
                <th>Opis</th>
                <th>Cijena bez PDV-a</th>
                <th>PDV (25 %)</th>
                <th>Ukupno s PDV-om</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usluge as $usluga): ?>
                <?php
                $cijenaBezPdv = $usluga["cijena"];
                $iznosPdv     = $cijenaBezPdv * PDV;
                $cijenaSPdv   = $cijenaBezPdv + $iznosPdv;
                $ukupniZbroj += $cijenaSPdv;
                ?>
                <tr>
                    <td><?php echo $usluga["naziv"]; ?></td>
                    <td><?php echo $usluga["opis"]; ?></td>
                    <td><?php echo number_format($cijenaBezPdv, 2, ",", "."); ?> €</td>
                    <td><?php echo number_format($iznosPdv, 2, ",", "."); ?> €</td>
                    <td><?php echo number_format($cijenaSPdv, 2, ",", "."); ?> €</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>Ukupan iznos svih usluga (s PDV-om): <strong><?php echo number_format($ukupniZbroj, 2, ",", "."); ?> €</strong></p>
    <p>Ukupan broj usluga: <strong><?php echo count($usluge); ?></strong></p>
</main>

<?php include "podnozje.php"; ?>
