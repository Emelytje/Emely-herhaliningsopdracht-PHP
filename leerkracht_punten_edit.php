<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "leerkracht") {
    header("Location: inlog.php");
    exit;
}

$mysqli = new mysqli("localhost", "root", "", "puntenboek$");
$mysqli->query("SET NAMES utf8");

$leerling = intval($_GET["leerling"]);
$puntenboek = intval($_GET["puntenboek"]);
$volgnummer = intval($_GET["volgnummer"]);

if (isset($_POST["opslaan"])) {
    $nieuwScore = intval($_POST["score"]);
    $nieuwMaximum = intval($_POST["maximum"]);

    $sql = "UPDATE tblpunt
            SET score = $nieuwScore, maximum = $nieuwMaximum
            WHERE leerlingnummer = $leerling
              AND puntenboeknummer = $puntenboek
              AND volgnummer = $volgnummer";
    $mysqli->query($sql);

    header("Location: leerkracht_puntenboek.php?puntenboek=" . $puntenboek);
    exit;
}

if (isset($_POST["verwijder"])) {
    $sql = "DELETE FROM tblpunt
            WHERE leerlingnummer = $leerling
              AND puntenboeknummer = $puntenboek
              AND volgnummer = $volgnummer";
    $mysqli->query($sql);

    header("Location: leerkracht_puntenboek.php?puntenboek=" . $puntenboek);
    exit;
}

$sql = "SELECT g.voornaam, g.naam, b.vaknaam, p.score, p.maximum, p.volgnummer
        FROM tblpunt p
        JOIN tblgebruiker g ON p.leerlingnummer = g.nummer
        JOIN tblpuntenboek b ON p.puntenboeknummer = b.puntenboeknr
        WHERE p.leerlingnummer = $leerling
          AND p.puntenboeknummer = $puntenboek
          AND p.volgnummer = $volgnummer";
$res = $mysqli->query($sql);
$punt = $res ? $res->fetch_assoc() : null;

if (!$punt) {
    echo "<p>Punt niet gevonden.</p>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Punt aanpassen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
<section class="glass">
    <h1>Punt aanpassen</h1>
    <form method="post">
        <p>Leerling: <?php echo $punt['voornaam'] . " " . $punt['naam']; ?></p>
        <p>Vak: <?php echo $punt['vaknaam']; ?></p>
        <label>Score: <input type="number" name="score" value="<?php echo $punt['score']; ?>" min="0"></label>
        <label>Maximum: <input type="number" name="maximum" value="<?php echo $punt['maximum']; ?>" min="1"></label>
        <button type="submit" name="opslaan" class="submit-btn">Opslaan</button>
        <button type="submit" name="verwijder" class="submit-btn" onclick="return confirm('Verwijderen?')">Verwijder</button>
    </form>
    <p><a href="leerkracht_puntenboek.php?puntenboek=<?php echo $puntenboek; ?>">Terug naar puntenboek</a></p>
</section>
</main>
</body>
</html>
