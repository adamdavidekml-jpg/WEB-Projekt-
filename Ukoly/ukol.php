<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>PHP Úkoly – Pole a cykly</title>
</head>
<body>
    <h2>Úkol A – Oblíbené filmy</h2>
    <?php
    // Vytvoření pole se 4 filmy (indexy 0, 1, 2, 3)
    $movies = ["Pelíšky", "Pulp Fiction", "Počátek", "Matrix"];
    // Výpis prvního a posledního filmu pomocí indexů
    echo "První film: " . $movies[0] . "<br>";
    echo "Poslední film: " . $movies[3] . "<br>";
    // Přidání pátého filmu na konec pole
    $movies[] = "Interstellar";
    // Výpis celkového počtu prvků pomocí count()
    echo "Celkový počet filmů v poli je: " . count($movies) . ".";
    ?>
    <h2>Úkol B – Výpis do číslovaného HTML seznamu</h2>
    <ol>
        <?php
        // Projdeme pole $movies z Úkolu A a každý prvek vypíšeme jako <li>
        foreach ($movies as $movie) {
            echo "<li>" . $movie . "</li>\n";
        }
        ?>
    </ol>
    <h2>Úkol C – Průměr známek</h2>
    <?php
    $grades = [1, 2, 1, 3, 2, 1, 4];
    $sum = 0;
    // Postupné sčítání všech známek do proměnné $sum
    foreach ($grades as $grade) {
        $sum += $grade; // stejné jako $sum = $sum + $grade;
    }
    // Výpočet aritmetického průměru a zaokrouhlení na 2 desetinná místa
    $average = $sum / count($grades);
    echo "Průměr známek je: " . round($average, 2);
    ?>
    <h2>Úkol D – Filtrování teplých dnů</h2>
    <?php
    $temperatures = [18, 22, 25, 19, 27, 24, 16];
    $warmDaysCount = 0;
    echo "Teploty alespoň 23 °C: ";
    foreach ($temperatures as $temp) {
        if ($temp >= 23) {
            echo $temp . " °C ";
            $warmDaysCount++; // zvýšíme počítadlo teplých dnů o 1
        }
    }
    echo "<br>Počet teplých dnů v týdnu: " . $warmDaysCount;
    ?>
    <h2> Ukol E</h2>
    <style>
        table {
            border-collapse: collapse;
            width: 350px;
            font-family: sans-serif;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #923333;
            width: 40%;
        }
    </style>
</head>
<body>
    <h2>Parametry produktu</h2>
    <?php
    // Vytvoření asociativního pole s požadovanými klíči
    $product = [
        "Název"     => "Bezdrátová sluchátka Sony WH-1000XM5",
        "Kategorie" => "Audio a sluchátka",
        "Cena"      => "7 990 Kč",
        "Skladem"   => "Ano (12 ks)"
    ];
    ?>
    <table>
        <?php
        // Průchod asociativním polem přes klíč ($key) a hodnotu ($value)
        foreach ($product as $key => $value) {
            echo "<tr>\n";
            echo "    <th>" . $key . "</th>\n";
            echo "    <td>" . $value . "</td>\n";
            echo "</tr>\n";
        }
        ?>
    </table>
    <?php
$coupons = ["LETO20", "STUDENT15", "VIP50"];
$enteredCoupon = "STUDENT15";
if (in_array($enteredCoupon, $coupons)) {
    echo "Slevový kupón <strong>" . $enteredCoupon . "</strong> byl přijat!";
} else {
    echo "Zadaný slevový kupón <strong>" . $enteredCoupon . "</strong> je neplatný.";
}
?>
<?php
$points = [12, 18, 25, 30];
// 1. Odstraněno neplatné "echo $points;" (nahrazeno případným ladicím výpisem nebo vynecháno)
// 2. Změna názvu proměnné pro jednotlivý prvek na $point, aby se nepřepsalo pole $points
foreach ($points as $point) {
    echo "Body: $point<br>";
}
// 3. Poslední prvek ve čtyřprvkovém poli má index 3 (počítáme od 0)
echo "Poslední hodnota: " . $points[3];
?>
<?php
for ($i = 1; $i <= 10; $i++) {
    for ($j = 1; $j <= 10; $j++) {
        echo $i . " * " . $j . " = " . ($i * $j) . "<br>";
    }
    echo "<br>";
}
?>
</body>
</html>