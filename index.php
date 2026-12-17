<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("localhost", "emanuell", "ABC123_", "store");

$sql = "INSERT INTO tabellnamn (name, password)"
VALUES ('test_1', '12345')";

$conn->query($sql);

?>