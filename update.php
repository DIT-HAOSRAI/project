<?php 

declare(strict_types=1);

require_once __DIR__ . '/database/config.php';

function update_fruit($conn) {
    if ($crrnt_user['is_seller'] === 1) {
        $sql = "UPDATE `fruits` SET `fruit_name` = 'guava' WHERE `fruit_name` = 'Guava';";
    
        $stmt = $conn->prepare($sql);
        $stmt->execute();
    
        echo "<script>alert('Record updated successfully!');</script>";
    } else {
        echo "<script>alert('You are not a seller!');</script>";
    }
}

$insrt_frt = update_fruit($pdo);

?>