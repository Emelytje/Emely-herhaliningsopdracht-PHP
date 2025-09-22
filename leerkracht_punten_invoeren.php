<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "leerkracht") {
    header("Location: inlog.php");
    exit;
}

$mysqli = new mysqli("localhost", "root", "", "puntenboek$");
$mysqli->query("SET NAMES utf8");

if (isset($_POST["puntenboeknr"])) {
    $puntenboeknr = intval($_POST["puntenboeknr"]);
    $scores = $_POST["score"];
    $maxima = $_POST["maximum"];

    foreach ($scores as $leerlingnr => $score) {
        $score = intval($score);
        $max = intval($maxima[$leerlingnr]);

        if ($score >= 0 && $max > 0) {
            $sql = "INSERT INTO tblpunt (leerlingnummer, puntenboeknummer, score, maximum)
                    VALUES ($leerlingnr, $puntenboeknr, $score, $max)";
            $mysqli->query($sql);
        }
    }
}

header("Location: leerkracht_puntenboek.php?puntenboek=" . $puntenboeknr);
exit;
