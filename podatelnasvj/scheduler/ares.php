<?php
set_time_limit(1200);
ini_set('max_execution_time',1200); 
ini_set ( "display_errors", 1);
ini_set ( "display_startup_errors", 1);
ini_set ( "html_errors", "1");
error_reporting(1);

// Supposed to run from CLI - fixed paths;

if (IsSet($_SERVER["SERVER_NAME"])){
    require_once ("../config.php");
    $emlpath = $podatelnaSvj["rootPath"]."/files/podatelnasvj/eml";
    $attpath = $podatelnaSvj["rootPath"]."/files/podatelnasvj/att";
}else{
    $_SERVER["DOCUMENT_ROOT"] = "/var/www2/portal";
    require_once ("/var/www2/portal/podatelnasvj/config.php");
    $emlpath = "/var/www2/portal/files/podatelnasvj/eml";
    $attpath = "/var/www2/portal/files/podatelnasvj/att";
}

require_once ($podatelnaSvj["basePath"]."func/func_podatelna.php");
require_once ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
require_once ($podatelnaSvj["rootPath"]."func/mysql.php");
require_once ($podatelnaSvj["rootPath"]."func/func_shared.php");




$query = "Select * from supplier WHERE active=1 AND countryCode='cz' AND (lastupdate IS NULL OR lastupdate<NOW()-INTERVAL 30 day) LIMIT 0,20";
//$query = "Select * from supplier WHERE active=1 AND (lastupdate IS NULL ) LIMIT 0,";
$sql   =  DBConnection->prepare($query);
$rows   = SQL_SelectRows($sql);



if ($rows){
    foreach($rows as $k=>$v){
        $updateData = Array();
        $insertData = Array();
        $data = supplier_GetAresData($v["ic"]);
        if ($data){
            
            if (property_exists($data,"kod")){
                echo "Chyba vstupu ".$v["ic"]." </br>";
                array_push($updateData,Array("s","note",$data->kod));
                array_push($updateData,Array("i","active",0));
            }else{
                echo $data->ico;    
                array_push($updateData,Array("s","note",""));
                // Kontrola zmena jmena
                if ($data->obchodniJmeno != $v["name"]){
                    echo "Rozdil jmen ".$v["name"]." -- ".$data->obchodniJmeno;
                    // Zmena obchodniho jmena - vytvorime novy zaznam
                    array_push($insertData,Array("s","ic",$data->ico));
                    array_push($insertData,Array("s","name",$data->obchodniJmeno));
                    array_push($insertData,Array("s","extractModel",$v["extractModel"]));
                    array_push($insertData,Array("s","lastupdate",date("Y-m-d H:i:s")));
                    array_push($insertData,Array("i","active",1));
                    if (property_exists($data,"dic")){
                        array_push($insertData,Array("s","dic",$data->dic));
                    }    
                    // Stary zaznam nastavime na neaktivni
                    array_push($updateData,Array("i","active",0));
                }else{
                    echo "Zadna zmena";
                }
            }
        }else{
            array_push($updateData,Array("s","note","CURL INIT FAILED"));
            array_push($updateData,Array("i","active",0));
        }
        echo "</br>";
        array_push($updateData,Array("s","lastupdate",date("Y-m-d H:i:s")));
        $sqlResult  = SQL_Update2("supplier",$updateData,'supplier_id',$v["supplier_id"],"i");
        if (count($insertData)>0){
            $sqlResult = SQL_Insert("supplier",$insertData);
        }

        sleep(3);
    }
}




?>