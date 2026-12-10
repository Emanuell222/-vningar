<?php
session_start();

$inmatat_lösenord = $_GET["password"];
$rätt_lösenord = "ABC123_";

if(isset($_SESSION["logged_in"])) {
    echo "Du är inloggad.";
} else {
    if(isset($_GET["password"])) {
        if($inmatat_lösenord == $rätt_lösenord) {
            $_SESSION["logged_in"] = true;
        } else {
            echo "Fel lösenord.";
        }
    } else {
        echo "Vänligen skriv ditt lösenord.";
    }
}
?>
