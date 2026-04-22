<?php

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


function recipientsToString($recipients){
    $text = "";
    if ($recipients){
        foreach($recipients as $r){
            $text .= $r["emailAddress"]["address"].", ";
        }
        return substr($text,0,-2);
    }else{
        return "";
    }
}

function forwardEmail($id){
    Global $graph,$urlRequest;
    $data = json_encode (Array('comment' => $id,
                                'toRecipients'=>Array(0=>Array('emailAddress'=>Array("name"=>"test","address"=>"fmikunda@pc365.cz")))
                            )
                        );
    $url = $urlRequest."/".$id."/forward";
    return $graph  ->createRequest('POST', $url)
                        ->attachBody($data)
                        ->setReturnType(Model\Message::class)
                        ->setTimeout("1000")
                        ->execute(); 
}



function markEmailAsRead($id){
    Global $graph,$urlRequest;
    $data = json_encode (Array('isRead' => 'true'));
    $url = $urlRequest."/".$id;
    return $graph  ->createRequest('PATCH', $url)
                        ->attachBody($data)
                        ->setReturnType(Model\Message::class)
                        ->setTimeout("1000")
                        ->execute(); 
}

function replaceInLineAttachments($body,$attachment){
    $search = "cid:".$attachment->getContentId();
    $newdata = "data:".$attachment->getContentType().";base64,".$attachment->getContentBytes();
    return str_replace($search,$newdata,$body);
}

// Uloz telo emailu na disk, vrat True/False 
Function SaveEmail2Disk($path,$filename,$msg){
    $file = $path."/".$filename;
    $msg = !$msg ? "..." : $msg; // Kontrola na prazdny email, pokud je prazdny zapis "..."
    @unlink($file);
    If(file_put_contents($file,$msg)){
      return true;
    }else{
      return false;
    }
}

function remove_emoji($string) {

    // Match Emoticons
    $regex_emoticons = '/[\x{1F600}-\x{1F64F}]/u';
    $clear_string = preg_replace($regex_emoticons, '', $string);
  
    // Match Miscellaneous Symbols and Pictographs
    $regex_symbols = '/[\x{1F300}-\x{1F5FF}]/u';
    $clear_string = preg_replace($regex_symbols, '', $clear_string);
  
    // Match Transport And Map Symbols
    $regex_transport = '/[\x{1F680}-\x{1F6FF}]/u';
    $clear_string = preg_replace($regex_transport, '', $clear_string);
  
    // Match Miscellaneous Symbols
    $regex_misc = '/[\x{2600}-\x{26FF}]/u';
    $clear_string = preg_replace($regex_misc, '', $clear_string);
  
    // Match Dingbats
    $regex_dingbats = '/[\x{2700}-\x{27BF}]/u';
    $clear_string = preg_replace($regex_dingbats, '', $clear_string);
  
    return $clear_string;
  }



  function getBoundaries($string,$content,$endString="\""){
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

function setMessageAsRead($graph,$urlRequest,$messageId){
    $result = Array("code"=>200,"pharse"=>"","message"=>"");
    try{
        $sendBody = array( 'isRead' => true );
        $response = $graph->createRequest('PATCH', $urlRequest.'/'.$messageId)
                    ->attachBody($sendBody)
                    ->execute();
    }catch(GuzzleHttp\Exception\ClientException $e){
        $result["code"] = $e->getResponse()->getStatusCode();
        $result["phrase"] = $e->getResponse()->getReasonPhrase();
        $result["message"] = $e->getMessage();
    }
    return $result;
}

function deleteMessageById($graph,$urlRequest,$messageId){
    $result = Array("code"=>200,"pharse"=>"","message"=>"");
    try{
        $response = $graph->createRequest('DELETE', $urlRequest.'/'.$messageId)->execute();
    }catch(GuzzleHttp\Exception\ClientException $e){
        $result["code"] = $e->getResponse()->getStatusCode();
        $result["phrase"] = $e->getResponse()->getReasonPhrase();
        $result["message"] = $e->getMessage();
    }
    return $result;
}


Function SaveEmailAttachment2Disk($path,$table,$emailId,$attachment){
    Global $logfile;
    $attachmentID   = GenerateAttachmentID($table);
    $file           = $path."/".$attachmentID;
    $filetmp        = $path."/".$attachmentID."tmp";
    $filedec          = $path."/".$attachmentID."dec";
    $saveFile = file_put_contents($file,base64_decode($attachment->getContentBytes()));
    $emailColumn = $table=="helpdesk_email_attachment" ? "email_id" : "emailId";

    if ($saveFile){
    echo $file;
    
        // Pokud email obsahuje el. podpis, vytezime prilohu a ulozime bez podpisu
        if (strtolower($attachment->getContentType())=="multipart/signed"){
            writeLogMessage($logfile,"Email contains electronic signature"); 
            echo "Email contains electronic signature\n";

            $c = "openssl smime -verify -in ".$file." -noverify -out ".$filetmp;
            writeLogMessage($logfile,$c); 
            exec($c,$out);

            if (file_exists($filetmp)){
                $content = file_get_contents($filetmp);
                $parts    = explode("\n\r",$content);
                // Prochazime casti emailu
                foreach($parts as $i=>$v){
                    // Ak cast emailu obsahuje informaci o prilohe a typ neni signature
                    If(strpos($v,"Content-Disposition: attachment;") && strpos($v,"Content-Type: application/pkcs7-signature;") == false){
                        
                        $r = str_replace("\n","",$v);
                        // Pokud radek zacina Content-Type - ziskej typ a nazev souboru
                        If (str_contains($r,"Content-Type")){;
                            writeLogMessage($logfile,"DATA:".$r); 
                            $contentType    = getBoundaries("Content-Type:",$r,";");
                            //$filename       = getBoundaries("name=",$r);

                            $mime = str_replace(["\r\n", "\r"], "\n", $r);   // normalize line breaks
                            $mime = preg_replace("/\n[ \t]+/", " ", $r);     // unfold headers (RFC 822)
                            if (preg_match('/name="?([^";\s]+)"?/i', $mime, $matches)){
                                $filename = $matches[1];
                            }else{
                                $filename ="příloha.pdf";
                            }

                            if ($filename!="" && $contentType!=""){

                            
                                writeLogMessage($logfile,"ContentType:".$contentType);
                                writeLogMessage($logfile,"FileName:".$filename);
                                
                                $attachmentID   = GenerateAttachmentID($table);
                                $file           = $path."/".$attachmentID;
                                // u helpdesku je upraven nazev sloupce - u ostatnich je potreba upravit
                                
                                if (file_put_contents($file,base64_decode($parts[$i+1]))){
                                    unlink($filetmp);
                                    $insertData = Array(
                                        Array("s","file",$attachmentID),
                                        Array("i",$emailColumn,$emailId),
                                        Array("s","name",$filename),
                                        Array("s","contentType",$contentType)
                                    );
                                    $insertResult = SQL_Insert($table,$insertData);
                                    writeLogMessage($logfile,"File saved, SQL:".$insertResult->insert_id); 
                                }else{
                                    writeLogMessage($logfile,"File save error:".$file); 
                                }
                            }else{
                                writeLogMessage($logfile,"Unable to parse email part:".$r); 
                            }
                            
                        }
                    };
                }
           }
        // Klasicka priloha, neni co resit
        }else{
            $insertData = Array(
                Array("s","file",$attachmentID),
                Array("i",$emailColumn,$emailId),
                Array("s","name",$attachment->getName()),
                Array("s","contentType",$attachment->getContentType())
            );
            $insertResult = SQL_Insert($table,$insertData);
        }

    }else{
        return false;
    }
    
   
    return ($insertResult->error=="") ? true : false;
  }

  Function GenerateAttachmentID($table){
    Global $db;
    do{
        $hash = hash('sha256',Date('U')."".rand(0,100));
        $query = "Select count(file) from ".$table." where file=?";
        $sql = $db->prepare($query);
        $sql->bind_param("s",$hash);
        $count = SQL_SelectRow($sql);
    }while($count[0] > 0);
    return $hash;
  }








?>