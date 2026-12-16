<?php 

declare(strict_types=1);

require_once __DIR__ . '/database/config.php';
require_once __DIR__ . '/login.php';

function delete_fruit($conn, $crrnt_user) {
    if ($crrnt_user != false) {
        if ($crrnt_user['is_seller'] === 1) {
            $sql = "DELETE FROM `fruits` WHERE `fruit_name` = 'banana';";
        
            $stmt = $conn->prepare($sql);
            $stmt->execute();
        
            echo "<script>alert('Record deleted successfully!');</script>";
        } else {
            echo "<script>alert('You are not a seller!');</script>";
        }
    } else {
        echo "No user selected...";
    }

}

$insrt_frt = delete_fruit($pdo, $crrnt_user);

?>