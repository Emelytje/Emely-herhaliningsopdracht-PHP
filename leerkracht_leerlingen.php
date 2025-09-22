<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "leerkracht") {
    header("Location: inlog.php");
}

$mysqli = new mysqli("localhost", "root", "", "puntenboek$");
$mysqli->query("SET NAMES utf8");

$sqlLeerlingen = "
    SELECT nummer, voornaam, naam, klas
    FROM tblgebruiker
    WHERE klas <> 'LKR'
    ORDER BY klas, naam, voornaam
";
$resultLeerlingen = $mysqli->query($sqlLeerlingen);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Leerlingen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <nav>
        <a class="logo">Leerkracht</a>
        <ul class="nav-links">
            <li><a href="dashbord_leerkracht.php">Dashboard</a></li>
            <li><a href="leerkracht_leerlingen.php" class="active">Leerlingen</a></li>
            <li><a href="leerkracht_klas_overzicht.php">Klasoverzicht</a></li>
            <li><a href="leerkracht_puntenboek.php">Puntenboek</a></li>
            <li><a href="logout.php">Uitloggen</a></li>
            

        </ul>
    </nav>
</header>
<main class="container">
    <section class="glass">
        <h1>Alle leerlingen</h1>
        <table>
            <tr><th>Naam</th><th>Klas</th><th>Acties</th></tr>
            <?php while ($leerling = $resultLeerlingen->fetch_assoc()) { ?>
                <tr>
                    <td>
                        <a href="leerkracht_leerling_detail.php?nummer=<?php echo $leerling['nummer']; ?>">
                            <?php echo $leerling["voornaam"] . " " . $leerling["naam"]; ?>
                        </a>
                    </td>
                    <td><?php echo $leerling["klas"]; ?></td>
                    <td>
                        <a href="leerkracht_leerling_edit.php?nummer=<?php echo $leerling['nummer']; ?>">Wijzig</a> |
                        <a href="leerkracht_leerling_delete.php?nummer=<?php echo $leerling['nummer']; ?>"
                           onclick="return confirm('Leerling en al zijn punten verwijderen?');">Verwijder</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </section>
</main>
</body>
</html>
