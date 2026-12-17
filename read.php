<?php

declare(strict_types=1);

require_once __DIR__ . '/database/config.php';
require_once __DIR__ . '/login.php';

function get_all_fruits($conn) {
    $sql = "SELECT * FROM `fruits`";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $all_fruits = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $all_fruits;
}

$all_fruits = get_all_fruits($pdo);

foreach ($all_fruits as $fruit) {
    echo "NAME: " . $fruit['fruit_name'] . "<br>";
    echo "PRICE: " . $fruit['price'] . "<br>" . "<br>";
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
</head>
<body>
    <h1><?= $crrnt_user['username'] ?></h1><br>
</body>
</html>