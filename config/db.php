<?php
function db(){
    $host = 'localhost';
    $db = 'kari_db';
    $user = 'root';
    $password = '123456';
    $options = [
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false
    ];
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4;";
    try{
        $pdo = new PDO($dsn, $user, $password, $options);
        return $pdo;
    }
    catch(PDOException $e){
        error_log("Error: ". $e->getMessage());
        http_response_code(500);
        exit('Something went wrong');
    }

}

function redirect(string $url, int $statusCode = 302):never {
    header("Location: $url", true, $statusCode);
    exit;
}

function e(mixed $value):string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
