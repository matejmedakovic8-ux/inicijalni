<?php
date_default_timezone_set("Europe/Zagreb");
$dan = (int) date("N");
$sat = (int) date("G");

if ($dan >= 1 && $dan <= 5 && $sat >= 8 && $sat < 16) {
    $poruka = "Otvoreno — radimo do 16:00";
    $klasa = "otvoreno";
} elseif ($dan === 6 && $sat >= 9 && $sat < 13) {
    $poruka = "Otvoreno — radimo do 13:00";
    $klasa = "otvoreno";
} else {
    $poruka = "Zatvoreno";
    $klasa = "zatvoreno";
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Kontakt — Radno vrijeme</title>
</head>
<body>

    <h2>Radno vrijeme</h2>
    <table>
        <thead>
            <tr>
                <th>Dan</th>
                <th>Radno vrijeme</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Ponedjeljak – Petak</td>
                <td>08:00 – 16:00</td>
            </tr>
            <tr>
                <td>Subota</td>
                <td>09:00 – 13:00</td>
            </tr>
            <tr>
                <td>Nedjelja</td>
                <td>Zatvoreno</td>
            </tr>
        </tbody>
    </table>
    <p class="<?php echo $klasa; ?>"><?php echo $poruka; ?></p>

</body>
</html>