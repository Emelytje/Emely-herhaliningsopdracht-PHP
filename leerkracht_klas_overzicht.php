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
        SELECT g.voornaam, g.naam, g.klas,
               b.vaknaam,
               SUM(p.score) AS totaal_behaald,
               SUM(p.maximum) AS totaal_maximum
        FROM tblpunt p
        JOIN tblgebruiker g ON p.leerlingnummer = g.nummer
        JOIN tblpuntenboek b ON p.puntenboeknummer = b.puntenboeknr
        WHERE g.klas = '$geselecteerdeKlas'
        GROUP BY g.nummer, b.vaknaam
        ORDER BY g.naam, g.voornaam, b.vaknaam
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
            <li><a href="leerkracht_puntenboek.php">Puntenboek</a></li> 
            <li><a href="logout.php">Uitloggen</a></li>
        </ul>
    </nav>
</header>
<main class="container">
<section class="glass">
    <h1>Klasoverzicht</h1>

    <?php if ($resultKlassen->num_rows > 0) { ?>
        <form method="get" class="contact-form">
            <select name="klas">
                <?php while ($k = $resultKlassen->fetch_assoc()) {
                    $selected = ($k["klas"] == $geselecteerdeKlas) ? "selected" : "";
                    echo "<option $selected>" . $k["klas"] . "</option>";
                } ?>
            </select>
            <button type="submit" class="submit-btn">Toon</button>
        </form>
    <?php } else { ?>
        <p><strong>U hebt nog geen klassen toegewezen</strong></p>
    <?php } ?>

    <?php if ($geselecteerdeKlas != "") { ?>
        <?php if ($resultOverzicht && $resultOverzicht->num_rows > 0) { ?>
            <h2>Resultaten voor klas <?php echo $geselecteerdeKlas; ?></h2>
            <table>
                <tr><th>Leerling</th><th>Vak</th><th>Behaald</th><th>Maximum</th><th>%</th></tr>
                <?php while ($r = $resultOverzicht->fetch_assoc()) {
                    $perc = ($r["totaal_maximum"] > 0) ? round(($r["totaal_behaald"] / $r["totaal_maximum"]) * 100) : 0;
                    echo "<tr>
                            <td>{$r['voornaam']} {$r['naam']}</td>
                            <td>{$r['vaknaam']}</td>
                            <td>{$r['totaal_behaald']}</td>
                            <td>{$r['totaal_maximum']}</td>
                            <td>{$perc}%</td>
                          </tr>";
                } ?>
            </table>
        <?php } else { ?>
            <p><strong>Er zijn nog geen punten ingevoerd voor klas <?php echo $geselecteerdeKlas; ?>.</strong></p>
        <?php } ?>
    <?php } ?>
</section>
</main>
</body>
</html>
