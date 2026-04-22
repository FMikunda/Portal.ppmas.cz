<?php
session_start();
$time = microtime(true);
include ("config.php");
include ($podatelnaPPM["basePath"]."func/func.php");
include ($podatelnaPPM["basePath"]."func/func_podatelnappm.php");
include ($podatelnaPPM["rootPath"]."func/mysql_connect.php");
include ($podatelnaPPM["rootPath"]."func/mysql.php");
include ($podatelnaPPM["rootPath"]."func/email.php");
include ($podatelnaPPM["rootPath"]."func/security.php");
include ($podatelnaPPM["rootPath"]."func/func_shared.php");
include ($podatelnaPPM["rootPath"]."vendor/autoload.php");

$id = IsSet($_POST["id"]) ? intval($_POST["id"]) : 0;

switch(@$_POST["action"]){
    case "processEmailAttachement":
        $types = Array("auto"=>20,"manual"=>30,"keep"=>90,"ignore"=>98,"excel2pdf"=>60);
        $states  = Array("auto"=>20,"manual"=>30,"keep"=>99,"ignore"=>99,"excel2pdf"=>26);
        $att = PodatelnaPPMGetEmailAttachmentById($id);
        // Pozadavek na rozdeleni faktury
        // 1. Rozdel fakturu a uloz pod novym jmenem
        if ($_POST["pagesFlag"]==1 ){
            $docs = explode(',',$_POST["pages"]);
            if (count($docs)>1){
                // Create new attachments
                for($x=0;$x<count($docs);$x++){
                    $file       = $podatelnaPPM["attPath"]."/".$att["file"];
                    $newfile    = GenerateAttachmentID("podatelna_ppm_email_attachment");
                    $newfilepath    = $podatelnaPPM["attPath"]."/".$newfile;
                    copy($file,$newfilepath);
                    // pridej stranky do nazvu dokumentu
                    $nameParts = explode('.',$att["name"]);
                    $newname = $nameParts[0]."-".$docs[$x].".".$nameParts[1]; 
                    $sqlData = Array(
                        Array("i","emailId",        $att["emailId"]),
                        Array("i","type",           $types[$_POST["type"]]+20), //+20 Rozdelit a pak Zpracovat automaticky/Rucne/ Type=40 a 50
                        Array("i","state",         40),
                        Array("s","pages",          $docs[$x]),
                        Array("s","file",           $newfile),
                        Array("s","name",           $newname),
                        Array("s","contentType",    $att["contentType"]),
                        Array("s","processedBy",$_SESSION["displayName"]), 
                        Array("s","processedDateTime",date("Y-m-d H:i:s"))
                    );
                    $sqlResponse = SQL_Insert("podatelna_ppm_email_attachment",$sqlData); 
                    PodatelnaPPMCreateExtractRequest($sqlResponse->insert_id,"splitDocument");


                }
                // Hlavni prilohu nastav jako Prilohu faktury
                $updateData = Array(  Array("i","type",90),Array("i","state",99),);
                $updateResult = SQL_Update("podatelna_ppm_email_attachment ",$id,$updateData);
            }
        }else{
            if (array_key_exists($_POST["type"],$types)){
                $updateData = Array(  
                    Array("i","type",$types[$_POST["type"]]),
                    Array("i","state",$states[$_POST["type"]]),
                    Array("s","processedBy",$_SESSION["displayName"]), 
                    Array("s","processedDateTime",date("Y-m-d H:i:s"))
                );
                if ($_POST["type"]=="excel2pdf" && $_POST["keepExcelAtt"]==1){
                    array_push($updateData,Array("s","note","keepAttachment")); // Note to keep XLS attachment as INV attachment
                }

                $updateResult = SQL_Update("podatelna_ppm_email_attachment ",$id,$updateData);
                // Automaticke vytezeni, pridej do fronty
                if ($_POST["type"]=="auto"){
                    $result = PodatelnaPPMCreateExtractRequest($id,"parseInvoice"); 
                }else if ($_POST["type"]=="excel2pdf"){
                    $result = PodatelnaPPMCreateExtractRequest($id,"excel2pdf"); 
                }

            }
        }
        if ($updateResult){
            $result = Array("result"=>true,"color"=>"success","message"=>"Příloha byla zpracována","type"=>$types[$_POST["type"]]);
        }else{
            $result = Array("result"=>false,"color"=>"alert","message"=>"Chyba zpracování dat");
        }
       
        // Get count of unprocessed attachments - if 0, finish email
        $unprocessedAtts = PodatelnaPPMGetEmailUnprocessedAttachments($att["emailId"]);
        if ($unprocessedAtts == 0){
            $updateData = Array(  
                Array("i","state",99),
                Array("s","processedBy",$_SESSION["displayName"]), 
                Array("s","processedDateTime",date("Y-m-d H:i:s"))
            );
            $updateResult = SQL_Update("podatelna_ppm_email_inbox ",$att["emailId"],$updateData);
        }
        
        echo json_encode($result);
    break;

    case "emailActionIgnore":
        $updateData = Array(  Array("i","state",98),Array("s","processedBy",$_SESSION["displayName"]) );
        $updateResult = SQL_Update("podatelna_ppm_email_inbox",$id,$updateData);
        if ($updateResult){
            $result = Array("result"=>true,"message"=>"Email bude ignorován");
        }else{
            $result = Array("result"=>false,"message"=>"Email se nepodařilo zpracovat");
        }
        echo json_encode($result); 
    break;

    case "emailActionAssignUser":
        $updateData = Array(Array("s","processedBy",$_SESSION["displayName"]) );
        $updateResult = SQL_Update("podatelna_ppm_email_inbox",$id,$updateData);
        $result = ($updateResult) ? Array("result"=>true,"message"=>"Email byl přiřazen k ".$_SESSION["displayName"]) : Array("result"=>false,"message"=>"Email se nepodařilo zpracovat");
        echo json_encode($result); 
    break;

    case "attActionReturnToEmail":
        $att = PodatelnaPPMGetEmailAttachmentById($id);
        if($att){
            if($att["stateAllowManual"]==1){
                if ($att["invoiceId"]!=""){
                    SQL_Delete("podatelna_ppm_invoice",$att["invoiceId"],"id");
                    SQL_Delete("podatelna_ppm_invoice_attachment",$att["id"],"attachment_id");
                }
                $data       = Array(Array("i","state", 10 ),
                                Array("i","type", 10 ),
                                Array("i","requestId",  NULL),
                                Array("i","invoiceId",  NULL)
                            ); 
                $sqlResult  = SQL_Update("podatelna_ppm_email_attachment",$id,$data);
                //Odstran vsechny pozadavky
                SQL_Delete("podatelna_ppm_invoice_extract_request",$id,"attachmentId");
                if ($sqlResult->error == ""){
                    //Vratime zpatky stav emailu
                    $data       = Array(Array("i","state", 40 ), Array("s","processedDateTime",date("Y-m-d H:i:s"))); // vraceno
                    $sqlResult  = SQL_Update("podatelna_ppm_email_inbox",$att["emailId"],$data);
                    $result = Array("result"=>true,"message"=>"Příloha byla vrácena zpátky do pošty");
                }else{
                    $result = Array("result"=>false,"message"=>"Přílohu se nepodařilo vrátit");
                }
            }else{
                $result = Array("result"=>false,"message"=>"Přílohu již nelze vrátit");
            }
        }else{
            $result = Array("result"=>false,"message"=>"Chyba vstupních dat");
        }
        echo json_encode($result);
    break;

    case "attActionExtractResubmit":
        $att        = PodatelnaPPMGetEmailAttachmentById($id);
        $updateData = Array(
            Array("s","statusCode",null), 
            Array("s","response",null), 
            Array("s","processedDateTime"),
            Array("s","responseDateTime"),
            Array("s","created",date("Y-m-d H:i:s"))
        );
        $updateResult = SQL_Update("podatelna_ppm_invoice_extract_request",$att["requestId"],$updateData);
            
        if ($updateResult->error ==""){
            $result = Array("result"=>true,"message"=>"Příloha odeslána do fronty ke zpracování");
        }else{
            $result = Array("result"=>false,"message"=>"Přílohu se nepodařilo aktualizovat");
        }
        echo json_encode($result);   
    break;

    case "removeInvoiceAttachment":
        GLOBAL $podatelnaPPM;
        $att = PodatelnaPPMGetInvoiceAttachmentById($id);
        $query = "DELETE from podatelna_ppm_invoice_attachment WHERE id=".$id;
        $result = SQL_UpdateByQuery($query);
        if ($result->affected_rows ==1){
            $file = $podatelnaPPM["attPath"] ."/".$att["file"];
            @unlink($file);
            $result = Array("result"=>true,"message"=>"Příloha byla odstraněna");
        }else{
            $result = Array("result"=>false,"message"=>"Přílohu se nepodařilo odtranit");
        }
        echo json_encode($result); 
    break;

    case "invoice_extract_header":
        $attId = @$_POST["attId"];
        $mode = $_POST["mode"];
        $invoice_id = IsSet($_POST["id"]) ? $_POST["id"] : false;
        $dataSource = "POST";   // flag pro formular
        $formError = Array();
        $error =false;

        $required = Array(
            "subject_id"=>"\d+",
            "vendorId"=>"\d+",
            "variableSymbol"=>"\d+",
            "invoiceDate"=>"\d{2}.\d{2}.\d{4}",
            "dueDate"=>"\d{2}.\d{2}.\d{4}",
            "fiscalYear"=>"\d+",
            "totalAmount"=>"((-)?(\d+[ ])?(\d+[ ])?\d+[.]\d+)",
            "bankAccountPrefix"=>"\d{0,6}",
            "bankAccountNumber"=>"\d{1,10}",
            "bankAccountCode"=>"\d{3,4}",
            "invoiceText"=>"(.)+"
        );
        foreach ($required as $k=>$v){
            if (array_key_exists($k,$_POST)){
                if (!preg_match('/^'.$v.'$/', $_POST[$k], $result)){
                    $formError[($k)]="Value '".$_POST[$k]."' doesnt meet rule ".$v;    
                }
            }else{
                $formError[$k] = "Missing value";
            }
        }

        if (GetInvoiceApproverBySubjectId($_POST["subject_id"]) == false){
            $formError["approver"] = "Chyba nastavení objektu. Chybí schvalovatel faktur";
        }

        if (count($formError)==0){
            $subject = GetSubject($_POST["subject_id"]);
            $approver = user_getUserById($subject["invoice_approver"]);
            $sqlData = Array(
                Array("i","subject_id",      $_POST["subject_id"]),
                Array("s","vendorId",       $_POST["vendorId"]),
                Array("s","approverName",   $approver["displayName"]),
                Array("i","approver",       $subject["invoice_approver"]),
                Array("i","variableSymbol", $_POST["variableSymbol"]),
                Array("i","fiscalYear",     $_POST["fiscalYear"]),
                Array("i","invoiceTax",         (array_key_exists("invoiceTax",$_POST) ? $_POST["invoiceTax"] : null)),
                Array("i","invoicePaid",        (array_key_exists("invoicePaid",$_POST) ? $_POST["invoicePaid"] : null)),
                Array("i","invoiceInkaso",      (array_key_exists("invoiceInkaso",$_POST) ? $_POST["invoiceInkaso"] : null)),
                Array("i","invoiceTP",          (array_key_exists("invoiceTP",$_POST) ? $_POST["invoiceTP"] : null)),
                Array("s","invoiceDate",    DateTime::createFromFormat('d.m.Y', $_POST["invoiceDate"])->format("Y-m-d")),
                Array("s","dueDate",        DateTime::createFromFormat('d.m.Y', $_POST["dueDate"])->format("Y-m-d")),
                Array("d","totalAmount",         preg_replace('/\s+/','',$_POST["totalAmount"])),
                Array("s","bankAccountPrefix",     $_POST["bankAccountPrefix"] == "0" ? "" : $_POST["bankAccountPrefix"]),
                Array("s","bankAccountNumber",    $_POST["bankAccountNumber"]),
                Array("s","bankAccountCode",    $_POST["bankAccountCode"]),
                Array("s","invoiceText",    $_POST["invoiceText"]),
                Array("s","internalNote",    $_POST["internalNote"]),
            );

            if ($invoice_id){
                // 1. Get current invoice - compare Subject - if different, generate new DraftId
                $currentInvoice = PodatelnaPPMGetInvoiceBasicById($invoice_id);
                SQL_Transaction_Start();
                if (($currentInvoice["subject_id"] != $_POST["subject_id"])  || ($currentInvoice["fiscalYear"] != $_POST["fiscalYear"])){
                    $lastIndex = PodatelnaPPMGetAvailableDraftId($_POST["subject_id"],$_POST["fiscalYear"]);
                    $draftId = $_POST["subject_id"]."-".substr($_POST["fiscalYear"],-2)."-".str_pad($lastIndex,4,"0",STR_PAD_LEFT);
                    array_push($sqlData,Array("s","draftId",$draftId));
                    $newIndex = true;
                }else{
                    $newIndex = false;
                }

                // 2. Update data
                $sqlResult = SQL_Update("podatelna_ppm_invoice",$invoice_id,$sqlData);
                if ($sqlResult->errno == 0){
                    if($newIndex){
                        if(PodatelnaPPMUpdateAvailableDraftId($_POST["subject_id"],$_POST["fiscalYear"],$lastIndex)){
                            SQL_Transaction_Commit();
                            PodatelnaPPMAddBankAccountFromInvoice($invoice_id);
                        }else{
                            SQL_Transaction_Rollback();        
                            $error = "DraftId";
                        }
                    }else{
                        SQL_Transaction_Commit();
                        PodatelnaPPMAddBankAccountFromInvoice($invoice_id);
                    }
                }else{
                    SQL_Transaction_Rollback();        
                    if ($sqlResult->errno == 1062){
                        $duplicity = PodatelnaPPMGetInvoiceDuplcityByKeys($_POST["vendorId"],$_POST["variableSymbol"],DateTime::createFromFormat('d.m.Y', $_POST["invoiceDate"])->format("Y-m-d"),DateTime::createFromFormat('d.m.Y', $_POST["dueDate"])->format("Y-m-d"),$_POST["druh_id"]);
                        if ($duplicity["faktura_id"]==""){
                            $error = "Konflikt s návrhem faktury <strong>".$duplicity["draftId"]."</strong>";
                        }else{
                            $error = "Duplicita faktury <a href='#' onClick='invoicePreview(".$duplicity["id"].")'>".$duplicity["faktura_id"]."</a>";
                        }
                    }
                }
            }else{
                SQL_Transaction_Start();
                $lastIndex = PodatelnaPPMGetAvailableDraftId($_POST["subject_id"],$_POST["fiscalYear"]);
                $draftId = $_POST["subject_id"]."-".substr($_POST["fiscalYear"],-2)."-".str_pad($lastIndex,4,"0",STR_PAD_LEFT);
                array_push($sqlData,Array("s","draftId",$draftId));
                $insertResult = SQL_Insert("podatelna_ppm_invoice",$sqlData); //ignore duplicities

                if($insertResult->insert_id>0){
                    $invoice_id = $insertResult->insert_id; // Ulozime InvoiceId pro rozpocet;
                   
                    $updateResult = PodatelnaPPMUpdateAvailableDraftId($_POST["subject_id"],$_POST["fiscalYear"],$lastIndex);
                    if ($updateResult){
                        $sqlData = Array( Array("i","invoiceId", $invoice_id), Array("s","processedBy",$_SESSION["displayName"]), Array("s","processedDateTime",date("Y-m-d H:i:s")) );
                        $updateResult1 = SQL_Update("podatelna_ppm_email_attachment",$attId,$sqlData);
                        if ($updateResult1){
                            //ulozit hlavni prilohu
                            $query = "INSERT INTO podatelna_ppm_invoice_attachment (attachment_id,email_id,invoice_id,isPrimary,file,name,contentType) Select id as 'attachment_id',emailId as 'email_id', '".$invoice_id."' as 'invoice_id',1 as 'isPrimary',file,name,contentType FROM podatelna_ppm_email_attachment WHERE id=".$attId;
                            $result = SQL_UpdateByQuery($query);
                            if ($result){
                                SQL_Transaction_Commit();
                                PodatelnaPPMAddBankAccountFromInvoice($invoice_id);
                            }else{
                                SQL_Transaction_Rollback();   
                                $error = "Primary Attachment";
                            }
                        }else{
                            //Error update Attachment
                            SQL_Transaction_Rollback();        
                            $error = "Attachment";
                        }
                    }else{
                        //Error update DraftId
                        SQL_Transaction_Rollback();    
                    $error = "Draft";
                    }
                }else{
                    //Error create Invoice
                    SQL_Transaction_Rollback();
                    if ($insertResult->errno=="1062")
                        $duplicity = PodatelnaPPMGetInvoiceDuplcityByKeys($_POST["vendorId"],$_POST["variableSymbol"],DateTime::createFromFormat('d.m.Y', $_POST["invoiceDate"])->format("Y-m-d"),DateTime::createFromFormat('d.m.Y', $_POST["dueDate"])->format("Y-m-d"),$_POST["druh_id"]);
                        if ($duplicity["faktura_id"]==""){
                            $error = "Konflikt s návrhem faktury <strong>".$duplicity["draftId"]."</strong>";
                        }else{
                            $error = "Duplicita faktury <a href='#' onClick='invoicePreview(".$duplicity["id"].")'>".$duplicity["faktura_id"]."</a>";
                        }
                       // $error = "Invoice -> ". $insertResult->error;
                }
            }
        }else{
            $error = "Vstupní údaje nejsou v pořádku";
        }

        if ($error !== false){
            $data = $_POST;
            include("forms/invoice_extract_header.php");
        }else{
            include("forms/invoice_extract_attachment.php");
        }
        die();

    break;



    case "invoice_extract_attachment":
        $invoice_id = $_POST["invoice_id"];
        $mode = $_POST["mode"];
        if ($mode == "verify"){
            include("forms/invoice_extract_finish.php");
        }else{
            include("forms/invoice_extract_overview.php");
        }

    break;
    case "invoice_extract_update_attachment":
        $state = $_POST["state"]==0 ? 0 : 1;
        $invoice_id = intval($_POST["invoice_id"]);
        if ($invoice_id>0){
            if($state == 1){
                $query = "INSERT INTO podatelna_ppm_invoice_attachment (attachment_id,invoice_id,email_id,file,name,contentType) Select id as 'attachment_id', '".$invoice_id."' as 'invoice_id', emailId as 'email_id', file,name,contentType FROM podatelna_svj_email_attachment WHERE id=".$id;
                $result = SQL_UpdateByQuery($query);
                echo ($result->error=="") ? json_encode(Array("result"=>true,"message"=>"Příloha přidána")) : json_encode(Array("result"=>false,"message"=>"Přílohu se nepodařilo přidat ".$result->error));   
            }else{
                $query = "Delete FROM podatelna_ppm_invoice_attachment WHERE invoice_id=".$invoice_id." AND attachment_id =".$id;
                $result = SQL_UpdateByQuery($query);
                echo ($result->error=="") ? json_encode(Array("result"=>true,"message"=>"Příloha odebrána")) : json_encode(Array("result"=>false,"message"=>"Přílohu se nepodařilo odebrat"));   
            }
        }

    break;




    case "newsupplier":
        $response = supplier_AddSupplier($_POST["ic"]);
        echo json_encode(Array("result"=>$response["result"],"message"=>$response["message"]));   
    break;
}


?>