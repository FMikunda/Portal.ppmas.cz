<?php
set_time_limit(1200);
ini_set('max_execution_time',1200); 
ini_set ( "display_errors", 1);
ini_set ( "display_startup_errors", 1);
ini_set ( "html_errors", "1");
error_reporting(1);


// Supposed to run from CLI - fixed paths;
$_SERVER["DOCUMENT_ROOT"] = $_SERVER["DOCUMENT_ROOT"]=="" ? "/var/www2/portal/" : $_SERVER["DOCUMENT_ROOT"];


require_once ($_SERVER["DOCUMENT_ROOT"]."podatelnasvj/config.php");
require_once ($podatelnaSvj["basePath"]."func/func.php");
require_once ($podatelnaSvj["basePath"]."func/func_podatelna.php");
require_once ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
require_once ($podatelnaSvj["rootPath"]."func/mysql.php");
require_once ($podatelnaSvj["basePath"]."func/email.php");
require_once ($podatelnaSvj["rootPath"]."vendor/autoload.php");
require_once($podatelnaSvj["rootPath"]."vendor/setasign/fpdf/fpdf.php");

$filename = Date("U");
$fullFileName = $podatelnaSvj["rootPath"]."files/podatelnasvj/splitRequest/".$filename.".txt";
$logfile = fopen($fullFileName, "a+");

$attPath = $podatelnaSvj["attPath"];
$file = $attPath."/2f78acb407cb9cdf60debb781727a45939d72f8b6f7ee7325c5b87af98cc81ec";


$pdf = new \setasign\Fpdi\Fpdi();
$pdf->AddPage();
// set the source file
$pageCount = $pdf->setSourceFile($file);
echo $pageCount;
echo $file."<br/>";
$pages = "1-2,3-4";
$docArray = explode(",",$pages);
foreach($docArray as $doc){
    echo $doc."<br/>";
    $pageRange = explode("-",$doc);
    var_dump($pageRange);
    $newpdf = new \setasign\Fpdi\Fpdi();
    for($x=$pageRange[0]; $x<=$pageRange[1];$x++){
        echo "Importing Page ".$x."<br/>";
        $newpdf->AddPage();
        $newpdf->setSourceFile($file);
        $newpdf->useTemplate($newpdf->importPage($x));
    }
    $new_filename = $file."_".$doc.".pdf";
    $newpdf->Output($new_filename, "F");
}
die();

$pdf = new \setasign\Fpdi\Fpdi();
$newpdf = new \setasign\Fpdi\Fpdi();
$pdf->AddPage();
// set the source file
$pageCount = $pdf->setSourceFile($file);



echo "<pre>";
echo $pageCount."<br/>";
var_dump($pdf);

die();





// PPM DATA
$tenantId = "2c7f79cd-a4a1-4f8d-a29e-204affc0d03b";
$clientId = "6211d47b-1cbf-4eb0-bf2b-5a61051ebdfd";
$clientSecret = "y4B8Q~11HT~RS25Ihw1wSninKCLOhAyA_lB0na6d";
$urlRequest = "/users/podatelna@ppmas.cz/sendMail";

$extractMailbox = "vytezovanifaktur@ppmas.cz";


$atts = PodatelnaSvjGetAttachmentsToExtract();

if ($atts){
    writeLog($logfile,"Attachments for extract: ".count($atts)); 
    $accessToken = getGraphToken($tenantId,$clientId,$clientSecret);
    $graph = new Graph();
    $graph->setBaseUrl("https://graph.microsoft.com/")->setAccessToken($accessToken);

    foreach($atts as $att){
        $error = ""; // reset hodnoty
        unset($result);

        // vytvorime Zaznam o pozadavku
        $requestId = PodatelnaSvjCreateExtractRequest($att["id"]);
        writeLog($logfile,"Extract request #".$requestId." for AttachmentID". $att["id"].", sender:".$att["senderEmail"].", fileName:".$att["name"]);

        $messageBody = html_entity_decode(htmlspecialchars_decode($att["senderEmail"]));
        $subject = html_entity_decode(htmlspecialchars_decode("PodatelnaSVJ - ExtractRequest | ".$requestId." | 1"));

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
        $mailBody["Message"]["toRecipients"] = Array();
        array_push($mailBody["Message"]["toRecipients"], ["emailAddress"=> ["address" =>$extractMailbox]]);

        // Add attachment
        $mailBody["Message"]["attachments"] = Array();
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
            }else{
                writeLog($logfile,"Response OK");
            }
         
          
        }else{
            writeLog($logfile,"Prepare ERROR: ".$error);
        }

    } // end foreach
}else{
    writeLog($logfile,"No attachments to process");
}
fclose($logfile);