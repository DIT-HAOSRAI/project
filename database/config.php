<?php
$dbhost = 'localhost';
$dbname = 'fruitsdb';
$dbuser = 'root';
$dbpass = '';
$dsn = "mysql:host={$dbhost};dbname=$dbname;charset=utf8mb4";

$options = [
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    //code...
    $pdo = new PDO($dsn, $dbuser, $dbpass, $options);
} catch (PDOException $e) {
    //throw $th;
    http_response_code(500);
    exit("DB connection failed: " . htmlspecialchars($e->getmessage(), ENT_QUOTES, 'UTF-8'));
}

$current_user = [
    'username' => 'basta_tao_ako_kunwari',
    'is_seller' => 1
]

// echo '<pre>';
// print_r($pdo);
// echo '</pre>';

?>