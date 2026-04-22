<?php
$a = Array('1245-25-0-001','1245-25-0-001_0','1245-25-0-001_1');

foreach($a as $s){
    echo $s ." - ".strpos($s,"_")." - ";
    echo  strpos($s,"_") ? substr($s,0,strpos($s,"_")) : $s;
    echo "</br>";
}


?>