<?php



if (!IsSet($_SERVER["SERVER_NAME"])){
    $_SERVER["DOCUMENT_ROOT"] = "/var/www2/portal";
}
include ("config.php");


$connect_old_db = 1;
include ($factory["rootPath"]."func/func_shared.php");
include ($factory["rootPath"]."func/mysql_connect.php");
include ($factory["rootPath"]."func/mysql.php");

// Open Sync.sql
$fp = fopen($factory["rootPath"]."sql/migration/sync.sql","r");

$filename = Date("Ymd");
$fullFileName = $factory["rootPath"]."/files/factory/sync/".$filename.".log";
$logfile = fopen($fullFileName, "a+");


function writeLog($stream,$message){
    $line = Date("Y-m-d H:i:s")."\t ".$message."\n";
    fwrite($stream,$line);
}



$line=0;
if ($fp) {
    while (($buffer = fgets($fp, 4096)) !== false) {
        $line++;
        $buffer = trim($buffer);
        if ($buffer=="") continue;
        if (str_starts_with($buffer,"/*")){
            echo "<h3>".$line." ".$buffer."</h3>";
            writeLog($logfile,"\n---------------------------------------------------\n".$buffer); 
            continue;
        }
        writeLog($logfile,"QUERY: ".$buffer);
        echo "<code>".$line."<strong>QUERY: </strong>".$buffer."</code><br/>";
        $start = microtime(true);
        $sql = $db->prepare($buffer);
        $sql->execute();
        echo "<code><strong>RESULT:</strong>";
        writeLog($logfile,"RESULT".$sql->errno." | ". $sql->error);
        writeLog($logfile,"Affected rows: ".$sql->affected_rows);
        var_dump($sql);
        echo "</code><br/>";
        echo "<code>Seconds elapsed: ".microtime(true)-$start;
        writeLog($logfile,"Time: ".microtime(true)-$start);
        echo "<hr/>";

    }

    if (!feof($fp)) {
        echo "Error: unexpected fgets() fail\n";
    }

    fclose($fp);
}

?>