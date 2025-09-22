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

if ($leerling > 0 && $puntenboek > 0 && $volgnummer > 0) {
    $sql = "DELETE FROM tblpunt
            WHERE leerlingnummer = $leerling
              AND puntenboeknummer = $puntenboek
              AND volgnummer = $volgnummer";
    $mysqli->query($sql);
}

header("Location: leerkracht_puntenboek.php?puntenboek=" . $puntenboek);
exit;

// intval = omzetten naar integer