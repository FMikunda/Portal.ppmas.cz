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
    require_once ("/var/www2/portal/podatelnasvj/config.php");
    $_SERVER["DOCUMENT_ROOT"] = "/var/www2/portal";
    $emlpath = "/var/www2/portal/files/podatelnasvj/eml";
    $attpath = "/var/www2/portal/files/podatelnasvj/att";
}

require_once ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
require_once ($podatelnaSvj["rootPath"]."func/mysql.php");
require_once ($podatelnaSvj["rootPath"]."func/email.php");
require_once ($podatelnaSvj["rootPath"]."vendor/autoload.php");

require_once ($podatelnaSvj["basePath"]."func/func.php");
require_once ($podatelnaSvj["basePath"]."func/func_podatelna.php");




use Microsoft\Graph\Graph;
use Microsoft\Graph\Model;

$filename = Date("Ymd-H");
$fullFileName = $podatelnaSvj["rootPath"]."/files/podatelnasvj/emailResponse/".$filename.".txt";
$logfile = fopen($fullFileName, "a+");


// PPM DATA
$tenantId = "2c7f79cd-a4a1-4f8d-a29e-204affc0d03b";
$clientId = "e7efc768-f86a-4e1a-9169-6b8f768d944b"; // Application ID
$clientSecret = "P8J8Q~Ufkdp4_lqh_j350zrhchDPIocjY.2c~bD8"; //P8J8Q~Ufkdp4_lqh_j350zrhchDPIocjY.2c~bD8
$urlRequest = "/users/podatelna@ppmas.cz/sendMail";





$emails = PodatelnaSvjGetEmailsToReply();
if ($emails){
    writeLog($logfile,"New Reply requests: ".count($emails)); 
    $accessToken = getGraphToken($tenantId,$clientId,$clientSecret);
    $graph = new Graph();
    $graph->setBaseUrl("https://graph.microsoft.com/")->setAccessToken($accessToken);

    foreach($emails as $email){
       // $urlRequest = "/users/podatelna@ppmas.cz/mailFolders('Inbox')/messages/".$email["messageId"]."/reply";
        

        writeLog($logfile,"Automated reply #".$email["id"]." - ". $email["subject"].", sender:".$email["sender"].", toRecipients:".$email["toRecipients"].", messageBody:".$email["messageBody"]);
        $messageBody = html_entity_decode(htmlspecialchars_decode($email["messageBody"]));







         // mail Body
         $mailBody = Array(); //reset
         $mailBody = Array( "Message" => array(
             "subject" => $email["subject"],
             "body" => array(
                 "contentType" => "text",
                 "content" => $messageBody
                 ),
             "sender" => array(
                 "emailAddress" => array(
                     "name" => "Podatelna SVJ",
                     "address" => "podatelna@ppmas.cz"
                     )
                 ),
             "from" => array(
                 "emailAddress" => array(
                     "name" => "Podatelna SVJ",
                     "address" => "podatelna@ppmas.cz"
                     )
                 ),
             )
         );

         // Add recipient
         // Add toRecipients
        $toRecipients = preg_split('/(\,|;)/',$email["toRecipients"]);
        if ($toRecipients && $toRecipients[0]!=""){
            $mailBody["Message"]["toRecipients"] = Array();
            foreach($toRecipients as $toRecipient){
                array_push($mailBody["Message"]["toRecipients"], ["emailAddress"=> ["address" =>trim($toRecipient)]]);
            }
            //array_push($mailBody["Message"]["toRecipients"], ["emailAddress"=> ["address" =>"fmikunda@pc365.cz"]]);
        }else{
          $error = "missing toReipients";
        }
        // Add attachment
        if ($email["attachments"]!=""){
            $mailBody["Message"]["attachments"] = Array();
            $atts = explode(",",$email["attachments"]);
            foreach($atts as $at){
                $att = PodatelnaSvjGetEmailAttachmentById($at);
                $filePath = $podatelnaSvj["attPath"]."/".$att["file"];
                if (!file_exists($filePath)){
                    $error = "Attachment not found :".$filePath;
                    $result["code"]=0;
                    $result["message"]=$error;
                    $result["state"] = 23; //nepovedlo se odeslat
                }else{
                    $attachment = Array(
                        '@odata.type' => '#microsoft.graph.fileAttachment',
                        'Name' => $att["name"],
                        'ContentBytes' => (base64_encode(file_get_contents($filePath))),
                        'contentType' => mime_content_type($filePath)
                        );
                    array_push($mailBody["Message"]["attachments"],$attachment);
                }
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
                writeLog($logfile,"Response ERROR: ".serialize($result));
                $updateData = Array(  Array("i","returnCode",$result["code"]),Array("s","returnMessage",$result["message"]) );
                $updateResult = SQL_Update("podatelna_svj_email_reply",$email["id"],$updateData);    
            }else{
                writeLog($logfile,"Response OK");
                $updateData = Array(  Array("i","returnCode",$result["code"]),Array("s","returnMessage",$result["message"]),Array("s","processed",date("Y-m-d H:i:s")));
                $updateResult = SQL_Update("podatelna_svj_email_reply",$email["id"],$updateData);

                // Aktualizuj stav emailu podle typu
                if ($email["type"]=="missingConfirmation"){
                    $updateResult2 = SQL_Update("podatelna_svj_email_inbox",$email["email_id"],Array(Array("i","state",22)));
                    writeLog($logfile,"Email Update: ".$updateResult2->error);
                }elseif ($email["type"]=="incorrectInvoice"){
                    $updateResult2 = SQL_Update("podatelna_svj_email_inbox",$email["email_id"],Array(Array("i","state",31)));
                    writeLog($logfile,"Email Update: ".$updateResult2->error);
                }

                
            }

      
          
        }else{
            writeLog($logfile,"Prepare ERROR: ".$error);
        }
        

    }
}



?>