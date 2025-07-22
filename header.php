<?php
    require 'Backend/connection.php';
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['user_id']) AND isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    list($selector, $validator) = explode(':', $token);


    if (!empty($pdo)) {
        $stm = $pdo->prepare("SELECT * FROM remember_tokens WHERE selector = ? AND expires_at >= NOW()");
    $stm->execute([$selector]);
    }
    $result = $stm->fetch();
    if(empty($result) AND hash_equals($result['hash_validator'],hash('sha256',$validator)) ) {
        $_SESSION['user_id'] = $result['user_id'];

        $this->rotateRememberToken($result['user_id'], $selector);
    }

}elseif (!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

function rotateRememberToken($id, $selector) {
    if (!empty($pdo)) {
        $stm = $pdo->prepare("DELETE FROM remember_tokens WHERE selector = ?");
    }
    $stm->execute([$selector]);
    $selector = bin2hex(random_bytes(6));
    $validator = bin2hex(random_bytes(25));
    $token = $selector.':'.$validator;
    $expires = date('Y-m-d H:i:s', time() + 60 * 60 * 24 * 2);

    //localhost
    setcookie('remember_token',$token,time()+(60*60*24*7),'/','localhost');

    //production
//                setcookie('remember_token',$token,time()+(60*60*24*7),'/','',true,true);

    $validator = hash('sha256', $validator);
    $stm = $pdo->prepare('INSERT INTO remember_tokens(user_id,selector,hash_validator,expires_at) VALUES(?,?,?,?)');
    $result = $stm->execute([$_SESSION['user_id'],$selector,$validator,$expires]);


}




