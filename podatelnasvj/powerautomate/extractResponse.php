
<?php
session_start();
include ("../config.php");

include ($podatelnaSvj["basePath"]."func/func.php");
include ($podatelnaSvj["basePath"]."func/func_podatelna.php");
include ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
include ($podatelnaSvj["rootPath"]."func/mysql.php");
include ($podatelnaSvj["rootPath"]."func/email.php");
include ($podatelnaSvj["rootPath"]."func/func_shared.php");


$filename = Date("U");
$fullFileName = $podatelnaSvj["rootPath"]."files/podatelnasvj/extractResponse/".$filename.".txt";

$myfile = fopen($fullFileName, "a+");

// Retrieve the raw POST data
$jsonData = file_get_contents('php://input');

// Decode the JSON data into a PHP associative array
$data = json_decode($jsonData, true);
//var_dump($data);

fwrite($myfile, $jsonData);

// Get Request from SQL
$request = PodatelnaSvjGetInvoiceExtractRequestById(@$data["requestId"]);
$parseRequest = PodatelnaSvjGetParsedDataForExtractRequest(@$data["requestId"]);

// Invalid request
If (!$request){
    fwrite($myfile, "Invalid Request");
    fclose($myfile);
    echo "Invalid request";
    var_dump($data);
    die();
}

//write to SQL
$insertData = Array(  
    Array("s","model",$data["model"]),
    Array("s","requestId",$data["requestId"]),
    Array("s","filename",$filename),
    Array("s","invoiceId",(filter_var($data["invoiceId"],FILTER_SANITIZE_NUMBER_INT))),
    Array("d","invoiceIdScore",$data["invoiceIdScore"]),
    Array("s","bankAccount",$data["bankAccount"]),
    Array("d","bankAccountScore",$data["bankAccountScore"])
);

if ($parseRequest["supplier_id"]!=""){
    array_push($insertData,Array("i","vendorId",$parseRequest["supplier_id"]));
    //array_push($insertData, Array("d","vendorIdScore","99.99"));
}else{
    $supplier = supplier_GetSupplierByIC(filter_var($data["vendorId"],FILTER_SANITIZE_NUMBER_INT));
    if ($supplier){
        array_push($insertData,Array("i","vendorId",$supplier["supplier_id"]));
    }
    array_push($insertData, Array("d","vendorIdScore",@$data["vendorIdScore"]));
}

// Pokud byl nalezen objekt v prvnim kole, pouzijeme nalezenou hodnotu
if ($parseRequest["customerId"]!=""){
    array_push($insertData,Array("s","customerId",$parseRequest["customerId"]));
   // array_push($insertData, Array("d","customerIdScore","99.99"));
}else{
    if ($data["customerId"]!=""){
        $extractSubject     = PodatelnaSvjInvoiceExtractSubjectLookup($data["customerId"]);
        fwrite($myfile, serialize($extractSubject));
        if ($extractSubject){
            array_push($insertData,Array("s","customerId",$data["customerId"]));
            array_push($insertData, Array("d","customerIdScore",$data["customerIdScore"]));
        }else{
            array_push($insertData,Array("s","customerId",$data["customerTaxId"]));
            array_push($insertData, Array("d","customerIdScore",$data["customerTaxIdScore"]));    
        }
    }else{
        array_push($insertData,Array("s","customerId",@$data["customerTaxId"]));
        array_push($insertData, Array("d","customerIdScore",@$data["customerTaxIdScore"]));
    }
}
    


// Total Amount
    //1 povolime jenom cisla  carku a tecku
    $pattern = "/[^0-9.,]/"; 
    $invoiceTotal = preg_replace($pattern,"",$data["totalAmount"]);

// Problem s castkou 62.224,00 convert na 62.24
// Pokud castka obsahuje carku i tecku - odstran tecky
    if (strpos($invoiceTotal,".") && strpos($invoiceTotal,",")){
        $invoiceTotal = str_replace(".","",$invoiceTotal);
    }
    // Zmena carky na tecku
    $invoiceTotal = str_replace(",",".",$invoiceTotal);
    array_push($insertData,Array("d","totalAmount",$invoiceTotal));
    array_push($insertData,Array("d","totalAmountScore",$data["totalAmountScore"]));



if (array_key_exists("zalohyItemsCount",$data) && $data["zalohyItemsCount"]!=""){
    array_push($insertData,Array("d","zalohyItemsCount",$data["zalohyItemsCount"]));
    array_push($insertData,Array("s","zalohyItems",serialize($data["zalohyItems"])));
}

if (array_key_exists("invoiceDate",$data) && $data["invoiceDate"]!=""){
    array_push($insertData,Array("s","invoiceDate",substr($data["invoiceDate"],0,10)));
    array_push($insertData, Array("d","invoiceDateScore",$data["invoiceDateScore"]));
}

// Pokud neni datum splatnosti, pouzijeme datum vystaveni
fwrite($myfile, "\n\r DueDate:".@$data["dueDate"]."\r\n");
if(@$data["dueDate"]!="" && @$data["dueDate"] != null && @$data["dueDate"] != "null"){
    array_push($insertData,Array("s","dueDate",substr($data["dueDate"],0,10)));
    array_push($insertData, Array("d","dueDateScore",$data["dueDateScore"]));
}

if (array_key_exists("bankAccount",$data) && $data["bankAccount"]!=""){
    //bankovni ucet musi zacinat cislem
    $parts = PodatelnaSvjParseBankAccount($data["bankAccount"]);
    fwrite($myfile, serialize($parts));
    if ($parts){
        array_push($insertData,Array("s","bankAccountPrefix",@$parts["prefix"]));
        array_push($insertData,Array("s","bankAccountNumber",@$parts["number"]));
        array_push($insertData,Array("s","bankAccountCode",@str_pad($parts["code"],4,"0",STR_PAD_LEFT)));
    }
}


if (array_key_exists("invoiceText",$data) && $data["invoiceText"]!=""){
    array_push($insertData,Array("s","invoiceText",$data["invoiceText"]));
    array_push($insertData, Array("d","invoiceTextScore",$data["invoiceTextScore"]));
}

if (array_key_exists("variableSymbol",$data) && $data["variableSymbol"]!=""){
    array_push($insertData,Array("s","variableSymbol",$data["variableSymbol"]));
    array_push($insertData, Array("d","variableSymbolScore",$data["variableSymbolScore"]));
}

if (array_key_exists("invoiceItems",$data) && $data["invoiceItems"]!=""){
    array_push($insertData,Array("s","invoiceItems",serialize($data["invoiceItems"])));
}



$score = $scoreItem = 0;
foreach($insertData as $k){
    if (str_contains($k[1],"Score")){
        if ($k[2]!=""){
            $score += $k[2];
            $scoreItem ++;
        }
    }
    $totalScore = $scoreItem>0 ? ($score / $scoreItem) : 0;
   // array_push($insertData, Array("d","confidentScore",$totalScore));
}

// Vlozime Extract data
fwrite($myfile, serialize($insertData));
$insertResult = SQL_Insert("podatelna_svj_invoice_extract_data",$insertData);
fwrite($myfile, "\n\rSQL Result:".$insertResult->error);




// Aktualizuj data
if ($insertResult){
    $extractDataId = $insertResult->insert_id;
    // Modifikace
    $modifPath = $podatelnaSvj["basePath"]."powerautomate/modifications/".filter_var($data["vendorId"],FILTER_SANITIZE_NUMBER_INT).".php";
    if (file_exists($modifPath)){
        fwrite($myfile, "\r\nModification file exists");
        include($modifPath);
    }else{
        fwrite($myfile, "\r\n Modification file not found: ".$modifPath);
    }

    $updateData = Array( Array("i","state",22), Array("s","processedDateTime",date("Y-m-d H:i:s")));
    $updateResult = SQL_Update("podatelna_svj_email_attachment",$request["attachmentId"],$updateData);

    $updateData = Array(Array("s","responseDateTime",date("Y-m-d H:i:s")));
    $updateResult = SQL_Update("podatelna_svj_invoice_extract_request",$request["id"],$updateData);
}
fclose($myfile);

?>
