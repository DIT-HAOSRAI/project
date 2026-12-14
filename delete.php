<?php 

declare(strict_types=1);

require_once __DIR__ . '/database/config.php';

function delete_fruit($conn) {
    $sql = "DELETE FROM `fruits` WHERE `fruit_name` = 'guava';";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    echo "<script>alert('Record deleted successfully!');</script>";



}

$insrt_frt = delete_fruit($pdo);

?>