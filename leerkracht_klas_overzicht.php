<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "leerkracht") {
    header("Location: inlog.php");
}

$mysqli = new mysqli("localhost", "root", "", "puntenboek$");
$mysqli->query("SET NAMES utf8");

$geselecteerdeKlas = isset($_GET["klas"]) ? $_GET["klas"] : "";

$sqlKlassen = "SELECT DISTINCT klas FROM tblgebruiker WHERE klas <> 'LKR' ORDER BY klas";
$resultKlassen = $mysqli->query($sqlKlassen);

$resultOverzicht = null;
if ($geselecteerdeKlas != "") {
    $sqlOverzicht = "
        SELECT tblgebruiker.voornaam, tblgebruiker.naam, tblpunt.vaknaam,
               SUM(tblpunt.score) AS totaal_behaald, SUM(tblpunt.maximum) AS totaal_maximum
        FROM tblgebruiker
        LEFT JOIN tblpunt ON tblpunt.leerlingnummer = tblgebruiker.nummer
        WHERE tblgebruiker.klas = '$geselecteerdeKlas'
        GROUP BY tblgebruiker.nummer, tblpunt.vaknaam
        ORDER BY tblgebruiker.naam, tblgebruiker.voornaam, tblpunt.vaknaam
    ";
    $resultOverzicht = $mysqli->query($sqlOverzicht);
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Klasoverzicht</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <nav>
        <a class="logo">Leerkracht</a>
        <ul class="nav-links">
            <li><a href="dashbord_leerkracht.php">Dashboard</a></li>
            <li><a href="leerkracht_leerlingen.php">Leerlingen</a></li>
            <li><a href="leerkracht_klas_overzicht.php" class="active">Klasoverzicht</a></li>
            <li><a href="logout.php">Uitloggen</a></li>
        </ul>
    </nav>
</header>
<main class="container">
    <section class="glass">
        <h1>Klasoverzicht</h1>
        <form method="get" class="contact-form">
            <select name="klas">
                <?php while ($k = $resultKlassen->fetch_assoc()) {
                    $selected = ($k["klas"] == $geselecteerdeKlas) ? "selected" : "";
                    echo "<option $selected>" . $k["klas"] . "</option>";
                } ?>
            </select>
            <button type="submit" class="submit-btn">Toon</button>
        </form>

        <?php if ($resultOverzicht) { ?>
            <table>
                <tr><th>Leerling</th><th>Vak</th><th>Behaald</th><th>Maximum</th><th>%</th></tr>
                <?php while ($r = $resultOverzicht->fetch_assoc()) {
                    $perc = ($r["totaal_maximum"] > 0) ? round(($r["totaal_behaald"] / $r["totaal_maximum"]) * 100) : 0;
                    echo "<tr>
                            <td>{$r['voornaam']} {$r['naam']}</td>
                            <td>" . ($r['vaknaam'] ?? '-') . "</td>
                            <td>" . ($r['totaal_behaald'] ?? '-') . "</td>
                            <td>" . ($r['totaal_maximum'] ?? '-') . "</td>
                            <td>{$perc}%</td>
                          </tr>";
                } ?>
            </table>
        <?php } ?>
    </section>
</main>
</body>
</html>
