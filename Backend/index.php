<?php
$serverName = "localhost";
$username = "root";
$password = ""; // Change this to your actual password if needed
@
$userApi="https://randomuser.me/api/?gender=male";
//Creating a connection
$conn = mysqli_connect($serverName, $username, $password);

if(!$conn){
    die("Connection failed: " . mysqli_connect_errot());
}
else{
    echo "Connected successfully <br>";
}

$database = "discord_replica";
$createDBQuery = "CREATE DATABASE IF NOT EXISTS $database";
$createTableQuery = "CREATE TABLE IF NOT EXISTS $database.users(
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    picture VARCHAR(255),
    onlineStatus  BOOLEAN NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY (username)
)";


mysqli_query($conn,$createDBQuery);
mysqli_query($conn,$createTableQuery);

function putUserData ($userApi){ 

for($i=0;$i<50;$i++){

$response = file_get_contents($userApi);

    if($response === false){
        die("Error fetching user data");
    }
    else{
      echo "User data fetched successfully<br>";
    }
    $userdata = json_decode($response,true);
    if(json_last_error() !== JSON_ERROR_NONE){
        die("Error decoding JSON data: " . json_last_error_msg());
    } else {
        echo "JSON data decoded successfully <br>";
    }

    if(empty($userdata['results'])){
        die("No user data found in the response");
    } else {
        echo "User data is available<br>";
    }

    $name =  $userdata['results'][0]['name']['first'] . " " . $userdata['results'][0]['name']['last'];
    $img =  $userdata['results'][0]['picture']['large'];

    $username = mysqli_real_escape_string($conn,$name);
    $picture = mysqli_real_escape_string($conn,$img);

    $insertQuery = "INSERT INTO $database.users (username, picture) VALUES ('$username', '$img')";

    if(mysqli_query($conn,$insertQuery)){
        echo "User $name inserted successfully <br>";
    } else {
        echo "Error inserting user: " . mysqli_error($conn) . "<br>";
    }

    
}

}


?>