<?php
require 'connection.php';
header('Content-Type: application/json');
session_start();

$input = file_get_contents('php://input');
$data = json_decode($input,true);
if (!empty($pdo)) {
    $conn =$pdo;
}

if($data){
//    $username = $data['username']??'';
    $email = filter_var($data['email']??'',FILTER_SANITIZE_EMAIL);
    $password = $data['password']??'';
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
//        http_response_code(400);
        echo json_encode(['error'=>'Invalid email']);
        exit;
    }
}
else{
    echo json_encode(['error'=>'Invalid email']);
    die();
}
//$email = '';
try {
        $query = $conn->prepare('SELECT id,password ,username ,name ,image FROM users WHERE email = ?');
        $query->execute([$email]);
        $results = $query->fetch();
        if($results){
            if(password_verify($password, $results['password'])){
                unset($results['password']);
                $_SESSION['username'] = $results['username'];
                $_SESSION['name'] = $results['name'];
                $_SESSION['user_id'] = $results['id'];
                $selector = bin2hex(random_bytes(6));
                $validator = bin2hex(random_bytes(25));
                $token = $selector.':'.$validator;

                $expires = date('Y-m-d H:i:s', time() + 60 * 60 * 24 * 2);
                //localhost
                setcookie('remember_token',$token,time()+(60*60*24*2),'/','localhost');

                //production
//                setcookie('remember_token',$token,time()+(60*60*24*7),'/','',true,true);

                $validator = hash('sha256', $validator);
                $stm = $conn->prepare('INSERT INTO remember_tokens(user_id,selector,hash_validator,expires_at) VALUES(?,?,?,?)');
                $result = $stm->execute([$_SESSION['user_id'],$selector,$validator,$expires]);
            echo json_encode(['status'=>'success','message'=>'Logged In Successfully',
                'username'=>$_SESSION['username'],
                'name'=>$_SESSION['name'],'image' => $results['image'],'id'=>$_SESSION['user_id']]);

            exit();


            }else{
                echo json_encode(['status'=>'error','message'=>'Wrong Password']);
                exit();
            }

        }else{
            echo json_encode(['status'=>'error','message'=>'Wrong Email']);
            exit();
        }


}catch(PDOException $e){
    echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
