<?php
session_start();

$mysqli = new mysqli("localhost", "root", "", "puntenboek$");

if (isset($_POST["knop"])) {
    $nummer = $_POST["nummer"];
    $wachtwoord = $_POST["wachtwoord"];

    $sql = "SELECT * FROM tblgebruiker WHERE nummer = $nummer";
    $resultaat = $mysqli->query($sql);

    if ($resultaat->num_rows == 1) {
        $gebruiker = $resultaat->fetch_assoc();

        if ($wachtwoord == $gebruiker["wachtwoord"]) {
            $_SESSION["user_id"] = $gebruiker["nummer"];
            $_SESSION["naam"] = $gebruiker["voornaam"] . " " . $gebruiker["naam"];

            if ($gebruiker["klas"] == "LKR") {
                $_SESSION["role"] = "leerkracht";
                header("Location: dashbord_leerkracht.php");
                
            } else {
                $_SESSION["role"] = "leerling";
                header("Location: dashbord_leerling.php");
            }
        } else {
            $error = "Fout wachtwoord!";
        }
    } else {
        $error = "Geen gebruiker gevonden!";
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Inloggen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
    <section class="glass">
        <h1>Inloggen</h1>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="post" class="contact-form">
            <div class="form-group">
                <input type="number" name="nummer" placeholder="Gebruikersnummer" required>
            </div>
            <div class="form-group">
                <input type="password" name="wachtwoord" placeholder="Wachtwoord" required>
            </div>
            <button type="submit" name="knop" class="submit-btn">Inloggen</button>
        </form>
    </section>
</main>
</body>
</html>
