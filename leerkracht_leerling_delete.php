<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "leerkracht") {
    header("Location: inlog.php");
}

$mysqli = new mysqli("localhost", "root", "", "puntenboek$");
$mysqli->query("SET NAMES utf8");

$nummer = $_GET["nummer"];

$mysqli->query("DELETE FROM tblpunt WHERE leerlingnummer = $nummer");
$mysqli->query("DELETE FROM tblgebruiker WHERE nummer = $nummer AND klas <> 'LKR'");

header("Location: leerkracht_leerlingen.php");
