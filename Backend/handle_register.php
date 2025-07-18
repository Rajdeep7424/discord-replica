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
    $query = $conn->prepare('SELECT 1  FROM users WHERE email = ?');
    $query->execute([$email]);
    $results = $query->fetch();
    if ($results) {
        $r = trim($results['password'], '\n');
        if (password_verify($password, $results['password'])) {
            $_SESSION['username'] = $results['username'];
            $_SESSION['name'] = $results['name'];
            $_SESSION['session_token'] = bin2hex(random_bytes(32));

            echo json_encode(['status' => 'success', 'message' => 'Logged In Successfully',
                'session_token' => $_SESSION['session_token'], 'username' => $_SESSION['username'],
                'name' => $_SESSION['name'], 'sid' => session_id() ?? 'dd']);
            exit();


        } else {
            echo json_encode(['status' => 'error', 'message' => 'Wrong Password']);
            exit();
        }

    } else {
        echo json_encode(['status' => 'error', 'message' => 'Wrong Email']);
        exit();
    }


} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
