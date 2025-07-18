<?php

require 'connection.php';
header('Content-Type: application/json');
session_start();

$input = file_get_contents('php://input');
$data = json_decode($input, true);
$conn = $pdo;

if ($data) {
    $username =filter_var($data['username'],FILTER_SANITIZE_STRING);
    $email = filter_var($data['email'], FILTER_SANITIZE_EMAIL);
    $password = $data['password'];
    $password = password_hash($password, PASSWORD_DEFAULT);
    if (!$username || !$email ) {
//        http_response_code(400);
        echo json_encode(['error' => 'Invalid email']);
        exit;
    }
} else {
    echo json_encode(['error' => 'Invalid email']);
    die();
}
//$email = '';
try {
    $query = $conn->prepare('SELECT
    (EXISTS(SELECT 1 FROM users WHERE email = ?)
        OR
    (EXISTS(SELECT 2 FROM users WHERE name = ?        
    )) AS exist');
    $query->execute([$email,$username]);
    $row= $query->fetch();
    $results = $row['exist'];

    if ($results == 1) {
        echo json_encode(['status'=>'error','error' => 'Email already exists']);
    }
    elseif($results==2){
        echo json_encode(['status'=>'error','error' => 'Username already exists']);
    }
    else{
        $query = $conn->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
        $results = $query->execute([$username, $email, $password]);
        if ($results) {
            json_encode(['status'=>'success','message'=>'User created']);
        }
    }


} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
