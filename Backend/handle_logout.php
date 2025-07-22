<?php
require 'connection.php';
session_start();
$_SESSION = array();
session_unset();
session_destroy();



if(isset($_COOKIE['remember_token'])){
    list($selector, $validator) = explode(':', $_COOKIE['remember_token']);
    if (!empty($pdo)) {
        $pdo->prepare("DELETE FROM remember_tokens WHERE selector = ?")->execute([$selector]);
    }

    setcookie('remember_token','',time()-3600,'/','localhost');
}

//echo json_encode(['status'=>'success','message'=>'Logged out',]);
header("Location: ../login.php");