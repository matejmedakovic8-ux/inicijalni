<?php
$misljenja = [
    [
        "tekst" => "Brzo su riješili problem s mrežom u uredu.",
        "autor" => "Marina, računovodstvo",
        "ocjena" => 5
    ],
    [
        "tekst" => "Vrlo ljubazna podrška i jasno objašnjenje svakog koraka.",
        "autor" => "Ivan, odvjetnički ured",
        "ocjena" => 4
    ],
    [
        "tekst" => "Redovito održavanje nam štedi puno vremena i živaca.",
        "autor" => "Petra, dizajnerski studio",
        "ocjena" => 5
    ]
];
?>

<section>
    <h2>Mišljenja klijenata</h2>

    <p>Prosječna ocjena: <?php echo number_format($zbroj / count($misljenja), 1, ",", "."); ?></p>
    <?php foreach ($misljenja as $misljenje): ?>
        <blockquote>
            <p><?php echo $misljenje["tekst"]; ?></p>
            <p>
                <?php
                for ($i = 1; $i <= 5; $i++) {
                    if ($i <= $misljenje["ocjena"]) {
                        echo "★";
                    } else {
                        echo "☆";
                    }
                }
                ?> — <?php echo $misljenje["autor"]; ?>
            </p>
        </blockquote>
    <?php endforeach; ?>
</section>
