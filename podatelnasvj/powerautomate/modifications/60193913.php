<?php
// PRE - Prazska Energetika
// Pokud faktura obsahuje zalohy a celkovou castku - pak vloz stejnou fakturu jeste jednou bez zaloh


if (array_key_exists("zalohyItemsCount",$data) && $data["zalohyItemsCount"]!="" && $data["totalAmount"]!=""){

//1 . Zkopiruj soubor a SQL zaznam
    $att = PodatelnaSvjGetEmailAttachmentById($request["attachmentId"]);

    $file           = $podatelnaSvj["attPath"]."/".$att["file"];
    $newfile        = GenerateAttachmentID("podatelna_svj_email_attachment");
    $newfilepath    = $podatelnaSvj["attPath"]."/".$newfile;
    if (copy($file,$newfilepath)){
        fwrite($myfile,"\r\nAttachment copied: ".$newfilepath);

        // Zapsat Prilohu do SQL
        $nameParts = explode('.',$att["name"]);
        $newname = $nameParts[0]."-Zalohy.".$nameParts[1]; 
        $sqlData = Array(
            Array("i","emailId",            $att["emailId"]),
            Array("i","type",               20), // Automaticke zpracovani
            Array("i","state",              22),    // Vytezeno
            Array("s","file",               $newfile),
            Array("s","name",               $newname),
            Array("s","contentType",        $att["contentType"]),
            Array("s","processedBy",        $att["processedBy"]),
            Array("s","processedDateTime",  $att["processedDateTime"])
        );
        $newatt = SQL_Insert("podatelna_svj_email_attachment",$sqlData); 
        if ($newatt->insert_id){
            fwrite($myfile,"\r\nAttachment SQL Created: ".$newatt->insert_id);
            //Zapsat novy request
            $sqlData = Array(
                Array("i","attachmentId",       $newatt->insert_id),
                Array("i","statusCode",         $request["statusCode"]), 
                Array("s","response",           $request["response"]),
                Array("s","requestType",        $request["requestType"]),
                Array("s","extractModel",       $request["extractModel"]),
                Array("s","processedDateTime",  Date("Y-m-d H:i:s")),
                Array("s","responseDateTime",   Date("Y-m-d H:i:s")),
            );
            fwrite($myfile,"\r\nNew Request Data: ".serialize($sqlData));
            $newRequest = SQL_Insert("podatelna_svj_invoice_extract_request",$sqlData); 
            if ($newRequest->insert_id){
                fwrite($myfile,"\r\nNew Request ID Created: ".$newRequest->insert_id);
                // Z puvodniho Dotazu vymazeme zalohy
                $query = "UPDATE podatelna_svj_invoice_extract_data SET zalohyItems=NULL, zalohyItemsCount=0 WHERE id=".$extractDataId;
                fwrite($myfile,"\r\n".$query);
                SQL_UpdateByQuery($query);
                $query = "UPDATE podatelna_svj_email_attachment SET requestId=".$newRequest->insert_id." WHERE id=".$newatt->insert_id;
                fwrite($myfile,"\r\n".$query);
                SQL_UpdateByQuery($query);


                // Upravime data a vlozime extra zaznam do extractData
                array_push($insertData,Array("s","note","Byla vytvořena automatická kopie faktury PRE se zálohami"));
                array_push($insertData,Array("d","confidentScore",$totalScore));
                $insertResult = SQL_Insert("podatelna_svj_invoice_extract_data",$insertData,"");
                fwrite($myfile, "\n\rExtra Extract Data SQL Result:".$insertResult->error);
                $query = "UPDATE podatelna_svj_invoice_extract_data SET requestId=".$newRequest->insert_id." WHERE id=".$insertResult->insert_id;
                SQL_UpdateByQuery($query);
                fwrite($myfile,"\r\n".$query);
                

            }else{
                fwrite($myfile,"\r\nUnable to add new Request to SQL".$newRequest->error);    
            }

        }else{
            fwrite($myfile,"\r\nUnable to add new Attachment to SQL".$newatt->error);    
        }

    }else{
        fwrite($myfile,"\r\nAttachment NOT CREATED: COPY from ".$file ." TO ".$newfilepath);
    }

}else{
    fwrite($myfile,"\r\nMain condition not meet - no ZalohyItems or missing invoiceTotal");
}

?>