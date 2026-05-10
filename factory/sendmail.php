<?php

session_start();
session_destroy();

if (!@IsSet($_SERVER["SERVER_NAME"])){
    $_SERVER["DOCUMENT_ROOT"] = "/var/www2/portal";
}

include ("config.php");
include ($factory["rootPath"]."func/func_shared.php");
include ($factory["rootPath"]."func/mysql_connect.php");
include ($factory["rootPath"]."func/mysql.php");
include ($factory["rootPath"]."func/security.php");
include ($factory["rootPath"]."helpdesk/func/func_helpdesk.php");
include ($factory["rootPath"]."vendor/autoload.php");

use Microsoft\Graph\Graph;
use Microsoft\Graph\Model;

$filename = Date("Ymd");
$fullFileName = $factory["rootPath"]."/files/factory/sendmail/".$filename.".log";
$logfile = fopen($fullFileName, "a+");


function writeLog($stream,$message){
    $line = Date("Y-m-d H:i:s")."\t ".$message."\n";
    fwrite($stream,$line);
}

// PPM DATA
$tenantId = "2c7f79cd-a4a1-4f8d-a29e-204affc0d03b";
$clientId = "e7efc768-f86a-4e1a-9169-6b8f768d944b"; // Application ID
$clientSecret = "P8J8Q~Ufkdp4_lqh_j350zrhchDPIocjY.2c~bD8"; 


// Debug mode Yes/No
$debug = 0;

//test pc365
//$tenantId = "6aabf553-ddec-4008-b218-d41c5bc23453";
//$clientId= "9719f4c9-fc2a-4213-8c93-0a259cdc0f8b";
//$clientSecret = "Sqb8Q~EjFLftZ~Pp4RL4zzI76KsHpiavWkCFpdBy";
//$urlSendRequest = "/users/fmikunda@pc365.cz/sendMail";

$htmlHeader = file_get_contents($_SERVER["DOCUMENT_ROOT"]."/factory/sendmail_html_header.php");
$htmlFooter = file_get_contents($_SERVER["DOCUMENT_ROOT"]."/factory/sendmail_html_footer.php");

// 1 - Odesli emaily ve fronte
$query = "SELECT s.*, 
            (SELECT JSON_ARRAYAGG(JSON_OBJECT('filepath',a.filepath,'filename',a.filename)) from factory_sendmail_attachment a WHERE a.email_id=s.id) as 'attachmentList'
            FROM factory_sendmail s
            WHERE status ='QUEUED' OR (status='ERROR' and retry<3)
            ORDER BY FIELD (status,'QUEUED','ERROR'), created DESC
            LIMIT 0,20";
$sql = DBConnection->prepare($query);
$rows =  SQL_SelectRows($sql,MYSQLI_ASSOC);


if ($rows){
    writeLog($logfile,"New emails to send:".count($rows));
    $accessToken = getGraphToken($tenantId,$clientId,$clientSecret);
    $graph = new Graph();
    $graph->setBaseUrl("https://graph.microsoft.com/")->setAccessToken($accessToken);

    foreach($rows as $k=>$v){
        $error = ""; // reset hodnoty
        $result = Array("code"=>200,"phrase"=>null,"message"=>null,"status"=>"SENT","retry"=>$v["retry"]); // predpoklada uspech
        $mailBody = Array(); //reset
        $debugAppend = "";

        writeLog($logfile,"Subject: ".$v["subject"]);
        writeLog($logfile,"Attachments: ".$v["attachmentList"]);

         // Add toRecipients
         $toRecipients = preg_split('/(\,|;)/',$v["toRecipients"]);
         $mailBody["Message"]["toRecipients"] = Array();
         if ($debug==0){
            if ($toRecipients && $toRecipients[0]!=""){
                foreach($toRecipients as $toRecipient){
                    writeLog($logfile,"     Adding recipient: '".trim($toRecipient)."'");
                    array_push($mailBody["Message"]["toRecipients"], ["emailAddress"=> ["address" =>trim($toRecipient)]]);
                }
            }
         }else{
            array_push($mailBody["Message"]["toRecipients"], ["emailAddress"=> ["address" =>"fmikunda@pc365.cz"]]);
            $debugAppend .= "To: ".serialize($toRecipients)."<br/>";
         }


        //Add ccRecipients
        $ccRecipients = preg_split('/(\,|;)/',$v["ccRecipients"]);
        $mailBody["Message"]["ccRecipients"] = Array();
        if ($debug==0){
            if ($ccRecipients && $ccRecipients[0]!=""){
                foreach($ccRecipients as $recipient){
                    array_push($mailBody["Message"]["ccRecipients"],["emailAddress"=> ["address" =>trim($recipient)]]);
                    writeLog($logfile,"     Adding cC recipient: '".trim($recipient)."'");
                }
            }
        }else{
            $debugAppend .= "Cc: ".serialize($ccRecipients)."<br/>";
        }

        //Add bccRecipients
        $bccRecipients = preg_split('/(\,|;)/',$v["bccRecipients"]);
        $mailBody["Message"]["bccRecipients"] = Array();
        if($debug==0){
            if ($bccRecipients && $bccRecipients[0]!=""){
                foreach($bccRecipients as $recipient){
                    writeLog($logfile,"     Adding bcc recipient: '".$bccRecipient."'");
                    array_push($mailBody["Message"]["bccRecipients"],["emailAddress"=> ["address" =>trim($recipient)]]);
                }
            }
        }else{
            $debugAppend .= "Bcc: ".serialize($bccRecipients)."<br/>";
        }


        // Pokud je debug, pripoj text, jinak vynuluj..
        $debugAppend = $debug ==1 ? $debugAppend : "";
        $mailBody["Message"]["subject"] = $v["subject"];
        if ($v["contentType"]=="html"){
            if($v["module"]=="revize"){
                if($v["action"]=="order" || $v["action"]=="docUrgency" || $v["action"]=="orderUrgency"){
                    $messageBody = $htmlHeader."".$v["messageBody"]."".$htmlFooter;
                }else{
                    $messageBody =$v["messageBody"];    
                }
            }else{
                $messageBody =$v["messageBody"];
            }
        }else{
            $messageBody = $v["messageBody"];
        }
        $mailBody["Message"]["body"]    = array("contentType"   => $v["contentType"],"content" => $messageBody);
        

        // Attachments
        if($v["attachmentList"]){
            $mailBody["Message"]["attachments"] = Array();
            $attachments = json_decode($v["attachmentList"]);
            foreach($attachments as $kk=>$vv){
                $attachment = Array(
                    '@odata.type' => '#microsoft.graph.fileAttachment',
                    'Name' => $vv->filename,
                    'ContentBytes' => (base64_encode(file_get_contents($vv->filepath))),
                    'contentType' => mime_content_type($vv->filepath)
                );
                array_push($mailBody["Message"]["attachments"],$attachment);
            }
        }
        

        If (!$error){
            // Podle odesilatele nastav ucet
            switch ($v["sender"]){
                case "ppm_objednavka@ppmas.cz":
                    $mailBody["Message"]["sender"]  = array("emailAddress"  => array("name" => "PPM Objednávka","address" => "ppm_objednavka@ppmas.cz"));
                    $mailBody["Message"]["from"]    = array("emailAddress"  => array("name" => "PPM Objednávka","address" => "ppm_objednavka@ppmas.cz"));
                    $urlSendRequest = "/users/ppm_objednavka@ppmas.cz/sendMail";
                break;
                default:
                    $mailBody["Message"]["sender"]  = array("emailAddress"  => array("name" => "EDA PPM a.s.","address" => "helpdesk@ppmas.cz"));
                    $mailBody["Message"]["from"]    = array("emailAddress"  => array("name" => "EDA PPM a.s.","address" => "helpdesk@ppmas.cz"));
                    $urlSendRequest = "/users/helpdesk@ppmas.cz/sendMail";
            }
            
            try{
            // Podle akce nastav Akci
                // Pokud je to rychla odpoved, pouzij reply, pokud ne, pouzij send (ktery umoznuje nastavit odesilatele)
                if ($v["module"]=="helpdesk"){
                    $email = HelpdeskGetEmailById($v["item_id"]);
                    $recipients = $mailBody["Message"]["toRecipients"]; // copy toRecipients to use in Reply/Forward
                    $mailBody = Array(); //reset
                    $mailBody["comment"] = $v["messageBody"];
                    if ($v["action"]=="emailreply"){
                        $mailBody["message"] = Array();    
                        $mailBody["message"]["toRecipients"] = $recipients;
                        $urlSendRequest = "/users/helpdesk@ppmas.cz/messages/".$email["messageId"]."/reply";
                        $response = $graph->createRequest("POST", $urlSendRequest)->attachBody($mailBody)->execute();
                    }else if($v["action"]=="emailforward"){
                        $mailBody["toRecipients"] = $recipients;
                        $urlSendRequest = "/users/helpdesk@ppmas.cz/messages/".$email["messageId"]."/forward";
                        $response = $graph->createRequest("POST", $urlSendRequest)->attachBody($mailBody)->execute();
                    }
                }else{
                    $response = $graph->createRequest("POST", $urlSendRequest)->attachBody($mailBody)->execute();
                }
            }catch(GuzzleHttp\Exception\ClientException $e){
                $error = json_decode($e->getResponse()->getBody()->getContents());
                $result["code"]     = $e->getResponse()->getStatusCode();
                $result["phrase"]   = $error->error->code;
                $result["message"]  = $error->error->message;
                $result["status"]   = "ERROR";
                $result["retry"]    += 1; //increment retry, max 3
                writeLog($logfile,json_decode($e->getResponse()->getBody()->getContents()));
                writeLog($logfile,json_decode($e->getResponse()->getStatusCode()));
                writeLog($logfile,json_decode($e->getResponse()->getStatusCode()));
            }
        }

        

        // Update Factory_sendmail
        $data = Array(
            Array("s","processed",date("Y-m-d H:i:s")),
            Array("s","resultMessage",$result["message"]),
            Array("i","resultCode",$result["code"]),
            Array("i","retry",$result["retry"]),
            Array("s","status",$result["status"]),
            Array("s","resultPhrase",$result["phrase"]),
        );
        $response = SQL_Update("factory_sendmail",$v["id"],$data);
        writeLog($logfile,$response->error);

        // process as per Module / Action
        switch ($v["module"]){
            case "podsvj":
                switch ($v["action"]){
                    // Email vyboru, schvaleni faktury
                    case "PodatelnaSvjInvoiceCreateApprovalProcess":
                        if ($result["status"]=="SENT"){
                            SQL_Update("podatelna_svj_invoice_approval",$v["item_id"],Array(Array("s","sentEmail",date("Y-m-d H:i:s"))));
                            SQL_UpdateByQuery("UPDATE podatelna_svj_invoice SET state=30 WHERE approve_id = (SELECT approve_id from podatelna_svj_invoice_approval WHERE id=".$v["item_id"].")");
                        }
                    break;
                }
            break;
            case "revize":
                switch ($v["action"]){
                    case "order":
                        if ($result["status"]=="SENT"){
                            // Pokud je odeslana objednavka, aktualizuj child zaznamy
                            SQL_UpdateByQuery("UPDATE factory_sendmail src, factory_sendmail dst SET dst.processed=src.processed, dst.status=src.status, dst.resultCode=src.resultCode WHERE src.item_id=dst.parent_id AND src.id=".$v["id"]);
                        }
                    break;
                    case "orderUrgency":
                        if ($result["status"]=="SENT"){
                            // Pokud je odeslana objednavka, aktualizuj child zaznamy
                            SQL_UpdateByQuery("UPDATE factory_sendmail src, factory_sendmail dst SET dst.processed=src.processed, dst.status=src.status, dst.resultCode=src.resultCode WHERE src.item_id=dst.parent_id AND src.id=".$v["id"]);
                        }
                    break;
                     case "docUrgency":
                        if ($result["status"]=="SENT"){
                            // Pokud je odeslana objednavka, aktualizuj child zaznamy
                            SQL_UpdateByQuery("UPDATE factory_sendmail src, factory_sendmail dst SET dst.processed=src.processed, dst.status=src.status, dst.resultCode=src.resultCode WHERE src.item_id=dst.parent_id AND src.id=".$v["id"]);
                        }
                    break;
                }
            break;

        }

    }
}else{
    writeLog($logfile,"No send");
}


//2 - REVIZE - preposli emaily
require_once ($factory["rootPath"]."revize/func/func_revize.php");
$query = "SELECT  id, messageId, revize_id, subject_id from revize_email_inbox WHERE state=70";
$sql = DBConnection->prepare($query);
$rows =  SQL_SelectRows($sql,MYSQLI_ASSOC);
if ($rows){
    writeLog($logfile,"New emails to forward:".count($rows));
    if (!IsSet($graph)){
        $accessToken = getGraphToken($tenantId,$clientId,$clientSecret);
        $graph = new Graph();
        $graph->setBaseUrl("https://graph.microsoft.com/")->setAccessToken($accessToken);
    }
    foreach($rows as $row){
        $updateData = Array(  
                );
           
        $revize = RevizeGetRecord($row["revize_id"]);
        $spravceEmail = RevizeGetSpravceEmailBySubjectId($revize["subject_id"]);
        $fwRecipients = preg_split('/(\,|;)/',$spravceEmail);
        if (count($fwRecipients)>0){
            $fwResult = true;
            $mailBody = Array(); //reset
            $mailBody["toRecipients"] = Array();
            $mailBody["Comment"] = "Tohle je automaticky přeposlaný email od Dodavatele<br/>Objekt: ".$revize["subjectName"]."<br/>".$revize["typeName"].": ".$revize["name"];
            foreach($fwRecipients as $fwRecipient){
                array_push($mailBody["toRecipients"], ["emailAddress"=> ["address" =>trim($fwRecipient)]]);
            }
            try{
                $forwardRequest = "/users/ppm_objednavka@ppmas.cz/messages/".$row["messageId"]."/forward";
                $forwardResponse = $graph->createRequest("POST", $forwardRequest)->attachBody($mailBody)->execute();
            }catch(GuzzleHttp\Exception\ClientException $e){
                writeLogMessage($logfile,json_decode($e->getResponse()->getBody()->getContents()));
                writeLogMessage($logfile,json_decode($e->getResponse()->getStatusCode()));
                writeLogMessage($logfile,json_decode($e->getResponse()->getStatusCode()));
                var_dump($e);
                $fwResult = false;
            }
            if ($fwResult){
                revizeAddNote($revize["id"],"Email přeposlán na ".$spravceEmail,"darkCyan");
                array_push($updateData,Array("i","state",90));
            }else{
                revizeAddNote($revize["id"],"Chyba během přeposlání na: ".$spravceEmail,"darkRed");
                array_push($updateData,Array("i","state",20));
            }
            $sqlResult = SQL_Update2("revize_email_inbox",$updateData,"id",$row["id"]);
        }
         
    }
}else{
    writeLog($logfile,"No forward");
}






function getGraphToken($tenantId,$clientId,$clientSecret){
    $guzzle = new \GuzzleHttp\Client();
    $url = 'https://login.microsoftonline.com/' . $tenantId . '/oauth2/v2.0/token';
    $token = json_decode($guzzle->post($url, [
        'form_params' => [
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'scope' => 'https://graph.microsoft.com/.default',
            'grant_type' => 'client_credentials',
        ],
    ])->getBody()->getContents());
    return $token->access_token;
}




?>