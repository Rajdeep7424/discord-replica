<?php
$serverName = "localhost";
$username = "root";
$password = ""; // Change this to your actual password if needed
@
$userApi="https://randomuser.me/api/?gender=male";
//Creating a connection
$conn = mysqli_connect($serverName, $username, $password);

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
$query = "SELECT id,username,picture FROM discord_replica.users WHERE ID <= 20";
$result = mysqli_query($conn, $query);
if(!$result){
    die("Query failed: " . mysqli_error($conn));
}

$users = array();

while($row = mysqli_fetch_assoc($result)){
    $users[] = $row;
}
mysqli_close($conn);
if(empty($users)){
    die("No users found in the database");
} 

header('Content-Type: application/json');
echo json_encode($users);
?> 