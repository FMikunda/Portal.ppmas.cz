<?php

if(isset($_SERVER["SERVER_NAME"]) && ($_SERVER["SERVER_NAME"]=="127.0.0.1" ||  (in_array($_SERVER["SERVER_NAME"],Array("portal.localhost","ppmas.localhost"))))){
    mysqli_report(MYSQLI_REPORT_OFF);
    $db_host        = '127.0.0.1';
    $db_user        = 'root';
    $db_pass        = 'Harsco123$';
    $db_database    = 'ppmas2'; 
    $db_port = '3306';

}else{
    mysqli_report(MYSQLI_REPORT_OFF);
    $db_host        = '127.0.0.1';
    $db_user        = 'root-www';
    $db_pass        = 'cdc2013';
    $db_database    = 'ppmas2'; 
    $db_port = '3306';
    
}


try {
	$db = mysqli_connect($db_host,$db_user,$db_pass,$db_database,$db_port);
	mysqli_query ($db,"set names utf8");
    DEFINE ("DBConnection",$db);
} catch (Exception $e) {
	die(var_dump($e));
}


// Connect OLD DB
if (IsSet($connect_old_db) && $connect_old_db==1){
    if(isset($_SERVER["SERVER_NAME"]) && ($_SERVER["SERVER_NAME"]=="127.0.0.1" ||  (in_array($_SERVER["SERVER_NAME"],Array("portal.localhost"))))){
        mysqli_report(MYSQLI_REPORT_OFF);
        $db_host        = '127.0.0.1';
        $db_user        = 'root';
        $db_pass        = 'Harsco123$';
        $db_database    = 'ppmas'; 
        $db_port = '3306';
    
    }else{
        mysqli_report(MYSQLI_REPORT_OFF);
        $db_host        = '127.0.0.1';
        $db_user        = 'root-www';
        $db_pass        = 'cdc2013';
        $db_database    = 'ppmas'; 
        $db_port = '3306';
        
    }
    $db = mysqli_connect($db_host,$db_user,$db_pass,$db_database,$db_port);
    mysqli_query ($db,"set names utf8");
    DEFINE ("DBConnectionOLD",$db);
}



?>


