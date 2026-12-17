<?php
session_start();
$correctPassword = "ABC123_";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if($password == $correctPassword) {
        // Logga in.
        $_SESSION["logged_in"] = true;
        $_SESSION["username"] = $username;
    }
}
