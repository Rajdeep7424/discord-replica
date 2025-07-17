<?php
require 'connection.php';
$userApi="https://randomuser.me/api/?gender=male";

function putUserData ($userApi,$conn){
     $context=stream_context_create([
        'http'  =>  ["timeout" => 5]]
     );
    
     
for($i=0;$i<200;$i++){
    
        
        $response = file_get_contents($userApi,false,$context);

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
    $username=$userdata['results'][0]['login']['username'];
    $password=$userdata['results'][0]['login']['password'];
    $email=$userdata['results'][0]['email'];
    $country=$userdata['results'][0]['location']['country'];
    $state=$userdata['results'][0]['location']['state'];
    $phone=$userdata['results'][0]['phone'];
    $age=$userdata['results'][0]['dob']['age'];
    $name =  $userdata['results'][0]['name']['first'] . " " . $userdata['results'][0]['name']['last'];
    $img =  $userdata['results'][0]['picture']['large'];


    try {

    $insertQuery = $conn->prepare("INSERT INTO users (email,username,password,name,image,country,state,age) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $insertQuery->execute([$email,$username,password_hash($password,PASSWORD_DEFAULT),$name,$img,$country,$state,$age]);
    }catch (PDOException $e){

        echo "Error inserting user: " . $e->getMessage() . "<br>";
    }

    
}

}

//putUserData($userApi,$pdo);


?>