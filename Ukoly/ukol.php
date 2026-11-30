<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Výsledky testu</title>
</head>
<body>
<?php
$points = [18, 24, 12, 30, 27, 9, 21, 15];
$points[] = 24;
?>
<h2>Část A -- Základní údaje</h2>
<?php
echo "Celkový počet žáků: " . count($points) . "<br>";
echo "První výsledek: " . $points[0] . " bodů<br>";
echo "Poslední výsledek: " . $points[count($points) - 1] . " bodů<br>";
?>
<h2>Část B -- Seznam výsledků</h2>
<ol>
    <?php
    foreach ($points as $point) {
        echo "<li>" . $point . " bodů</li>";
    }
    ?>
</ol>
<h2>Část C -- Součet a průměr</h2>
<?php
$pocet = 0;
foreach ($points as $point) {
    $pocet += $point;
}
$prumer = $pocet / count($points);
echo "Celkový součet bodů: " . $pocet . "<br>";
echo "Průměrný počet bodů: " . round($prumer, 2);
?>
<h2>Část D -- Úspěšnost žáků</h2>
<?php
$prosel = 0;
$neprosel = 0;
foreach ($points as $point) {
    if ($point >= 15) {
        $prosel++;
    } else {
        $neprosel++;
    }
}
echo "Test splnilo (=> 15 bodů): " . $prosel . " žáků"."<br>";
echo "Test nesplnilo(< 15 bodů): " . $neprosel. " žáků";
?>
<h2>Část E -- Výborní a maximum</h2>
<?php
$vyborne = 0;
$max = $points[0];
foreach ($points as $point) {
    if ($point >= 25) {
        $vyborne++;
    }
    if ($point > $max) {
        $max = $point;
    }
}
echo "Počet výborných žáků (=> 25 bodů): " . $vyborne . "<br>";
echo "Nejvyšší dosažený počet bodů: " . $max . " bodů";
?>
</body>
</html>