<?php 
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