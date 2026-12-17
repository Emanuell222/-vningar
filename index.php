<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO tabellnamn (name, password) VALUES (?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();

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