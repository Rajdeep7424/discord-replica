<?php

$serverName = "localhost";
$username = "root";
$password = ""; // Change this to your actual password if needed
@
$userApi="https://randomuser.me/api/?gender=male";
//Creating a connection
try{
    $conn = mysqli_connect($serverName, $username, $password);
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
$context=stream_context_create([
        'http'  =>  ["timeout" => 5]]
     );


try {
    $query = "SELECT id,username,image FROM discord_replica.users ORDER BY id DESC LIMIT 20";
    $result = mysqli_query($conn, $query);
    if (!$result) {
        die("Query failed: " . mysqli_error($conn));

    }

    $users = array();

    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;

}
// Conditional debug output
    $debug = false; // Set to false in production
    if ($debug) {
        echo '<pre>';
        echo $users['0']['username'];
        echo '</pre>';
        exit; // Stop execution to avoid JSON output
    }



    mysqli_close($conn);
    if (empty($users)) {
        die("No users found in the database");
    }

    header('Content-Type: application/json');
    echo json_encode($users);

}catch(Exception $e) {

}


