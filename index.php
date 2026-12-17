<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("localhost", "emanuell", "ABC123_", "store");

$sql = "INSERT INTO tabellnamn (name, password)"
VALUES ('test_1', '12345')";

$conn->query($sql);

?>
<!DOCTYPE html>
<html lang="sv">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>

<body>

    <header>
    </header>

    <nav>
    </nav>

    <main>
        <section>
        </section>

        <section>
        </section>
    </main>

    <footer>
    </footer>

</body>
</html>