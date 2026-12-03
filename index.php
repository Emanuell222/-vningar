<?php

$name = "Emanuell";
// Get Request

$value = $_GET["index"];

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>
    <p>
        <?php echo "Hej $name, du har valt $value"; ?>
    </p> 

</body>
</html>
