<?php
set_time_limit(1200);
ini_set('max_execution_time',1200); 
ini_set ( "display_errors", 1);
ini_set ( "display_startup_errors", 1);
ini_set ( "html_errors", "1");
error_reporting(1);

// Supposed to run from CLI - fixed paths;
//$_SERVER["DOCUMENT_ROOT"] = "/var/www2/portal/";

if (IsSet($_SERVER["SERVER_NAME"])){
    require_once ("../config.php");
    $emlpath = $podatelnaPPM["rootPath"]."/files/podatelnappm/eml";
    $attpath = $podatelnaPPM["rootPath"]."/files/podatelnappm/att";
}else{
    $_SERVER["DOCUMENT_ROOT"] = "/var/www2/portal";
    require_once ("/var/www2/portal/podatelnappm/config.php");
    $emlpath = "/var/www2/portal/files/podatelnappm/eml";
    $attpath = "/var/www2/portal/files/podatelnappm/att";
}

require_once ($podatelnaPPM["basePath"]."func/func.php");
require_once ($podatelnaPPM["basePath"]."func/func_podatelnappm.php");
require_once ($podatelnaPPM["rootPath"]."func/mysql_connect.php");
require_once ($podatelnaPPM["rootPath"]."func/mysql.php");
require_once ($podatelnaPPM["rootPath"]."func/email.php");
require_once ($podatelnaPPM["rootPath"]."func/func_shared.php");
require_once ($podatelnaPPM["rootPath"]."vendor/autoload.php");


use Microsoft\Graph\Graph;
use Microsoft\Graph\Model;

$filename = Date("Ymd-H");
$fullFileName = $podatelnaPPM["rootPath"]."files/podatelnappm/powerAutomateRequest/".$filename.".txt";
$logfile = fopen($fullFileName, "a+");


// PPM DATA
$tenantId = "2c7f79cd-a4a1-4f8d-a29e-204affc0d03b";
$clientId = "e7efc768-f86a-4e1a-9169-6b8f768d944b"; // Application ID
$clientSecret = "P8J8Q~Ufkdp4_lqh_j350zrhchDPIocjY.2c~bD8"; //P8J8Q~Ufkdp4_lqh_j350zrhchDPIocjY.2c~bD8
$urlRequest = "/users/ppmpodatelna@ppmas.cz/sendMail";

$extractMailbox = "vytezovanifaktur@ppmas.cz";


$requests = PodatelnaPPMGetRequestsForPowerAutomate();

if ($requests){
    echo "New items for processing: ".count($requests)."\n"; 
    writeLogMessage($logfile,"New Items for processing: ".count($requests)); 
    $accessToken = getGraphToken($tenantId,$clientId,$clientSecret);
    $graph = new Graph();
    $graph->setBaseUrl("https://graph.microsoft.com/")->setAccessToken($accessToken);

    foreach($requests as $req){
        $error = ""; // reset hodnoty
        unset($result);

        // vytvorime Zaznam o pozadavku
        writeLogMessage($logfile,"Automate request #".$req["id"]." for Item Att|Eml". $req["attachmentId"]."|".$req["email_id"].", type:".$req["requestType"].", model:".$req["extractModel"].", fileName:".$req["name"]);

        // Message Body
        $requestTypeArray = Array(
            "splitDocument" => Array (
                                    "body"=>"Split Document ".$req["attachmentId"],
                                    "subject"=>"ppm|".$req["requestType"]."|".$req["id"]."|".$req["pages"],
                                    "attachment"=>$podatelnaPPM["attPath"]."/".$req["file"],
                                    "fileName"=>$req["name"].".pdf"
            ),
            "parseInvoice" => Array (
                                    "body"=>"Parse Invoice ".$req["attachmentId"],
                                    "subject"=>"ppm|".$req["requestType"]."|".$req["extractModel"]."|".$req["id"]."|".$req["pages"],
                                    "attachment"=>$podatelnaPPM["attPath"]."/".$req["file"],
                                    "fileName"=>$req["name"]
            ),
            "extractInvoice" => Array (
                                    "body"=>"Extract Invoice ".$req["attachmentId"],
                                    "subject"=>"ppm|".$req["requestType"]."|".$req["extractModel"]."|".$req["id"]."|".$req["pages"],
                                    "attachment"=>$podatelnaPPM["attPath"]."/".$req["file"],
                                    "fileName"=>$req["name"]
            ),
            "excel2pdf" => Array (
                                    "body"=>"Excel 2 PDF ".$req["attachmentId"],
                                    "subject"=>$req["requestType"]."|".$req["id"],
                                    "attachment"=>"ppm|".$podatelnaPPM["attPath"]."/".$req["file"],
                                    "fileName"=>$req["name"]
            ),"email2pdf" => Array (
                                    "body"=>"Email 2 PDF ".$req["email_id"],
                                    "subject"=>"ppm|".$req["requestType"]."|".$req["id"],
                                    "attachment"=>false
            )
        );

       

        $messageBody = html_entity_decode(htmlspecialchars_decode($requestTypeArray[$req["requestType"]]["body"]));
        $subject = html_entity_decode(htmlspecialchars_decode($requestTypeArray[$req["requestType"]]["subject"]));
        
         // mail Body
         $mailBody = Array(); //reset
         $mailBody = Array( "Message" => array(
             "subject" => $subject,
             "body" => array(
                 "contentType" => "html",
                 "content" => $messageBody
                 ),
             "sender" => array(
                 "emailAddress" => array(
                     "name" => "Podatelna PPM",
                     "address" => "ppmpodatelna@ppmas.cz"
                     )
                 ),
             "from" => array(
                 "emailAddress" => array(
                     "name" => "Podatelna PPM",
                     "address" => "ppmpodatelna@ppmas.cz"
                     )
                 ),
             )
         );

        // Add recipient
        $mailBody["Message"]["toRecipients"] = Array();
        array_push($mailBody["Message"]["toRecipients"], ["emailAddress"=> ["address" =>$extractMailbox]]);

        // Add attachment
        $mailBody["Message"]["attachments"] = Array();
        $filePath = $requestTypeArray[$req["requestType"]]["attachment"];

        if ($filePath){
            if (!file_exists($filePath)){
                $error = "Attachment not found :".$filePath;
                $result["code"]=0;
                $result["message"]=$error;
                $result["state"] = 23; //nepovedlo se odeslat
            }else{
                $attachment = Array(
                    '@odata.type' => '#microsoft.graph.fileAttachment',
                    'Name' => $req["name"],
                    'ContentBytes' => (base64_encode(file_get_contents($filePath))),
                    'contentType' => mime_content_type($filePath)
                    );
                array_push($mailBody["Message"]["attachments"],$attachment);
            }
        }
       
        

        If (!$error){
            // Predpokladame uspech..
            $result["code"]=202;
            $result["message"]="O.K.";
            $result["state"] = 21; //odeslano
            try{
                $response = $graph->createRequest("POST", $urlRequest)
                ->attachBody($mailBody)
                ->execute();
            }catch(GuzzleHttp\Exception\ClientException $e){
                $result["code"] = $e->getResponse()->getStatusCode();
                $result["phrase"] = $e->getResponse()->getReasonPhrase();
                $result["message"] = $e->getMessage();
                $result["state"] = 23; // nepovedlo se odeslat
            }

            if (!$response){
                writeLogMessage($logfile,"Response ERROR: ".serialize($result));
            }else{
                writeLogMessage($logfile,"Response OK");
            }
         
            // Aktualizace Pozadavku - 
            PodatelnaPPMUpdateExtractRequest($req["id"],$result,$req["attachmentId"]);
          
        }else{
            writeLogMessage($logfile,"Prepare ERROR: ".$error);
        }

    } // end foreach

}
fclose($logfile);