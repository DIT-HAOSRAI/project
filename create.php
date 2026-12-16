<?php 

declare(strict_types=1);

require_once __DIR__ . '/database/config.php';
require_once __DIR__ . '/login.php';

function insert_fruit($conn, $crrnt_user) {
    if ($crrnt_user != false) {
        if ($crrnt_user['is_seller'] === 1) {
            $sql = "INSERT INTO `fruits` (`fruit_name`, `price`) VALUES ('lime', 30);";
        
            $stmt = $conn->prepare($sql);
            $stmt->execute();
        
            echo "<script>alert('Record saved successfully!');</script>";
        } else {
            echo "<script>alert('You are not a seller!');</script>";

        }
    } else {
        echo "No user selected...";
    }

}

$insrt_frt = insert_fruit($pdo, $current_user);

?>