<?php

header('Content-Type: application/json');
$serverName = "localhost";
$username = "root";
$password = ""; // Change this to your actual password if needed
@
$userApi="https://randomuser.me/api/?gender=male";
//Creating a connection
try{
    $conn = mysqli_connect($serverName, $username, $password,"discord_replica");
}
catch(Exception $e){

    $response = [
        'status' => 'eror',
        'eror_code' => mysqli_connect_errno(),
        'messege' => mysqli_connect_error(),
        'type' => 'database connection'
    ];
    http_response_code(503);
    echo json_encode($response);
    exit;
}



$data = json_decode(file_get_contents("php//:input"));
$data = ['userId' =>"1",'channelId' =>"1",'content' =>"hloo"];

$user_id = $data['userId'] ?? 0;
$channel_id =$data['channelId'] ?? 0;
$content = $data['content'] ?? " ";

if(!is_numeric($user_id) || $user_id <= 0 ||!is_numeric($channel_id) || $channel_id <= 0 || empty($content) ){
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
    exit;
}
try{
    $stm = "INSERT INTO messeges(user_id,channel_id,content) VALUES($user_id,$channel_id,'hlo')";
    echo " dws";
    $result = mysqli_query($conn,$stm);

    
    
    $messege_id=mysqli_insert_id($conn);
    
    $stm = "SELECT m.id,m.content,m.created_at,u.username
    FROM messeges m
    JOIN users u ON m.user_id = u.id
    WHERE m.id = $messege_id 
    
    ";

    $result = mysqli_query($conn,$stm);
    $messege = mysqli_fetch_row ($result);
    echo json_encode(['succes' => 'true','messege'=> $messege]);
    
}
catch(Exception $e){
    http_response_code(500);
    echo json_encode(['error' => 'Database error'. $e->getMessage()]);
};

?>