<?php
const CIJENA_PO_RACUNALU = 12;
const POPUST = 0.10;
const PRAG_POPUSTA = 20;
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Usluge — Cjenik održavanja</title>
</head>
<body>

    <h2>Cjenik održavanja računala</h2>

    <table>
        <thead>
            <tr>
                <th>Broj računala</th>
                <th>Mjesečno</th>
            </tr>
        </thead>
        <tbody>
            <?php
            for ($racunala = 5; $racunala <= 50; $racunala += 5) {
                $iznos = $racunala * CIJENA_PO_RACUNALU;
                $klasa = "";

                if ($racunala >= PRAG_POPUSTA) {
                    $iznos = $iznos * (1 - POPUST);
                    $klasa = ' class="popust"';
                }

                echo "<tr$klasa><td>$racunala</td><td>" . number_format($iznos, 2, ",", ".") . " €</td></tr>\n";
            }
            ?>
        </tbody>
    </table>

</body>
</html>

