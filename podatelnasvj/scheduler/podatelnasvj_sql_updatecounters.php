<?php
set_time_limit(1200);
ini_set('max_execution_time',1200); 
ini_set ( "display_errors", 1);
ini_set ( "display_startup_errors", 1);
ini_set ( "html_errors", "1");
error_reporting(1);

if (IsSet($_SERVER["SERVER_NAME"])){
    require_once ("../config.php");
    $emlpath = $podatelnaSvj["rootPath"]."/files/podatelnasvj/eml";
    $attpath = $podatelnaSvj["rootPath"]."/files/podatelnasvj/att";
}else{
    require_once ("/var/www2/portal/podatelnasvj/config.php");
    $_SERVER["DOCUMENT_ROOT"] = "/var/www2/portal";
    $emlpath = "/var/www2/portal/files/podatelnasvj/eml";
    $attpath = "/var/www2/portal/files/podatelnasvj/att";
}

require_once ($podatelnaSvj["basePath"]."func/func.php");
require_once ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
require_once ($podatelnaSvj["rootPath"]."func/mysql.php");


// Update values for total rows & dashboard


//1. Total attachments
$updateQuery = Array(
    "processatt"=>Array(
            "query"=>"Select count(a.id) from podatelna_svj_email_attachment a JOIN podatelna_svj_email_attachment_state s ON a.state=s.id AND s.allowManual=1"
    ),
    "processeml"=>Array(
            "query"=>"Select count(a.id) from podatelna_svj_email_inbox a JOIN podatelna_svj_email_state s ON a.state=s.id AND s.unprocessed=1"
    ),
    "processdraft"=>Array(
            "query"=>"Select count(id) from podatelna_svj_invoice WHERE draftComplete=1 AND faktura_id IS NULL"
    ),"invoices"=>Array(
            "query"=>"Select count(id) from podatelna_svj_invoice WHERE draftComplete=1 AND faktura_id IS NOT NULL"
    )
);

foreach($updateQuery as $item=>$data){

    echo "processing ".$item."\r\n";
    $sql = DBConnection->prepare($data["query"]);
    $count = SQL_SelectValue($sql);
    $updateData = Array(
        Array("s","item",      $item),
        Array("i","rowcount",  $count)
    );
    $result = SQL_Update2("podatelna_svj_counter",$updateData,"item",$item,"s");
    echo $result->error;

}


    



?>