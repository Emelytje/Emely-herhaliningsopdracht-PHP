<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "leerkracht") {
    header("Location: inlog.php");
    exit;
}

$mysqli = new mysqli("localhost", "root", "", "puntenboek$");
$mysqli->query("SET NAMES utf8");


$leerkrachtnr = $_SESSION["user_id"];
$geselecteerd = isset($_GET["puntenboek"]) ? intval($_GET["puntenboek"]) : 0;

$sqlBoeken = "SELECT puntenboeknr, vaknaam, klasnaam 
              FROM tblpuntenboek 
              WHERE leerkrachtnr = $leerkrachtnr";
$resBoeken = $mysqli->query($sqlBoeken);

$leerlingen = [];
if ($geselecteerd > 0) {
    $sqlLeerlingen = "SELECT nummer, voornaam, naam 
                      FROM tblgebruiker 
                      WHERE klas = (SELECT klasnaam FROM tblpuntenboek WHERE puntenboeknr = $geselecteerd)
                      ORDER BY naam, voornaam";
    $leerlingen = $mysqli->query($sqlLeerlingen);
}

$resultPunten = null;
if ($geselecteerd > 0) {
    $sqlPunten = "SELECT g.voornaam, g.naam,
                         p.leerlingnummer,
                         p.puntenboeknummer,
                         p.volgnummer,
                         p.score,
                         p.maximum
                  FROM tblpunt p
                  JOIN tblgebruiker g ON p.leerlingnummer = g.nummer
                  WHERE p.puntenboeknummer = $geselecteerd
                  ORDER BY g.naam, g.voornaam, p.volgnummer";
    $resultPunten = $mysqli->query($sqlPunten);
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Puntenboek</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <nav>
        <a class="logo">Leerkracht</a>
        <ul class="nav-links">
            <li><a href="dashbord_leerkracht.php">Dashboard</a></li>
            <li><a href="leerkracht_leerlingen.php">Leerlingen</a></li>
         <li><a href="leerkracht_klas_overzicht.php">Klasoverzicht</a></li>
            <li><a href="leerkracht_puntenboek.php" class="active">Puntenboek</a></li>
            <li><a href="logout.php">Uitloggen</a></li>
        </ul>
    </nav>
</header>

<main class="container">
<section class="glass">
    <h1>Mijn puntenboek</h1>

    <?php if ($resBoeken->num_rows > 0) { ?>
        <form method="get">
            <label>Kies vak/klas: </label>
            <select name="puntenboek">
                <?php while ($b = $resBoeken->fetch_assoc()) {
                    $sel = ($b['puntenboeknr'] == $geselecteerd) ? "selected" : "";
                    echo "<option value='{$b['puntenboeknr']}' $sel>{$b['vaknaam']} ({$b['klasnaam']})</option>";
                } ?>
            </select>
            <button type="submit" class="submit-btn">Toon</button>
        </form>
    <?php } else { ?>
        <p><strong>U hebt nog geen vakken of klassen toegewezen.</strong></p>
    <?php } ?>

    <?php if ($geselecteerd > 0) { ?>
        <?php if ($leerlingen && $leerlingen->num_rows > 0) { ?>
            <h2>Nieuwe punten ingeven</h2>
            <form method="post" action="leerkracht_punten_invoeren.php">
                <input type="hidden" name="puntenboeknr" value="<?php echo $geselecteerd; ?>">
                <table>
                    <tr><th>Leerling</th><th>Score</th><th>Maximum</th><th>Volgnummer</th></tr>
                    <?php while ($l = $leerlingen->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $l['voornaam'] . " " . $l['naam']; ?></td>
                            <td><input type="number" name="score[<?php echo $l['nummer']; ?>]" min="0"></td>
                            <td><input type="number" name="maximum[<?php echo $l['nummer']; ?>]" min="1"></td>
                            <td><input type="number" name="volgnummer[<?php echo $l['nummer']; ?>]" min="1"></td>
                        </tr>
                    <?php } ?>
                </table>
                <button type="submit" class="submit-btn">Opslaan</button>
            </form>
        <?php } else { ?>
            <p><strong>Er zijn nog geen leerlingen in deze klas.</strong></p>
        <?php } ?>
    <?php } ?>

    <?php if ($resultPunten && $resultPunten->num_rows > 0) { ?>
        <h2>Bestaande punten</h2>
        <table>
            <tr><th>Leerling</th><th>Score</th><th>Maximum</th><th>Volgnummer</th><th>Acties</th></tr>
            <?php while ($p = $resultPunten->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $p['voornaam'] . " " . $p['naam']; ?></td>
                    <td><?php echo $p['score']; ?></td>
                    <td><?php echo $p['maximum']; ?></td>
                    <td><?php echo $p['volgnummer']; ?></td>
                    <td>
                        <a href="leerkracht_punten_edit.php?leerling=<?php echo $p['leerlingnummer']; ?>&puntenboek=<?php echo $p['puntenboeknummer']; ?>&volgnummer=<?php echo $p['volgnummer']; ?>">Bewerk</a> |
                        <a href="leerkracht_punten_delete.php?leerling=<?php echo $p['leerlingnummer']; ?>&puntenboek=<?php echo $p['puntenboeknummer']; ?>&volgnummer=<?php echo $p['volgnummer']; ?>" onclick="return confirm('Verwijder dit punt?');">Verwijder</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    <?php } elseif ($geselecteerd > 0) { ?>
        <p><strong>U heeft nog geen punten ingevoerd voor dit vak.</strong></p>
    <?php } ?>
</section>
</main>
</body>
</html>
