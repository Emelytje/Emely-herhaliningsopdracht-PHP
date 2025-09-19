<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "leerling") {
    header("Location: inlog.php");
    
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Leerling dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <nav>
        <a class="logo">Leerling</a>
        <ul class="nav-links">
            <li><a href="dashbord_leerling.php" class="active">Dashboard</a></li>
            <li><a href="leerling_resultaten.php">Resultaten</a></li>
            <li><a href="logout.php">Uitloggen</a></li>
        </ul>
    </nav>
</header>
<main class="container">
    <section class="glass">
        <h1>welkom <?php echo $_SESSION["naam"]; ?></h1>
        <p>Gebruik het menu om je resultaten te bekijken.</p>
    </section>
</main>
</body>
</html>
