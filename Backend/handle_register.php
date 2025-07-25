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
    $displayname = filter_var($data['displayname'], FILTER_SANITIZE_STRING);
    if ( !$email ) {
//        http_response_code(400);
        echo json_encode(['status' => 'error','error' => 'Invalid email']);
        exit;
    }
    elseif (!$username){
        echo json_encode(['status' => 'error','error' => 'Invalid username']);
        exit;
    }
    elseif (!$displayname){
        echo json_encode(['status' => 'error','error' => 'Invalid displayname']);
        exit;
    }
} else {
    echo json_encode(['status' => 'error','error' => 'Invalid email']);
    die();
}
//$email = '';
try {
    $query = $conn->prepare('SELECT (EXISTS(SELECT 1 FROM users WHERE email = ?))AS exist');
    $query1 = $conn->prepare('SELECT (EXISTS(SELECT 1 FROM users WHERE username = ?))AS exist');
    $query2 = $conn->prepare('SELECT(EXISTS(SELECT 1 FROM users WHERE displayname = ?)) AS exist');
    $query->execute([$email]);
    $query1->execute([$username]);
    $query2->execute([$displayname]);
    $row= $query->fetch();
    $row1= $query1->fetch();
    $row2= $query2->fetch();

    $results = $row['exist'];
    $results1 = $row1['exist'];
    $reuslts2 = $row2['exist'];

    if ($results == 1) {
        echo json_encode(['status'=>'error','error' => 'Email already exists']);
    }
    elseif($results1==1){
        echo json_encode(['status'=>'error','error' => 'Username already exists']);
    }
    elseif($reuslts2==1){
        echo json_encode(['status'=>'error','error' => 'Displayname already exists']);
    }
    else{
        try {

        $query = $conn->prepare('INSERT INTO users (username, email, password, displayname) VALUES (?, ?, ?, ?)');
        $results = $query->execute([$username, $email, $password, $displayname]);
        if ($results) {
            echo json_encode(['status'=>'success','message'=>'User created']);
            exit();
        }
           }catch(PDOException $e){
            echo json_encode(['status'=>'error','message'=>$e->getMessage()]);


        }
    }


} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
