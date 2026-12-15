<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Běžecký deník – Varianta A</title>
</head>
<body>
    <?php
$minutes = [25, 50, 19, 65, 40, 20, 75, 35];
echo "<h2> 1. Základní údaje</h2>";
 echo "<p>Celkový počet tréninků: " . count($minutes) . "<br>";
 echo "<p>První trénink:" . $minutes[0] . " min" . " | ". "Poslední trénink: " .$minutes [7] . "min" ;
 echo "<h2> 2. Tabulka tréninků </h2>";
 echo "<table border='1'>";
 echo "<thead><tr><th>Trénink</th><th>Délka</th></tr></thead>";
for ($table = 0; $table < count($minutes); $table++) {
    echo "<table border='1'>";
    echo "<tr><td>" . ($table + 1) . "</td><td>" . $minutes[$table] . " min</td></tr>";
    echo "</table>";
}
 echo "<h2>3. Statistika tréninků </h2>";
 $total = $minutes [0] + $minutes [1] + $minutes [2] + $minutes [3] + $minutes [4] + $minutes [5] + $minutes [6] + $minutes [7];
 echo "<p>Průměrná délka tréninku: " . round($total / count($minutes), 2) . " min" . "<br>";
 echo "<p>Nejdelší trénink: " . max($minutes) . " min" . "<br>";
 echo "<p>Počet tréninků v intervalu 25-50 minut: " . (count(array_filter($minutes, function ($value) {
    return $value >= 25 && $value <= 50;}))) . "<br>";
 echo "<p> Počet tréninků dělitelných 5: " . (count(array_filter($minutes, function ($value) {
    return $value % 5 == 0;}))) . "<br>";
 echo "<h2>4. Zpětný výpis tréninků</h2>";
 while (count($minutes) > 0) {
    $last = array_pop($minutes);
    echo $last . " | ";}
 ?>
</body>
</html>
<table>
<thead><tr><th>
<tbody><tr><td>
<tfoot><tr><td colspan='4'>