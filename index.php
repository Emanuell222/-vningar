
<?php
$user = $_GET["user"] ?? 0;
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>GET och IF-satser</title>
</head>

<body>

    <h1>Välkommen till min hemsida!</h1>

    <?php

    if ($user == 1) {
        echo "<h2>Hej användare 1!</h2>";
        echo "<p>Du är inloggad som användare nummer 1.</p>";
        echo "<ul>";
        echo "<li>Programmering</li>";
        echo "<li>Webbutveckling</li>";
        echo "<li>Datorteknik</li>";
        echo "</ul>";
    }

    else if ($user == 2) {
        echo "<h2>Hej användare 2!</h2>";
        echo "<p>Du är inloggad som användare nummer 2.</p>";
        echo "<ul>";
        echo "<li>Elektronik</li>";
        echo "<li>Elteknik</li>";
        echo "<li>Installation</li>";
        echo "</ul>";
    }

    else {
        echo "<h2>Välkommen, okänd användare!</h2>";
        echo "<p>Testa att skriva ?user=1 eller ?user=2 i webbadressen.</p>";
    }

    ?>

</body>
</html>
