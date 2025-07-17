<?php
require 'connection.php';
header('Content-Type: application/json');


$searchFriend = file_get_contents('php://input');
$searchFriend = json_decode($searchFriend,true);
$searchFriend = '%'.$searchFriend['chatSearch'].'%';
//$searchFriend = '%'.'a'.'%';

$query = $pdo->prepare("SELECT DISTINCT id,name,username,image FROM users WHERE username LIKE ? OR name LIKE ? LIMIT 10 ");
$query->execute([$searchFriend,$searchFriend]);
$results = $query->fetchAll();

echo json_encode($results);