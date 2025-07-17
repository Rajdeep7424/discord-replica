<?php
    $b = password_hash(1234,PASSWORD_DEFAULT);
    echo $b."<br>";
    $c = '$2y$10$qtNiX/Kkd8/laxUDZalMhOqL3vtJr6ST93r8QibFHoqUDDi0mB5Li';
    echo $c."<br>";
    $a= password_verify(1234,$c);
    if($a){
        echo "dd";
    }
    else{
        echo "cc";
    }
    echo "<br> olkl";


?>