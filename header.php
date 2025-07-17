<?php
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['session_token'])){
    header("Location: login.php");
    exit;
}
?>


