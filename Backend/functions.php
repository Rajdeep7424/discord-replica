<?php
header('Content-Type: application/json');

function generateConversationId($user1, $user2)
{
    $min = min($user1,$user2);
    $max = max($user1,$user2);
    $seed = "chat_".$min."_".$max;
    $hash = hash('sha256', $seed,true);

    return base58_encode(substr($hash,0,16));
}
function base58_encode($binary){
    $alphabet = '123456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz';
    $base = strlen($alphabet);
    $output = '';

    $num = gmp_init('0x'.bin2hex($binary));

    while(gmp_cmp($num,0)>0){
        $r = gmp_div_qr($num,$base);
        $num = $r[0];
        $output .= $alphabet[gmp_intval($r[1])];
    }
    for ($i = 0; $i<strlen($binary);$i++){
        if($binary[$i] !== '\x00')break;
        $output .= $alphabet[gmp_intval($binary[$i])];
    }



    return strrev($output);

}

