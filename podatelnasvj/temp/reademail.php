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
    // redefine doc root
    $_SERVER["DOCUMENT_ROOT"] = "/var/www2/portal";
    require_once ("/var/www2/portal/podatelnasvj/config.php");
    $emlpath = "/var/www2/portal/files/podatelnasvj/eml";
    $attpath = "/var/www2/portal/files/podatelnasvj/att";
}




require_once ($podatelnaSvj["basePath"]."func/func.php");
require_once ($podatelnaSvj["basePath"]."func/func_podatelna.php");

require_once ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
require_once ($podatelnaSvj["rootPath"]."func/mysql.php");
require_once ($podatelnaSvj["rootPath"]."func/email.php");
require_once ($podatelnaSvj["rootPath"]."vendor/autoload.php");




use Microsoft\Graph\Graph;
use Microsoft\Graph\Model;

use Microsoft\Graph\GraphServiceClient;
use Microsoft\Graph\Generated\Users\UsersRequestBuilderGetRequestConfiguration;



// PPM DATA
$tenantId = "2c7f79cd-a4a1-4f8d-a29e-204affc0d03b";
$clientId = "e7efc768-f86a-4e1a-9169-6b8f768d944b"; // Application ID
$clientSecret = "P8J8Q~Ufkdp4_lqh_j350zrhchDPIocjY.2c~bD8"; //P8J8Q~Ufkdp4_lqh_j350zrhchDPIocjY.2c~bD8
$urlRequest = "/users/podatelna@ppmas.cz/mailFolders('Inbox')/messages";

    
    $file = "a08bf6f6e9897c4ac3e8483013fe7b0b35ab75ae923e645d5dd16b30d2232d6f";
    //$file = "44af7b6f855b000b062626133647ae3b163c8fc7380d95d0b15e295833a5b559";
    //$file = $_GET["file"];



    function getBoundaries2($string,$content,$endString="\""){
        $bstart = strpos($content,$string)+strlen($string);
        $bend   = strpos($content,$endString,$bstart+1);
        if (!$bend){
            if (substr($content,$bstart+1,1)=="\""){
                $bend = strpos($content,"\"",$bstart);    
            }else{
                $bend = strpos($content,"\r",$bstart) ? strpos($content,"\r",$bstart) : strpos($content," ",$bstart);
            }
        }
        return  str_replace('"','',trim(substr($content,$bstart,$bend-$bstart)));
    }


    if (file_exists($podatelnaSvj["attPath"]."/".$file)){
        $f  = $podatelnaSvj["attPath"]."/".$file;
        $ff = $podatelnaSvj["attPath"]."/000.bin";
        echo "ok";
        $c = "openssl smime -verify -in ".$f." -noverify -out ".$ff;
        echo "<br/>".$c."<br/>";
        exec($c,$out);


        $content = file_get_contents($f);
        //$boundary = getBoundaries("boundary=\"",$content);
        $parts    = explode("\n\r",$content);
        
        foreach($parts as $i=>$v){
            $contentType = $filename = "";
            If(strpos($v,"Content-Disposition: attachment;") && strpos($v,"pkcs7-signature;") ==false ){
                //echo "<pre>".$v."</pre>";
                $rows    = explode("\n",$v);
                $r = str_replace("\n","",$v);
                //foreach($rows as $ii=>$r){
                    If (str_contains($r,"Content-Type")){;
                        $contentType    = getBoundaries2("Content-Type:",$r,";");
                        $filename       = getBoundaries2("name=",$r);
                        echo $contentType."<br/>";
                        echo $filename ."<br/>";
                        
                  //      break;
                    }
                //}
                header("Content-type: application/pdf"); 
                header("Content-Disposition: inline; filename=".rawurlencode ($filename)."");
                ob_clean();
                echo base64_decode($parts[$i+1]);
                break;

                
               

            };
                
            
            
            echo "<hr/>";
        }
die();
        if (strlen($boundary)>1){
            $result = explode($boundary,$content);
            foreach($result as $i=>$v){
                // jedna se o prilohu
                if (strpos($v,"Content-Disposition: attachment")){
                    $contentType    = getBoundaries("Content-Type:",$v,";");
                    $filename       = getBoundaries("filename=\"",$v);
                    echo $i;
                    echo $contentType."<br/>";
                    echo $filename ."<br/>";

                          header("Content-type: application/pdf"); 
                          header("Content-Disposition: inline; filename=".rawurlencode ("aaa.pdf" )."");
                       //   ob_clean();
                       //   echo base64_decode($parts[3]);
                    
                }
            }
                
        }
    }

    if (sizeof($result)==5){
    //      header("Content-type: application/pdf"); 
    //      header("Content-Disposition: inline; filename=".rawurlencode ("aaa.pdf" )."");
    //      ob_clean();
    //      echo base64_decode($result[3]);
    }




die();




$guzzle = new \GuzzleHttp\Client();
$url = 'https://login.microsoftonline.com/' . $tenantId . '/oauth2/v2.0/token';
echo "<pre>";
try{
$token = json_decode($guzzle->post($url, [
    'form_params' => [
        'client_id' => $clientId,
        'client_secret' => $clientSecret,
        'scope' => 'https://graph.microsoft.com/.default',
        'grant_type' => 'client_credentials',
    ],
])->getBody()->getContents());
}catch (Exception $e){
    var_dump($e);
}
$accessToken = $token->access_token;

var_dump($accessToken);


$graph = new Graph();
$graph->setBaseUrl("https://graph.microsoft.com/")->setAccessToken($accessToken);

$messageQueryParams = array (
    "\$select" => "isRead,subject,body,bodyPreview,id,receivedDateTime,sender,toRecipients,ccRecipients",
    "\$skip" => "0",
    "\$top" => "1"
);


$url_combiner = '?';
$getMessagesUrl = urldecode($urlRequest . $url_combiner . http_build_query($messageQueryParams));
$response = $graph  ->createRequest('GET', $getMessagesUrl)
                    ->addHeaders(array("Content-Type" => "application/json"))
                    ->setReturnType(Model\Message::class)
                    ->execute();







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
    "\$top" => "1",
    "\$filter" =>"isRead eq false"
);


$url_combiner = '?';
$getMessagesUrl = urldecode($urlRequest . $url_combiner . http_build_query($messageQueryParams));
$response = $graph  ->createRequest('GET', $getMessagesUrl)->addHeaders(array("Content-Type" => "application/json"))->setReturnType(Model\Message::class)->execute();





echo "o365:";
foreach($response as $msg) {

//var_dump($msg);
echo "<pre>";
echo $msg->getSubject();


// Pokusime se nastavit email jako precteny
try{
    $sendBody = array( 'isRead' => true );
    $response = $graph->createRequest('PATCH', $urlRequest.'/'.$msg->getId())
                ->attachBody($sendBody)
                ->execute();
}catch(GuzzleHttp\Exception\ClientException $e){
    $result["code"] = $e->getResponse()->getStatusCode();
    $result["phrase"] = $e->getResponse()->getReasonPhrase();
    $result["message"] = $e->getMessage();
}

var_dump($result);
echo "<hr/>";
}


function getAttachments($id){
    Global $graph,$urlRequest;
    $url = $urlRequest."/".$id."/attachments";
    return $graph  ->createRequest('GET', $url)
                        ->addHeaders(array("Content-Type" => "application/json"))
                        ->setReturnType(Model\FileAttachment::class)
                        ->setTimeout("1000")
                        ->execute(); 
}



die();




?>
