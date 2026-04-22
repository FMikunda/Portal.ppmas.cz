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
    $emlpath = $config["rootPath"]."/files/revize/eml";
    $attpath = $config["rootPath"]."/files/revize/att";
}else{
    // redefine doc root
    $_SERVER["DOCUMENT_ROOT"] = "/var/www2/portal";
    require_once ("/var/www2/portal/revize/config.php");
    $emlpath = "/var/www2/portal/files/revize/eml";
    $attpath = "/var/www2/portal/files/revize/att";
}







require_once ($config["rootPath"]."func/mysql_connect.php");
require_once ($config["rootPath"]."func/mysql.php");
require_once ($config["rootPath"]."func/func_shared.php");
require_once ($config["rootPath"]."func/email.php");
require_once ($config["rootPath"]."vendor/autoload.php");
require_once ($config["basePath"]."func/func_revize.php");



use Microsoft\Graph\Graph;
use Microsoft\Graph\Model;


$filename = Date("Ymd-H");
$fullFileName = $config["rootPath"]."/files/revize/emailRead";
if (!file_exists($fullFileName)){
    $fullFileName = "C:/web/www_Apache/ppmas2/files/revize/emailRead";
}
$fullFileName .="/".$filename.".txt";
$logfile = fopen($fullFileName, "a+");

// PPM DATA
$tenantId = "2c7f79cd-a4a1-4f8d-a29e-204affc0d03b";
$clientId = "e7efc768-f86a-4e1a-9169-6b8f768d944b"; // Application ID
$clientSecret = "P8J8Q~Ufkdp4_lqh_j350zrhchDPIocjY.2c~bD8"; //P8J8Q~Ufkdp4_lqh_j350zrhchDPIocjY.2c~bD8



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
    "\$top" => "20",
     "\$filter" =>"isRead eq false"
);


$url_combiner = '?';
$urlRequest = "/users/ppm_objednavka@ppmas.cz/mailFolders('Inbox')/messages";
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

    // Zkontroluj jestli neni email info o nedorucitelnem emailu - automaticky vymaz
    if (str_starts_with($msg->getSubject(),'Undeliverable:') || str_starts_with($msg->getSubject(),'Nedoručitelná:') ){
        writeLogMessage($logfile,"Skipping Undeliverable (".$msg->getSubject().")"); 
        echo "Skipping sender (".$msg->getSubject().")\n"; 
        setMessageAsRead($graph,$urlRequest,$msg->getId());
        deleteMessageById($graph,$urlRequest,$msg->getId());
        continue;
    }


    $message = RevizeGetEmailByMessageId($msg->getId());
    if ($message){
        writeLogMessage($logfile,"Already in the system, skipping (".$message["id"].")"); 
        $res = setMessageAsRead($graph,$urlRequest,$msg->getId());
        if ($res["code"]!=200){
            writeLogMessage($logfile,$res["message"]); 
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

    $insertData = Array(
        Array("s","emailHash",$email["emailHash"]),
        Array("s","messageId",$email["messageId"]),
        Array("s","senderEmail",$email["senderEmail"]),
        Array("s","toRecipients",$email["toRecipients"]),
        Array("s","ccRecipients",substr($email["ccRecipients"],0,250)),
        Array("s","subject",remove_emoji($email["subject"])),
        Array("s","bodyPreview",remove_emoji($email["bodyPreview"])),
        Array("s","receivedDateTime",$email["receivedDateTime"])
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

    // 2.1. Ulozeni emailu na disk a vytvoreni zaznamu v SQL
    $result = SaveEmail2Disk($emlpath,$email["emailHash"],$email["body"]);
    writeLogMessage($logfile," SaveEmail Result: ". serialize($result));  
    If($result === false){
        Mysqli_query($GLOBALS["db"],"ROLLBACK");  
        writeLogMessage($logfile," ERROR: Unable to save email to disk: Path: ". $emlpath."/".$email["emailHash"]);  
        continue;
    }

    //2.2 Konverze emailu na PlainText a ulozeni na disk
    $emailPlain_filename = $email["emailHash"]."plain"; 
    If(SaveEmail2Disk($emlpath,$emailPlain_filename,$email["bodyText"]) === false){
      Mysqli_query($GLOBALS["db"],"ROLLBACK");  
      continue;
    }

    //3.0 - Modifikace pro Revize/Objednavky
    //3.1 - Hledame REF v predmetu emailu, pokud najdeme pokracujeme v procese
    
    if (preg_match('/\[Ref:([A-Za-z0-9]+)\]/', $email["subject"], $matches)) {
        writeLogMessage($logfile,"ref:".$matches[1]);  
        echo "ref:".$matches[1]."<br/>";
        // Mame shodu - Dohledame Revizi
        $revize_id =  RevizeCheckOrderReference($matches[1]);
        // mame revizi, zjistime zbytek
        if ($revize_id){
            echo "RevizeId:".$revize_id."<br/>";
            $revize = RevizeGetRecord($revize_id);
            if ($revize){
                $spravceEmail = RevizeGetSpravceEmailBySubjectId($revize["subject_id"]);
                echo "Spravce Email: ".$spravceEmail."<br/>";
                // Pridame poznamku a nastavime data pro Insert
                revizeAddNote($revize["id"],"Doručen email: ".remove_emoji($email["subject"]),"darkCyan");
                array_push($insertData,Array("i","revize_id",$revize_id));
                array_push($insertData,Array("i","subject_id",$revize["subject_id"]));

                // Hledame spravce v kopii emailu
                $fwRecipients = preg_split('/(\,|;)/',$spravceEmail);
                $ccRecips = preg_split('/(\,|;)/',$email["ccRecipients"]);
                
                $ccFound = false;
                foreach($ccRecips as $ccRecip){
                foreach($fwRecipients as $fwRecipient){
                        $ccFound = strtolower($ccRecip) == strtolower($fwRecipient) ? true : $ccFound;
                }
                }

                // Spravce nebyl nalezen - Preposleme Email
                if ($ccFound == false){
                    if (count($fwRecipients)>0){
                        echo "Spravce nenalezen, FORWARD: ".$spravceEmail."<br/>";
                        $fwResult = true;
                        $mailBody = Array(); //reset
                        $mailBody["toRecipients"] = Array();
                        $mailBody["Comment"] = "Tohle je automaticky přeposlaný email od Dodavatele<br/>Objekt: ".$revize["subjectName"]."<br/>".$revize["typeName"].": ".$revize["name"];
                        foreach($fwRecipients as $fwRecipient){
                            array_push($mailBody["toRecipients"], ["emailAddress"=> ["address" =>trim($fwRecipient)]]);
                        }
                        try{
                            $forwardRequest = "/users/ppm_objednavka@ppmas.cz/messages/".$msg->getId()."/forward";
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
                            array_push($insertData,Array("i","state",90));
                        }else{
                            revizeAddNote($revize["id"],"Chyba během přeposlání na: ".$spravceEmail,"darkRed");
                            array_push($insertData,Array("i","state",20));
                        }
                    }else{
                        revizeAddNote($revize["id"],"K Objektu není přiřazen správce s emailovou adresou ".$spravceEmail,"darkRed");
                        array_push($insertData,Array("i","state",20));
                    }
                }else{
                    // Spravce je v kopii, jenom oznacime jako OK
                    array_push($insertData,Array("i","state",99));
                }
            }else{
                writeLogMessage($logfile,"Revize Not Found");  
                echo "Revize ".$revize_id." does not exist anymore<br/>";     
            }
        }else{
            writeLogMessage($logfile,"Revize Not Found");  
            echo "Revize not found<br/>"; 
        }
    }
           
    echo "\n".$email["subject"]."\n";
    $insertResult = SQL_Insert("revize_email_inbox",$insertData); //ignore duplicities
    if ($insertResult->error==""){
        Mysqli_query($GLOBALS["db"],"COMMIT");  
        setMessageAsRead($graph,$urlRequest,$msg->getId());
        if ($email["attachments"]){
            foreach ($email["attachments"] as $attachment){
                if ($attachment->getIsInline() == false){
                    if (SaveEmailAttachment2Disk($attpath,"revize_email_attachment",$insertResult->insert_id, $attachment) === false){
                        writeLogMessage($logfile," ERROR: Unable to save Attachment to disk: Path: ". $attpath." - ".$attachment->getName());  
                        echo "Unable to save attachment ".$attachment->getName();
                        Mysqli_query($GLOBALS["db"],"ROLLBACK");  
                    }
                }
            }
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