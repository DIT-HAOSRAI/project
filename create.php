<?php 

declare(strict_types=1);

require_once __DIR__ . '/database/config.php';

function insert_fruit($conn) {
    $sql = "INSERT INTO `fruits` (`fruit_name`, `price`) VALUES ('Guava', 100);";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    echo "<script>alert('Record saved successfully!');</script>";



}

$insrt_frt = insert_fruit($pdo);

?>