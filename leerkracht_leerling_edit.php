<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "leerkracht") {
    header("Location: inlog.php");
}

$mysqli = new mysqli("localhost", "root", "", "puntenboek$");
$mysqli->query("SET NAMES utf8");

$nummer = $_GET["nummer"];

if (isset($_POST["opslaan"])) {
    $sql = "
        UPDATE tblgebruiker SET
        naam = '{$_POST["naam"]}',
        voornaam = '{$_POST["voornaam"]}',
        straat = '{$_POST["straat"]}',
        nr = '{$_POST["nr"]}',
        postcode = '{$_POST["postcode"]}',
        plaats = '{$_POST["plaats"]}',
        geslacht = '{$_POST["geslacht"]}',
        klas = '{$_POST["klas"]}',
        wachtwoord = '{$_POST["wachtwoord"]}'
        WHERE nummer = $nummer
    ";
    $mysqli->query($sql);
    header("Location: leerkracht_leerling_detail.php?nummer=$nummer");
}

$sql = "SELECT * FROM tblgebruiker WHERE nummer = $nummer AND klas <> 'LKR'";
$gebruiker = $mysqli->query($sql)->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Leerling wijzigen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
    <section class="glass">
        <h1>Leerling wijzigen</h1>
        <form method="post" class="contact-form">
            <input type="text" name="voornaam" value="<?php echo $gebruiker['voornaam']; ?>" placeholder="Voornaam">
            <input type="text" name="naam" value="<?php echo $gebruiker['naam']; ?>" placeholder="Naam">
            <input type="text" name="straat" value="<?php echo $gebruiker['straat']; ?>" placeholder="Straat">
            <input type="text" name="nr" value="<?php echo $gebruiker['nr']; ?>" placeholder="Nr">
            <input type="text" name="postcode" value="<?php echo $gebruiker['postcode']; ?>" placeholder="Postcode">
            <input type="text" name="plaats" value="<?php echo $gebruiker['plaats']; ?>" placeholder="Plaats">
            <input type="text" name="geslacht" value="<?php echo $gebruiker['geslacht']; ?>" placeholder="Geslacht">
            <input type="text" name="klas" value="<?php echo $gebruiker['klas']; ?>" placeholder="Klas">
            <input type="text" name="wachtwoord" value="<?php echo $gebruiker['wachtwoord']; ?>" placeholder="Wachtwoord">
            <button type="submit" name="opslaan" class="submit-btn">Opslaan</button>
        </form>
    </section>
</main>
</body>
</html>
