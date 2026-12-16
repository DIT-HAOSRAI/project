<?php 

declare(strict_types=1);

require_once __DIR__ . '/database/config.php';

function insert_fruit($conn, $crrnt_user) {
    if ($crrnt_user['is_seller'] === 1) {
        $sql = "INSERT INTO `fruits` (`fruit_name`, `price`) VALUES ('blueberry', 30);";
    
        $stmt = $conn->prepare($sql);
        $stmt->execute();
    
        echo "<script>alert('Record saved successfully!');</script>";
    } else {
        echo "<script>alert('You are not a seller!');</script>";

    }

}

$insrt_frt = insert_fruit($pdo, $current_user);

?>