<?php
header('Content-Type: application/json');
// phpinfo();

$serverName = "localhost";
$username = "root";
$password = ""; // Change this to your actual password if needed
$charset = 'utf8mb4';
$db = "discord_replica";

//Creating a connection
try{
    $dsn="msqli:host=$serverName;dbname=$db";
    $options=[
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $pdo = new PDO("mysql:host=$serverName;dbname=$db",$username,$password,$options);

    // $conn = mysqli_connect($serverName, $username, $password,"discord_replica");
}
catch(PDOException $e){
    echo "dd";

    $response = [
        'status' => 'error',
        'eror_code' => $e->getCode(),
        'messege' => $e->getMessage(),
        'type' => 'database connection'
    ];
    http_response_code(503);
    echo json_encode($response);
    exit;


}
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