<?php

declare(strict_types=1);

require_once __DIR__ . '/database/config.php';

function login_user(PDO $conn): array|false {

    $username = 'user_b';
    $passw = 'abc';

    $qry = "
        SELECT * FROM users
        WHERE username = :username
    ";

    $stmt = $conn->prepare($qry);

    $stmt->execute([
        ':username' => $username
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && $passw == $user['password']) {
        return $user;
    }

    return false;
}

$crrnt_user = login_user($pdo);

if ($crrnt_user == false) {
    echo "no current user....";
} else {
    echo $crrnt_user['username'];
}



?>
