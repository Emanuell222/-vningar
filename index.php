<?php

$inmatat_lösenord = $_GET["password"];
 $rätt_lösenord = "ABC123_";

if(isset($_GET["password"])) { // Ser om "password"-nyckeln är definier
    if($inmatat_lösenord == $rätt_lösenord) { // Jämför variablerna
        echo "Du har loggat in."; // Berättar att användaren har loggat
    } else {
        echo "Fel lösenord."; // Berättar att lösenordet är fel.
    }
} else {
    echo "Vänligen skriv ditt lösenord.";
}

?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>GET och IF-satser</title>
</head>

<body>
</body>
</html>
