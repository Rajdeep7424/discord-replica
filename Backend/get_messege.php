<?php
header('Content-Type: application/json');
require 'connection.php';
// phpinfo();

$serverName = "localhost";
$username = "root";
$password = ""; // Change this to your actual password if needed
$charset = 'utf8mb4';
$db = "discord_replica";


$id = file_get_contents('php://input');
$id = $id['id'];
// $channel_id = $_GET('channelId') ?? "0";
$channel_id = "1";

if(!$channel_id){
     http_response_code(400);
    echo json_encode(['error' => 'Channel ID is required']);
    exit;
}

try{
    $stm = $pdo->prepare('
        SELECT m.id,m.content,m.created_at,u.username
        FROM messeges m
        JOIN users u ON m.user_id = u.id
        WHERE m.channel_id = ?
        ORDER BY m.created_at DESC
        LIMIT 50
    
    ');
    $stm->execute([$channel_id]);
    $messeges = $stm->fetchAll(PDO::FETCH_ASSOC);

    

    echo json_encode(['status'=> 'success','messeges' => array_reverse($messeges)]);


}
catch(PDOException $e){
    http_response_code(400);
    echo json_encode(['status'=>'error','error' => $e->getMessage()]);
}

?>