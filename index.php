<?php

$inmatat_lösenord = $_GET["password"];
 $rätt_lösenord = "ABC123_";

 if($inmatat_lösenord == $rätt_lösenord) {
// Loggar in användaren
echo "Du har loggat in.";
} else {
echo "Fel lösenord.";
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
