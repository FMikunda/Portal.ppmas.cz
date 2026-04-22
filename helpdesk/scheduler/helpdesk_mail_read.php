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
    $emlpath = $config["rootPath"]."/files/helpdesk/eml";
    $attpath = $config["rootPath"]."/files/helpdesk/att";
}else{
    // redefine doc root
    $_SERVER["DOCUMENT_ROOT"] = "/var/www2/portal";
    require_once ("/var/www2/portal/helpdesk/config.php");
    $emlpath = "/var/www2/portal/files/helpdesk/eml";
    $attpath = "/var/www2/portal/files/helpdesk/att";
}



require_once ($config["rootPath"]."func/func_shared.php");
require_once ($config["basePath"]."func/func_helpdesk.php");

require_once ($config["rootPath"]."func/mysql_connect.php");
require_once ($config["rootPath"]."func/mysql.php");
require_once ($config["rootPath"]."func/email.php");
require_once ($config["rootPath"]."vendor/autoload.php");




use Microsoft\Graph\Graph;
use Microsoft\Graph\Model;


$filename = Date("Ymd-H");
$fullFileName = $config["rootPath"]."/files/helpdesk/emailReadLog/".$filename.".txt";
$logfile = fopen($fullFileName, "a+");


// PPM DATA
$tenantId = "2c7f79cd-a4a1-4f8d-a29e-204affc0d03b";
$clientId = "6211d47b-1cbf-4eb0-bf2b-5a61051ebdfd";
$clientSecret = "3Fn8Q~FFRKoigJ5hl2tWuCA1J513QZfUqcTCFcg3";
$urlRequest = "/users/helpdesk@ppmas.cz/mailFolders('Inbox')/messages";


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
$accessToken = $token->access_token;

$graph = new Graph();
$graph->setBaseUrl("https://graph.microsoft.com/")->setAccessToken($accessToken);

$messageQueryParams = array (
    "\$select" => "isRead,subject,body,bodyPreview,id,receivedDateTime,sender,toRecipients,ccRecipients",
    "\$skip" => "0",
    "\$top" => "50",
     //"\$filter" =>"isRead eq false"
);


$url_combiner = '?';
$getMessagesUrl = urldecode($urlRequest . $url_combiner . http_build_query($messageQueryParams));
$response = $graph  ->createRequest('GET', $getMessagesUrl)
                    ->addHeaders(array("Content-Type" => "application/json"))
                    ->setReturnType(Model\Message::class)
                    ->execute();


if ($response){
    writeLogMessage($logfile,"Emails found: ".count($response)); 
}else{
    writeLogMessage($logfile,"Emails not found: ".serialize($response)); 
}

foreach($response as $msg) {

    
    writeLogMessage($logfile,"Processing email from: ".$msg->getSender()->getEmailAddress()->getAddress()); 
    writeLogMessage($logfile,"  Subject: ".$msg->getSubject()); 
    writeLogMessage($logfile,"  Delivered: ".$msg->getReceivedDateTime()->format("Y-m-d H:i:s")); 
    echo $msg->getId()."\n";
    $message = HelpdeskGetEmailByMessageId($msg->getId());
    
    if ($message){
        writeLogMessage($logfile,"Already in the system, skipping (".$message["id"].")"); 
        
        $res = setMessageAsRead($graph,$urlRequest,$msg->getId());
        if ($res["code"]!=200){
            writeLogMessage($logfile,$res["message"]); 
            var_dump($res);
            echo  "\n\n";
        }
        
        
        continue;
    }

    // Start processing new mail
    Mysqli_query($GLOBALS["db"],"START TRANSACTION");
    unset($email);
    $body = new \Html2Text\Html2Text($msg->getBody()->getContent());
    $email = Array(
        "emailHash"             => hash('sha256',$msg->getId()),
        "messageId"             => $msg->getId(),
        "subject"               => $msg->getSubject(),
        "bodyPreview"           => $msg->getBodyPreview(),
        "body"                  => $msg->getBody()->getContent(),
        "bodyText"              => $body->getText(),
        "receivedDateTime"      => $msg->getReceivedDateTime()->format("Y-m-d H:i:s"),
        "contentType"           => $msg->getBody()->getContentType()->value(),
        "attachments"           => getAttachments($msg->getId()),
        "senderEmail"           => $msg->getSender()->getEmailAddress()->getAddress(),
        "toRecipients"          => recipientsToString($msg->getToRecipients()),
        "ccRecipients"          => recipientsToString($msg->getCcRecipients())
    );

    // Pokud je text Plain text - vytvor HTML podobu
    if ($email["contentType"]=="text"){
        $email["body"]= "<pre style=\"white-space:pre-wrap\">".$email["body"]."<br/><br/></pre>";
    }

     // 1. InLine prilohy - aktualizujeme body emailu 
     if ($email["attachments"]){
        writeLogMessage($logfile,"  Number of Attachments: ".count($email["attachments"])); 
        foreach ($email["attachments"] as $attachment){
            if ($attachment->getIsInline() == true){
                $email["body"] = replaceInLineAttachments($email["body"], $attachment);
            }
        }
    }

    // 2.1. Ulozeni emailu na disk a vytvoreni zaznamu v SQL3
    $result = SaveEmail2Disk($emlpath,$email["emailHash"],$email["body"]);
    writeLogMessage($logfile," SaveEmail Result: ". serialize($result));  
    If($result === false){
        Mysqli_query($GLOBALS["db"],"ROLLBACK");  
        writeLogMessage($logfile," ERROR: Unable to save email to disk: Path: ". $emlpath."/".$email["emailHash"]);  
        continue;
    }

    //2.2 Konverzia emailu na PlainText a ulozenie na disk
    $emailPlain_filename = $email["emailHash"]."plain"; 
    If(SaveEmail2Disk($emlpath,$emailPlain_filename,$email["bodyText"]) === false){
      Mysqli_query($GLOBALS["db"],"ROLLBACK");  
      continue;
    }

    //3.0 - Zakladni data pro vlozeni
       $insertData = Array(
        Array("s","emailHash",$email["emailHash"]),
        Array("s","messageId",$email["messageId"]),
        Array("s","senderEmail",$email["senderEmail"]),
        Array("s","toRecipients",$email["toRecipients"]),
        Array("s","ccRecipients",$email["ccRecipients"]),
        Array("s","subject",remove_emoji($email["subject"])),
        Array("s","bodyPreview",remove_emoji($email["bodyPreview"])),
        Array("s","receivedDateTime",$email["receivedDateTime"])
    );

    
    $ticket = Helpdesk_GetTicketFromEmailSubject($email["subject"]);
    if ($ticket){
        //3.1 - Pokud predmet obsahuje cislo pozadavku, priradime k emailu
        if ($ticket["requestor_email"]==$email["senderEmail"]){
            array_push($insertData,Array("i","ticket_id",$ticket["id"]));
            array_push($insertData,Array("i","state_id",90)); // Odpoved na pozadavek
        }
    }else{
        //3.2 - Pokud predmet Neobsahuje cislo pozadavku, zkusime rozpoznat odesilatele
        $persons = HelpdeskSearchPersonByEmail($email["senderEmail"]);
        if (count($persons)==0){
            //osoba nenalezena
        }elseif(count($persons)==1){
            // Nalezen 1 zaznam - mame unikatni osobu
            array_push($insertData,Array("i","ownership_person_id",$persons[0]["ownership_person_id"]));
            array_push($insertData,Array("i","person_id",$persons[0]["person_id"]));
            array_push($insertData,Array("i","state_id",20)); 
        }else{
            // Vice zaznamu pro danou eml adresu - nevime kdo presne je majitel
            array_push($insertData,Array("i","state_id",25)); 
        }
    }
    
    

    $updateData =  Array( Array("s","messageId","messageId") );
    $insertResult = SQL_Insert("helpdesk_email_inbox",$insertData); //ignore duplicities
    if ($insertResult->error==""){
        Mysqli_query($GLOBALS["db"],"COMMIT");  
        setMessageAsRead($graph,$urlRequest,$msg->getId());
        if ($email["attachments"]){
            foreach ($email["attachments"] as $attachment){
                if ($attachment->getIsInline() == false){
                    if (SaveEmailAttachment2Disk($attpath,"helpdesk_email_attachment",$insertResult->insert_id, $attachment) === false){
                        writeLogMessage($logfile," ERROR: Unable to save Attachment to disk: Path: ". $attpath." - ".$attachment->getName());  
                        echo "Unable to save attachment ".$attachment->getName();
                        Mysqli_query($GLOBALS["db"],"ROLLBACK");  
                    }
                }
            }
        }
        // Pokud se email vztahuje k existujicimu pozadavku, posleme notifikaci o nove zprave
        if ($ticket){
            $updateData = Array(
                Array("s","last_update",date("Y-m-d H:i:s")),
                Array("i","has_update",1)
            );
            SQL_Update2("helpdesk_ticket",$updateData,"ticket_id",$ticket["ticket_id"],"i");
            HelpdeskCopyEmailAtttsToTicket($ticket["ticket_id"],$insertResult->insert_id);
            HelpdeskAddTicketNote($ticket["ticket_id"],"Odpověď na požadavek z emailu: ".remove_emoji($email["subject"]),3);
        }


    }else{
        var_dump($insertResult);
        var_dump($insertData);
    }

}
fclose($logfile);


function getAttachments($id){
    Global $graph,$urlRequest;
    $url = $urlRequest."/".$id."/attachments";
    return $graph  ->createRequest('GET', $url)
                        ->addHeaders(array("Content-Type" => "application/json"))
                        ->setReturnType(Model\FileAttachment::class)
                        ->setTimeout("1000")
                        ->execute(); 
}



?>