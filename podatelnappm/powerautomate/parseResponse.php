
<?php
session_start();
include ("../config.php");

include ($podatelnaPPM["basePath"]."func/func.php");
include ($podatelnaPPM["basePath"]."func/func_podatelnappm.php");
include ($podatelnaPPM["rootPath"]."func/mysql_connect.php");
include ($podatelnaPPM["rootPath"]."func/mysql.php");
include ($podatelnaPPM["rootPath"]."func/email.php");


$filename = Date("U");
$fullFileName = $podatelnaPPM["rootPath"]."files/podatelnappm/extractResponse/p".$filename.".txt";

$myfile = fopen($fullFileName, "a+");

// Retrieve the raw POST data
$jsonData = file_get_contents('php://input');

// Decode the JSON data into a PHP associative array
$data = json_decode($jsonData, true);


// Get Request from SQL
$request = PodatelnaPPMGetInvoiceExtractRequestById(@$data["request_id"]);
if (!$request){
    die("Missing RequestID");
}

$vendors = PodatelnaPPMGetVendorsToMatch();
$subjects= PodatelnaPPMGetIcSubjects();

$flag = false;
$extractModel = "model_1";
$sqlData = Array(
    Array("i","requestId",$data["request_id"]),
    Array("s","parseData",@$data["fullText"]),
    Array("s","filename",$filename)
);
$requestData = Array(
    Array("s","responseDateTime",date("Y-m-d H:i:s"))
);

$vendorMatch = false;
if ($vendors){
    if(array_key_exists("fullText",$data)){
        foreach($vendors as $k=>$v){
            $pos = strpos($data["fullText"],$v["ic"]);
            if ($pos !== false){
                $flag = true; // nalezena shoda
                $vendorMatch = $v;
                $extractModel = $v["extractModel"] == "" ? "model_1" : $v["extractModel"];
                fwrite($myfile,"Nalezeno : IC:".$v["ic"].", Nazev:".$v["name"].",model:".$v["extractModel"]."\r\n");
                PodatelnaPPMSetVendorHitMatch($v["ic"]);
                break;
            }
            if ($v["dic"]!=""){
                $pos = strpos($data["fullText"],$v["dic"]);
                if ($pos !== false){
                    $flag = true; // nalezena shoda
                    $vendorMatch = $v;
                    $extractModel = $v["extractModel"] == "" ? "model_1" : $v["extractModel"];
                    fwrite($myfile,"Nalezeno podle DIC : IC:".$v["ic"].", DIC:".$v["dic"].", Nazev:".$v["name"].",model:".$v["extractModel"]."\r\n");
                    break;
                }
            }
        }
    }
}

// Pokud existuje vendor, dohledame model, zjistime zalohy
if ($vendorMatch){
    $model = PodatelnaPPMGetSupplierExtractModel($extractModel);
    fwrite($myfile,"Model:".$model["model"].", zalohyModel:".$model["zalohyModel"]."\r\n");
    if ($model["zalohyModel"]!=""){
        $pos = strpos($data["fullText"],$model["zalohyText"]);
        if ($pos !== false){
            $flag = true; // nalezena shoda
            $extractModel = $model["zalohyModel"];
            fwrite($myfile,"Nalezen model pro zalohy '".$model["zalohyModel"]."', nalezena klicove fraze: ".$model["zalohyText"]."\r\n");
        }else{
            fwrite($myfile,"Nalezen model pro zalohy '".$model["zalohyModel"]."', nenalezena klicova fraze: ".$model["zalohyText"]."\r\n");
        }
    }
}


// Hledame objekt
$subjectMatch = Array();
if ($subjects){
    if(array_key_exists("fullText",$data)){
        foreach($subjects as $k=>$v){
            $pos = strpos($data["fullText"],$v["id_num"]); 
            if ($pos !== false){
                $subjectMatch = $v;
                fwrite($myfile,"Nalezen Objekt : IC:".$v["id_num"].", Nazev:".$v["name"]."\r\n");
                fwrite($myfile,serialize($v)."\r\n");
                break;
            }
        }
    }
}



// Nastav model a VendorId
if ($vendorMatch){
    array_push($sqlData,Array("s","vendorId",$vendorMatch["ic"]));    
}else{
    fwrite($myfile,"Dodavatel nebyl nalezen\r\n");
}

if (array_key_exists("id_num",$subjectMatch)){
    array_push($sqlData,Array("s","customerId",$subjectMatch["id_num"]));    
}else{
    fwrite($myfile,"Objekt nebyl nalezen\r\n");
}

array_push($sqlData,Array("s","model",$extractModel));

$sqlResult = SQL_Insert("podatelna_ppm_invoice_extract_data",$sqlData);
if ($sqlResult->error==""){
    $newRequest = PodatelnaPPMCreateExtractRequest($request["attachmentId"],"extractInvoice",$extractModel);
    echo "New RequestId:".$newRequest;

    $updateData = Array(Array("s","responseDateTime",date("Y-m-d H:i:s")));
    $updateResult = SQL_Update("podatelna_ppm_invoice_extract_request",$data["request_id"],$updateData);
}
var_dump($sqlResult);

fwrite($myfile, $jsonData);
fclose($myfile);


