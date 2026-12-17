<?php

if($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users
            WHERE username='$username'
            AND password='$password'";

    $result = $conn->query($sql);

    if($result->num_rows === 1) {
        $_SESSION["logged_in"] = true;
        echo "Du har loggat in.";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
</head>
<body>
    <from action ="index.php" method="POST">
        <input type="text" name="username">
        <input type="password" name="password">
        <button type="submit">REGISTER</button>
</form>
</body>
</html>