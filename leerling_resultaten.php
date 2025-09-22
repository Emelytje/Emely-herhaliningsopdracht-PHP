<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "leerling") {
    header("Location: inlog.php");
}

$mysqli = new mysqli("localhost", "root", "", "puntenboek$");
$mysqli->query("SET NAMES utf8");

$leerlingnummer = $_SESSION["user_id"];

$sqlVakken = "
    SELECT b.vaknaam, SUM(p.score) AS totaal_behaald, SUM(p.maximum) AS totaal_maximum
    FROM tblpunt p
    JOIN tblpuntenboek b ON p.puntenboeknummer = b.puntenboeknr
    WHERE p.leerlingnummer = $leerlingnummer
    GROUP BY b.vaknaam
    ORDER BY b.vaknaam
";
$resultVakken = $mysqli->query($sqlVakken);

$sqlToetsen = "
    SELECT b.vaknaam, p.score, p.maximum
    FROM tblpunt p
    JOIN tblpuntenboek b ON p.puntenboeknummer = b.puntenboeknr
    WHERE p.leerlingnummer = $leerlingnummer
    ORDER BY b.vaknaam, p.volgnummer
";
$resultToetsen = $mysqli->query($sqlToetsen);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Mijn resultaten</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <nav>
        <a class="logo">Leerling</a>
        <ul class="nav-links">
            <li><a href="dashbord_leerling.php">Dashboard</a></li>
            <li><a href="leerling_resultaten.php" class="active">Resultaten</a></li>
            <li><a href="logout.php">Uitloggen</a></li>
        </ul>
    </nav>
</header>
<main class="container">
    <section class="glass">
        <h1>Resultaten van <?php echo $_SESSION["naam"]; ?></h1>

        <h2>Voorlopige vakresultaten</h2>
        <table>
            <tr><th>Vak</th><th>Behaald</th><th>Maximum</th><th>%</th></tr>
            <?php if ($resultVakken->num_rows > 0) {
                while ($vak = $resultVakken->fetch_assoc()) {
                    $perc = ($vak["totaal_maximum"] > 0) ? round(($vak["totaal_behaald"] / $vak["totaal_maximum"]) * 100) : 0;
                    echo "<tr>
                            <td>{$vak['vaknaam']}</td>
                            <td>{$vak['totaal_behaald']}</td>
                            <td>{$vak['totaal_maximum']}</td>
                            <td>{$perc}%</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Geen resultaten gevonden</td></tr>";
            } ?>
        </table>

        <h2>Alle toetsen</h2>
        <table>
            <tr><th>Vak</th><th>Score</th><th>Maximum</th></tr>
            <?php if ($resultToetsen->num_rows > 0) {
                while ($toets = $resultToetsen->fetch_assoc()) {
                    echo "<tr>
                            <td>{$toets['vaknaam']}</td>
                            <td>{$toets['score']}</td>
                            <td>{$toets['maximum']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='3'>Geen toetsen gevonden</td></tr>";
            } ?>
        </table>
    </section>
</main>
</body>
</html>
