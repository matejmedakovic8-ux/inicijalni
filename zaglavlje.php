<?php
$izbornik = [
    "index.php"   => "Početna",
    "usluge.php"  => "Usluge",
    "kontakt.php" => "Kontakt",
];
?>
<header>
    <div class="logo">🛡 SecureGuard</div>
    <p>Stranica koja će Vas zaštititi.</p>

    <nav>
        <?php foreach ($izbornik as $datoteka => $naziv): ?>
            <?php
            $klasa = "";
            if (isset($trenutnaStranica) && $trenutnaStranica === $datoteka) {
                $klasa = ' class="aktivna"';
            }
            ?>
            <a href="<?php echo $datoteka; ?>"<?php echo $klasa; ?>><?php echo $naziv; ?></a>
        <?php endforeach; ?>
    </nav>
</header>
