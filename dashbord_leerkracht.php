<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "leerkracht") {
    header("Location: inlog.php");
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Leerkracht dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <nav>
        <a class="logo">Leerkracht</a>
        <ul class="nav-links">
            <li><a href="dashbord_leerkracht.php" class="active">Dashboard</a></li>
            <li><a href="leerkracht_leerlingen.php">Leerlingen</a></li>
            <li><a href="leerkracht_klas_overzicht.php">Klasoverzicht</a></li>
            <li><a href="leerkracht_puntenboek.php">Puntenboek</a></li> 
            <li><a href="logout.php">Uitloggen</a></li>
           

        </ul>
    </nav>
</header>
<main class="container">
    <section class="glass">
        <h1>welkom <?php echo $_SESSION["naam"]; ?></h1>
        <p>Gebruik het menu om leerlingen te beheren of cijfers te bekijken.</p>
    </section>
</main>
</body>
</html>
