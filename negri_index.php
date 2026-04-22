<?php
define('CONNECTION', 'mysql:host=localhost;
                      dbname=5cit_appContatti;
                      charset=utm8mb4');
define('USERNAME', 'bosco');
define('PWD', 'password');
define('DEBUG', true);
define('CONN', 'mysql:host=$username;dbname=$dbname, $username, $pwd');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    try {
    $pdo = new PDO(CONN);
    $pdo->setAttribute(PDO::ATTR_ERRMODE ,PDO::ERRMODE_EXCEPTION);

    $query = "SELECT * FROM contatti ORDER BY cognome, nome";
    $result = $pdo->query($query);
    if (!$result) {
        echo "error 2: query not correct";
        http_response_code(404);
        return;
    }
} catch (Exception $ex) {
    echo "Database error";
    http_response_code(403);
    return;
}
}