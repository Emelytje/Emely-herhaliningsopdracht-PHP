<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "leerkracht") {
    header("Location: inlog.php");
    exit;
}

$mysqli = new mysqli("localhost", "root", "", "puntenboek$");
$mysqli->query("SET NAMES utf8");

$nummer = isset($_GET["nummer"]) ? intval($_GET["nummer"]) : 0;

$sqlGebruiker = "SELECT * FROM tblgebruiker WHERE nummer = $nummer AND klas <> 'LKR'";
$result = $mysqli->query($sqlGebruiker);
$gebruiker = $result ? $result->fetch_assoc() : null;

if (!$gebruiker) {
    header("Location: leerkracht_leerlingen.php");
    exit;
}

$sqlResultaten = "
    SELECT vaknaam, SUM(score) AS totaal_behaald, SUM(maximum) AS totaal_maximum
    FROM tblpunt
    WHERE leerlingnummer = $nummer
    GROUP BY vaknaam
    ORDER BY vaknaam
";
$resultVakken = $mysqli->query($sqlResultaten);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Leerling detail</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <nav>
        <a class="logo">Leerkracht</a>
        <ul class="nav-links">
            <li><a href="leerkracht_leerlingen.php">Leerlingen</a></li>
            <li><a href="logout.php">Uitloggen</a></li>
        </ul>
    </nav>
</header>
<main class="container">
    <section class="glass">
        <h1><?php echo $gebruiker["voornaam"] . " " . $gebruiker["naam"]; ?></h1>
        <p>Klas: <?php echo $gebruiker["klas"]; ?></p>

        <h2>Voorlopige resultaten</h2>
        <table>
            <tr>
                <th>Vak</th>
                <th>Behaald</th>
                <th>Maximum</th>
                <th>%</th>
            </tr>
            <?php 
            if ($resultVakken && $resultVakken->num_rows > 0) {
                while ($vak = $resultVakken->fetch_assoc()) {
                    $perc = ($vak["totaal_maximum"] > 0) 
                        ? round(($vak["totaal_behaald"] / $vak["totaal_maximum"]) * 100) 
                        : 0;
                    echo "<tr>
                            <td>{$vak['vaknaam']}</td>
                            <td>{$vak['totaal_behaald']}</td>
                            <td>{$vak['totaal_maximum']}</td>
                            <td>{$perc}%</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Geen resultaten gevonden</td></tr>";
            }
            ?>
        </table>

        <p>
            <a href="leerkracht_leerling_edit.php?nummer=<?php echo $gebruiker['nummer']; ?>">Wijzig</a> |
            <a href="leerkracht_leerling_delete.php?nummer=<?php echo $gebruiker['nummer']; ?>" 
               onclick="return confirm('Leerling en punten verwijderen?');">Verwijder</a>
        </p>
    </section>
</main>
</body>
</html>
