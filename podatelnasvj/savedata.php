<?php
session_start();
$time = microtime(true);
include ("config.php");
include ($podatelnaSvj["basePath"]."func/func.php");
include ($podatelnaSvj["basePath"]."func/func_podatelna.php");
include ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
include ($podatelnaSvj["rootPath"]."func/mysql.php");
include ($podatelnaSvj["rootPath"]."func/email.php");
include ($podatelnaSvj["rootPath"]."func/security.php");
include ($podatelnaSvj["rootPath"]."func/func_shared.php");
include ($podatelnaSvj["rootPath"]."vendor/autoload.php");


$id         = IsSet($_POST["id"]) ? intval($_POST["id"]) : 0;

switch(@$_POST["action"]){
    case "user_settings_toggleGlobal":
      $globalRole = securitGetGlobalRole();
      $_SESSION["role"] = ($globalRole && IsSet($_SESSION["role"]) && $_SESSION["role"]==$globalRole["role_id"]) ? "" : $globalRole["role_id"];
      $message = $_SESSION["role"]=="" ? "Globální role byla vypnuta" : "Globální role byla zapnuta";
      die(json_encode(Array("result"=>true,"message"=>$message)));
    break;
    case "podatelnasvj_updateAttachmentType":
        $types = Array("auto"=>20,"manual"=>30,"keep"=>90,"ignore"=>98,"excel2pdf"=>60);
        $states  = Array("auto"=>20,"manual"=>30,"keep"=>99,"ignore"=>99,"excel2pdf"=>26);
        $att = PodatelnaSvjGetEmailAttachmentById($id);
        // Pozadavek na rozdeleni faktury
        // 1. Rozdel fakturu a uloz pod novym jmenem
        if ($_POST["pagesFlag"]==1 ){
            $docs = explode(',',$_POST["pages"]);
            if (count($docs)>1){
                // Create new attachments
                for($x=0;$x<count($docs);$x++){
                    $file       = $podatelnaSvj["attPath"]."/".$att["file"];
                    $newfile    = GenerateAttachmentID("podatelna_svj_email_attachment");
                    $newfilepath    = $podatelnaSvj["attPath"]."/".$newfile;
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
                    $sqlResponse = SQL_Insert("podatelna_svj_email_attachment",$sqlData); 
                    PodatelnaSvjCreateExtractRequest($sqlResponse->insert_id,"splitDocument");


                }
                // Hlavni prilohu nastav jako Prilohu faktury
                $updateData = Array(  Array("i","type",90),Array("i","state",99),);
                $updateResult = SQL_Update("podatelna_svj_email_attachment ",$id,$updateData);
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

                $updateResult = SQL_Update("podatelna_svj_email_attachment ",$id,$updateData);
                // Automaticke vytezeni, pridej do fronty
                if ($_POST["type"]=="auto"){
                    $result = PodatelnaSvjCreateExtractRequest($id,"parseInvoice"); 
                }else if ($_POST["type"]=="excel2pdf"){
                    $result = PodatelnaSvjCreateExtractRequest($id,"excel2pdf"); 
                }

            }
        }
        if ($updateResult){
            $result = Array("result"=>true,"color"=>"success","message"=>"Příloha byla zpracována","type"=>$types[$_POST["type"]]);
        }else{
            $result = Array("result"=>false,"color"=>"alert","message"=>"Chyba zpracování dat");
        }
       
        // Get count of unprocessed attachments - if 0, finish email
        $unprocessedAtts = PodatelnaSvjGetEmailUnprocessedAttachments($att["emailId"]);
        if ($unprocessedAtts == 0){
            $updateData = Array(  
                Array("i","state",99),
                Array("s","processedBy",$_SESSION["displayName"]), 
                Array("s","processedDateTime",date("Y-m-d H:i:s"))
            );
            $updateResult = SQL_Update("podatelna_svj_email_inbox ",$att["emailId"],$updateData);
        }
        
        echo json_encode($result);
    break;

    case "podatelnasvj_emailReportSpam":
            $updateData = Array(  Array("i","state",98),Array("s","processedBy",$_SESSION["displayName"]) );
            $updateResult = SQL_Update("podatelna_svj_email_inbox",$id,$updateData);
            if ($updateResult){
                $result = Array("result"=>true,"message"=>"Email bude ignorován");
            }else{
                $result = Array("result"=>false,"message"=>"Email se nepodařilo zpracovat");
            }
            echo json_encode($result); 
    break;

    case "podatelnasvj_cancelWaitingApproval":
        $email = PodatelnaSvjGetEmail($id);
        $updateData = Array(  Array("i","state",10),Array("s","processedBy",$_SESSION["displayName"]) );
        $updateResult = SQL_Update("podatelna_svj_email_inbox",$id,$updateData);
        if ($updateResult){
            $result = Array("result"=>true,"message"=>"Email byl vracen do stavu Čeká na zpracování");
        }else{
            $result = Array("result"=>false,"message"=>"Email se nepodařilo zpracovat");
        }
        echo json_encode($result); 
    break;

    case "podatelnasvj_removeInvoiceAttachment":
        $query = "DELETE from podatelna_svj_invoice_attachment WHERE id=".$id;
        $result = SQL_UpdateByQuery($query);
        if ($result->affected_rows ==1){
            $result = Array("result"=>true,"message"=>"Příloha byla odstraněna");
        }else{
            $result = Array("result"=>false,"message"=>"Přílohu se nepodařilo odtranit");
        }
        echo json_encode($result); 
    break;


    case "podatelnasvj_cancelIncorrectInvoice":
        $email = PodatelnaSvjGetEmail($id);
        $updateData = Array(  Array("i","state",10),Array("s","processedBy",$_SESSION["displayName"]) );
        $updateResult = SQL_Update("podatelna_svj_email_inbox",$id,$updateData);
        if ($updateResult){
            if ($email["state"]==30){
                $query = "DELETE from podatelna_svj_email_reply WHERE email_id=".$id;
                SQL_UpdateByQuery($query);
            }
            $result = Array("result"=>true,"message"=>"Email byl vracen do stavu Čeká na zpracování");
        }else{
            $result = Array("result"=>false,"message"=>"Email se nepodařilo zpracovat");
        }
        echo json_encode($result); 
    break;

    
    case "podatelnasvj_emailReportMissingConfirmation":
        $updateData = Array(  Array("i","state",20),Array("s","processedBy",$_SESSION["displayName"]) );
        $updateResult = SQL_Update("podatelna_svj_email_inbox",$id,$updateData);
        if ($updateResult){
            $result = Array("result"=>true,"message"=>"Email čeká na doručení potvrzení");
        }else{
            $result = Array("result"=>false,"message"=>"Email se nepodařilo zpracovat");
        }
        echo json_encode($result); 
    break;

    case "podatelnasvj_emailAssignToUser":
        $updateData = Array(Array("s","processedBy",$_SESSION["displayName"]) );
        $updateResult = SQL_Update("podatelna_svj_email_inbox",$id,$updateData);
        $result = ($updateResult) ? Array("result"=>true,"message"=>"Email byl přiřazen k ".$_SESSION["displayName"]) : Array("result"=>false,"message"=>"Email se nepodařilo zpracovat");
        echo json_encode($result); 
    break;

    // Potvrzeni doruceno, prirazeni k cekajicimu emailu
    case "podatelnasvj_emailAssignConfirmation":
        $id = $_POST["id"];
        $confirmationEmailId = $_POST["confirmationEmailId"];
        $emailPDF = $_POST["emailPDF"];
        $error = "";
        // 1. Pokud ma potvrzovaci email prilohy, zkopirujeme je do puvodniho emailu - nastavime jako prilohy
        $confirmationEmailAttachments = PodatelnaSvjGetEmailAttachments($confirmationEmailId);
        SQL_Transaction_Start();
        if ($confirmationEmailAttachments){
            foreach ($confirmationEmailAttachments as $att){
                $insertData = Array(  
                                Array("i","emailId",$id), // nove email ID
                                Array("i","type",90),  // Priloha
                                Array("i","state",99), // Priloha zpracovana
                                Array("s","file",$att["file"]),
                                Array("s","name",$att["name"]),
                                Array("s","contentType",$att["contentType"])
                            );
                $updateData = Array(Array("i","type",90), Array("i","state",98)); // Prilohy v puvodnim emailu nastav jako zpracovano
                $insertResult = SQL_Insert("podatelna_svj_email_attachment",$insertData); //ignore duplicities
                if (!$insertData) {$error = "Insert"; break;}
                $updateResult = SQL_Update("podatelna_svj_email_attachment",$att["id"],$updateData);
                if (!$updateResult) {$error = "Update"; break;}
            }
            if ($error ==""){
                // Konfirmacny email jako zpracovany
                $updateData = Array(Array("i","state",97), Array("s","processedBy",$_SESSION["displayName"]),Array("s","processedDateTime",date("Y-m-d H:i:s")));
                $updateResult = SQL_Update("podatelna_svj_email_inbox",$confirmationEmailId,$updateData);

                //Puvodni email cekajici na potvrzeni - Nastav na ceka na zpracovani, pripadne ceka na vytezeni emailu do PDF
                if ($emailPDF == 1){
                    $updateData = Array(Array("i","state",21), Array("s","processedBy",$_SESSION["displayName"])); // Ceka na konverzi PDF
                    $updateResult = SQL_Update("podatelna_svj_email_inbox",$id,$updateData);
                    $newRequest = PodatelnaSvjCreateExtractRequestByEmailId($id,"email2pdf");
                }else{
                    $updateData = Array(Array("i","state",23), Array("s","processedBy",$_SESSION["displayName"])); // Potvrzeno
                    $updateResult = SQL_Update("podatelna_svj_email_inbox",$id,$updateData);
                }
            }
        }else{
            $error ="NoAtt";
        }
        If ($error ==""){
            SQL_Transaction_Commit();
            $result = Array("result"=>true,"message"=>"Potvrzení faktury bylo zpracováno");
        }else{
            SQL_Transaction_Rollback();
            $result = Array("result"=>false,"message"=>"Potvrzení faktury se nepodařilo zpracovat (".$error.")");
        }
        echo json_encode($result); 

    break;
    
    case "podatelnasvj_attachmentResend2extract":
        $att        = PodatelnaSvjGetEmailAttachmentById($id);
        $updateData = Array(
            Array("s","statusCode",null), 
            Array("s","response",null), 
            Array("s","processedDateTime"),
            Array("s","responseDateTime"),
            Array("s","created",date("Y-m-d H:i:s"))
        );
        $updateResult = SQL_Update("podatelna_svj_invoice_extract_request",$att["requestId"],$updateData);
            
        if ($updateResult->error ==""){
            $result = Array("result"=>true,"message"=>"Příloha odeslána do fronty ke zpracování");
        }else{
            $result = Array("result"=>false,"message"=>"Přílohu se nepodařilo aktualizovat");
        }
        echo json_encode($result); 
    break;

    // Dorucena oprava faktury
    case "podatelnasvj_emailMatchIncorrectInvoice":
        $email          = PodatelnaSvjGetEmail($id);
        $attsAdd        = @$_POST["attsAdd"];
        $attsIgnore     = @$_POST["attsIgnore"];
        $incorrectEmail = @$_POST["emailIncorrectInvoice"];
        $error = "";

        // Prilohy priradime k novemu emailu
        if ($attsAdd != ""){
            $atts = explode(",",trim($attsAdd));
            foreach ($atts as $att){
                $updateData = Array(Array("i","emailId",$id), Array("i","type",10), Array("i","state",10));
                $result = SQL_Update("podatelna_svj_email_attachment",$att,$updateData);
                $error = $result->error !="" ? $result->error : $error;

            }
        }
        // Prilohy oznacime jako ignorovat
        if ($attsIgnore != ""){
            $atts = explode(",",$attsIgnore);
            foreach ($atts as $att){
                $updateData = Array(Array("i","type",98),Array("i","state",99));
                $result = SQL_Update("podatelna_svj_email_attachment",$att,$updateData);
                $error = $result->error !="" ? $result->error : $error;
            }
        }
        // Puvodni email oznacime jako zpracovan
            $updateData = Array(Array("i","state",96),Array("s","processedBy",$_SESSION["displayName"]), Array("s","processedDateTime",date("Y-m-d H:i:s")));
            $result = SQL_Update("podatelna_svj_email_inbox",$incorrectEmail,$updateData);
            $error = $result->error !="" ? $result->error : $error;
        // Novy email oznacime jako Opraveno
            $updateData = Array(Array("i","state",33),Array("s","processedBy",$_SESSION["displayName"]), Array("s","processedDateTime",date("Y-m-d H:i:s")));
            $result = SQL_Update("podatelna_svj_email_inbox",$id,$updateData);
            $error = $result->error !="" ? $result->error : $error;

            if ($error ==""){
                $result = Array("result"=>true,"message"=>"Email se špatnou fakturou byl vyřešen");
            }else{
                $result = Array("result"=>false,"message"=>"Email se nepodařilo zpracovat". $error);
            }
            echo json_encode($result); 
    break;
    case "podatelnasvj_reportMissingConfirmation":
        $email = PodatelnaSvjGetEmail($id);
        $attachments = @$_POST["attachments"];
        $responseText = @$_POST["responseText"];

        $insertData = Array(
            Array("i","email_id",           $email["id"]),
            Array("s","messageId",          $email["messageId"]),
            Array("s","type",               'missingConfirmation'),
            Array("s","attachments",        $_POST["attachments"]),
            Array("s","sender",             "podatelna@ppmas.cz"),
            Array("s","toRecipients",       $_SESSION["upn"]),
            Array("s","subject",            "RE: Žádost o doplnění údajů | ".$email["subject"]),
            Array("s","messageBody",        $_POST["responseText"]."\n\r".$_POST["recipients"])
        );
        $insertResult = SQL_Insert("podatelna_svj_email_reply",$insertData); //ignore duplicities
        If ($insertResult){
            $updateData = Array(  Array("i","state",20),Array("s","processedBy",$_SESSION["displayName"]) );
            $updateResult = SQL_Update("podatelna_svj_email_inbox",$id,$updateData);
            if ($updateResult){
                $result = Array("result"=>true,"message"=>"Odpověď byla odesláná do fronty ke zpracování");
            }else{
                $result = Array("result"=>false,"message"=>"Email se nepodařilo zpracovat");
            }
        }else{
            $result = Array("result"=>false,"message"=>"Odpověd na email se nepodařilo zpracovat (".$insertResult->error.")");
        }
        echo json_encode($result); 
        
    break;

    case "podatelnasvj_reportIncorrectInvoice":
        $email = PodatelnaSvjGetEmail($id);
        $attachments = @$_POST["attachments"];
        $responseText = @$_POST["responseText"];

        $insertData = Array(
            Array("i","email_id",           $email["id"]),
            Array("s","messageId",          $email["messageId"]),
            Array("s","type",               'incorrectInvoice'),
            Array("s","attachments",        $_POST["attachments"]),
            Array("s","sender",             "podatelna@ppmas.cz"),
            Array("s","toRecipients",       $_POST["recipients"]),
            Array("s","subject",            "RE: ".$email["subject"]),
            Array("s","messageBody",        $_POST["responseText"])
        );
        $insertResult = SQL_Insert("podatelna_svj_email_reply",$insertData); //ignore duplicities
        If ($insertResult){
            $updateData = Array(  Array("i","state",30),Array("s","processedBy",$_SESSION["displayName"]) );
            $updateResult = SQL_Update("podatelna_svj_email_inbox",$id,$updateData);
            if ($updateResult){
                $result = Array("result"=>true,"message"=>"Odpověď byla odesláná do fronty ke zpracování");
            }else{
                $result = Array("result"=>false,"message"=>"Email se nepodařilo zpracovat");
            }
        }else{
            $result = Array("result"=>false,"message"=>"Odpověd na email se nepodařilo zpracovat (".$insertResult->error.")");
        }
        echo json_encode($result); 
    break;

    case "podatelnasvj_forwardEmail":
        $email = PodatelnaSvjGetEmail($id);
        $attachments = @$_POST["attachments"];
        $responseText = @$_POST["responseText"];

        $insertData = Array(
            Array("i","email_id",           $email["id"]),
            Array("s","messageId",          $email["messageId"]),
            Array("s","type",               'forwardEmail'),
            Array("s","attachments",        $_POST["attachments"]),
            Array("s","sender",             "podatelna@ppmas.cz"),
            Array("s","toRecipients",       $_POST["recipients"]),
            Array("s","subject",            "RE: ".$email["subject"]),
            Array("s","messageBody",        $_POST["responseText"])
        );
        $insertResult = SQL_Insert("podatelna_svj_email_reply",$insertData); //ignore duplicities
        If ($insertResult){
            $updateData = Array(  Array("i","state",95),Array("s","processedBy",$_SESSION["displayName"]), Array("s","processedDateTime",date("Y-m-d H:i:s")) );
            $updateResult = SQL_Update("podatelna_svj_email_inbox",$id,$updateData);
            if ($updateResult){
                $result = Array("result"=>true,"message"=>"Odpověď byla odesláná do fronty ke zpracování");
            }else{
                $result = Array("result"=>false,"message"=>"Email se nepodařilo zpracovat");
            }
        }else{
            $result = Array("result"=>false,"message"=>"Odpověd na email se nepodařilo zpracovat (".$insertResult->error.")");
        }
        echo json_encode($result); 
    break;

    case "podatelnasvj_invoiceDraftReturn":
        $reason = $_POST["reason"];
        $att = PodatelnaSvjGetEmailAttachmentByInvoiceId($id);
        $error = "";
        if ($att){
            // Upravime prilohu, nastavime duvod a priznak vraceno
            $updateData = Array(
                Array("i","state",      50),
                Array("s","note",       $_SESSION["displayName"].": ".$reason),
                Array("s","processedDateTime",date("Y-m-d H:i:s"))
            );
            $sqlResult = SQL_Update("podatelna_svj_email_attachment",$att["id"],$updateData);

            // Aktualizace faktury
            $updateData = Array(
                Array("i","draftComplete",      0),
                Array("s","lastUpdate",date("Y-m-d H:i:s"))
            );
            $sqlResult = SQL_Update("podatelna_svj_invoice",$id,$updateData);
        }else{
            $error = "Nepodařilo se získat info o příloze";
        }

        if ($error ==""){
            $result = Array("result"=>true,"message"=>"Faktura byla vrácena na podatelnu");
        }else{
            $result = Array("result"=>false,"message"=>"Fakturu se nepodařilo vrátit");
        }
        echo json_encode($result); 
        die();
    break;

    case "podatelnasvj_edit_invoice_header":
        $invoice_id = $_POST["id"];
        $formError = Array();
        $required = Array(
            "vendorId"=>"\d+",
            "typId"=>"\d+",
            "variableSymbol"=>"\d+",
            "invoiceDate"=>"\d{2}.\d{2}.\d{4}",
            "dueDate"=>"\d{2}.\d{2}.\d{4}",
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
        $bankAcc = checkBackAccountNumberByParts($_POST["bankAccountPrefix"],$_POST["bankAccountNumber"],$_POST["bankAccountCode"]);
        if ($bankAcc["result"]==false){
            $formError["bankAccountNumber"] = $bankAcc["message"];
        }
        if (empty($formError)){
            $updateData = Array(
                Array("i","vendorId",   $_POST["vendorId"]),
                Array("i","typId",   $_POST["typId"]),
                Array("i","variableSymbol",   $_POST["variableSymbol"]),
                Array("s","invoiceDate",    DateTime::createFromFormat('d.m.Y', $_POST["invoiceDate"])->format("Y-m-d")),
                Array("s","dueDate",        DateTime::createFromFormat('d.m.Y', $_POST["dueDate"])->format("Y-m-d")),
                Array("s","bankAccountPrefix",     $_POST["bankAccountPrefix"] == "0" ? "" : $_POST["bankAccountPrefix"]),
                Array("s","bankAccountNumber",    $_POST["bankAccountNumber"]),
                Array("s","bankAccountCode",    $_POST["bankAccountCode"]),
                Array("s","invoiceText",    $_POST["invoiceText"])
            );
            $sqlResult = SQL_Update("podatelna_svj_invoice",$invoice_id,$updateData);
            if ($sqlResult->error==""){
            
                if ($_POST["type"]=="save&return"){
                    PodatelnaSvjAddInvoiceNote($_POST["id"],"Faktura byla opravena a vrácena správci","emerald", 0,0);
                    $data = Array(Array("i","state",15));
                    $sqlResult = SQL_Update("podatelna_svj_invoice",$id,$data);
                    if ($sqlResult->error!=""){
                        die(json_encode(Array("result"=>false,"message"=>"Nepodařilo se aktualizovat fakturu")));    
                    }else{
                        die(json_encode(Array("result"=>true,"message"=>"Faktura byla aktualizována a vrácena správci")));    
                    }
                }else{
                    die(json_encode(Array("result"=>true,"message"=>"Faktura byla aktualizovana")));   
                }
                
            }else{
                die(json_encode(Array("result"=>false,"message"=>$sqlResult->error)));   
            }
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Field Error","formError"=>$formError)));   
        }
        die();


    break;

    case "podatelnasvj_save_header":
        $attId = @$_POST["attId"];
        $mode = $_POST["mode"];
        $invoice_id = IsSet($_POST["id"]) ? $_POST["id"] : false;
        $dataSource = "POST";   // flag pro formular
        $formError = Array();
        $error =false;

        $required = Array(
            "subject_id"=>"\d+",
            "vendorId"=>"\d+",
            "druh_id"=>"\d+",
            "typId"=>"\d+",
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
        $bankAcc = checkBackAccountNumberByParts($_POST["bankAccountPrefix"],$_POST["bankAccountNumber"],$_POST["bankAccountCode"]);
        if ($bankAcc["result"]==false){
            $formError["bankAccountNumber"] = $bankAcc["message"];
        }

        // Kontrola jestli existuje PPM schvalovatel pro objekt
        if (PodatelnaSvjGetInvoiceApproverBySubjectId($_POST["subject_id"]) == false){
            $formError["approver"] = "Chyba nastavení objektu. Chybí schvalovatel faktur";
        }
        if (count($formError)==0){
            $subject = PodatelnaSvjGetSubject($_POST["subject_id"]);
            $approver = user_getUserById($subject["invoice_approver"]);
            $sqlData = Array(
                Array("i","subject_id",      $_POST["subject_id"]),
                Array("s","vendorId",       $_POST["vendorId"]),
                Array("i","druh_id",         $_POST["druh_id"]),
                Array("i","typId",          $_POST["typId"]),
                Array("s","approverName",   $approver["displayName"]),
                Array("i","approver",       $subject["invoice_approver"]),
                Array("i","approve_limit",  $subject["invoice_approve_limit"]),
                Array("i","variableSymbol", $_POST["variableSymbol"]),
                Array("i","fiscalYear",     $_POST["fiscalYear"]),
                Array("i","invoiceConfirmation",     $_POST["invoiceConfirmation"]),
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

            if (array_key_exists("approverConfirmation",$_POST)){
                array_push($sqlData,Array("i","approverConfirmation",$_POST["approverConfirmation"]));
            }
            if (array_key_exists("approverConfirmationText",$_POST)){
                array_push($sqlData,Array("s","approverConfirmationText",$_POST["approverConfirmationText"]));
            }

            

            if ($invoice_id){
                // 1. Get current invoice - compare Subject - if different, generate new DraftId
                $currentInvoice = PodatelnaSvjGetInvoiceBasicById($invoice_id);
                SQL_Transaction_Start();
                if (($currentInvoice["subject_id"] != $_POST["subject_id"]) || ($currentInvoice["druh_id"] != $_POST["druh_id"]) || ($currentInvoice["fiscalYear"] != $_POST["fiscalYear"])){
                    $lastIndex = PodatelnaSvjGetAvailableDraftId($_POST["subject_id"],$_POST["fiscalYear"]);
                    $draftId = $_POST["subject_id"]."-".substr($_POST["fiscalYear"],-2)."-".str_pad($lastIndex,4,"0",STR_PAD_LEFT);
                    array_push($sqlData,Array("s","draftId",$draftId));
                    $newIndex = true;
                }else{
                    $newIndex = false;
                }

                // 2. Update data
                $sqlResult = SQL_Update("podatelna_svj_invoice",$invoice_id,$sqlData);
                if ($sqlResult->errno == 0){
                    PodatelnaSvjAddBankAccountAfterInvoice($invoice_id);
                    if($newIndex){
                        if(PodatelnaSvjUpdateAvailableDraftId($_POST["subject_id"],$_POST["fiscalYear"],$lastIndex)){
                            SQL_Transaction_Commit();
                        }else{
                            SQL_Transaction_Rollback();        
                            $error = "DraftId";
                        }
                    }else{
                        SQL_Transaction_Commit();
                    }
                }else{
                    SQL_Transaction_Rollback();        
                    if ($sqlResult->errno == 1062){
                        $duplicity = PodatelnaSvjGetInvoiceDuplcityByKeys($_POST["vendorId"],$_POST["variableSymbol"],DateTime::createFromFormat('d.m.Y', $_POST["invoiceDate"])->format("Y-m-d"),DateTime::createFromFormat('d.m.Y', $_POST["dueDate"])->format("Y-m-d"),$_POST["druh_id"]);
                        if ($duplicity["faktura_id"]==""){
                            $error = "Konflikt s návrhem faktury <strong>".$duplicity["draftId"]."</strong>";
                        }else{
                            $error = "Duplicita faktury <a href='#' onClick='invoicePreview(".$duplicity["id"].")'>".$duplicity["faktura_id"]."</a>";
                        }
                    }
                }

            }else{
                SQL_Transaction_Start();
                $lastIndex = PodatelnaSvjGetAvailableDraftId($_POST["subject_id"],$_POST["fiscalYear"]);
                $draftId = $_POST["subject_id"]."-".substr($_POST["fiscalYear"],-2)."-".str_pad($lastIndex,4,"0",STR_PAD_LEFT);
                array_push($sqlData,Array("s","draftId",$draftId));
                $insertResult = SQL_Insert("podatelna_svj_invoice",$sqlData); //ignore duplicities

                
                if($insertResult->insert_id>0){
                    $invoice_id = $insertResult->insert_id; // Ulozime InvoiceId pro rozpocet;
                   
                    $updateResult = PodatelnaSvjUpdateAvailableDraftId($_POST["subject_id"],$_POST["fiscalYear"],$lastIndex);
                    if ($updateResult){
                        $sqlData = Array( Array("i","invoiceId", $invoice_id), Array("s","processedBy",$_SESSION["displayName"]), Array("s","processedDateTime",date("Y-m-d H:i:s")) );
                        $updateResult1 = SQL_Update("podatelna_svj_email_attachment",$attId,$sqlData);
                        if ($updateResult1){
                            //ulozit hlavni prilohu
                            $query = "INSERT INTO podatelna_svj_invoice_attachment (attachment_id,email_id,invoice_id,isPrimary,file,name,contentType) Select id as 'attachment_id',emailId as 'email_id', '".$invoice_id."' as 'invoice_id',1 as 'isPrimary',file,name,contentType FROM podatelna_svj_email_attachment WHERE id=".$attId;
                            $result = SQL_UpdateByQuery($query);
                            if ($result){
                                SQL_Transaction_Commit();
                                //PodatelnaSvjAddBankAccountAfterInvoice($invoice_id);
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
                        $duplicity = PodatelnaSvjGetInvoiceDuplcityByKeys($_POST["vendorId"],$_POST["variableSymbol"],DateTime::createFromFormat('d.m.Y', $_POST["invoiceDate"])->format("Y-m-d"),DateTime::createFromFormat('d.m.Y', $_POST["dueDate"])->format("Y-m-d"),$_POST["druh_id"]);
                        if ($duplicity["faktura_id"]==""){
                            $error = "Konflikt s návrhem faktury <strong>".$duplicity["draftId"]."</strong>";
                        }else{
                            $error = "Duplicita faktury <a href='#' onClick='invoicePreview(".$duplicity["id"].")'>".$duplicity["faktura_id"]."</a>";
                        }
                       // $error = "Invoice -> ". $insertResult->error;
                }
            }

            // Invoice has been created / updated
         
           
        }else{
            $error = "Vstupní údaje nejsou v pořádku";
        }

        if ($error !== false){
            $data = $_POST;
            include("view/form_invoice_header.php");
        }else{
            include("view/form_invoice_finance.php");
        }
        die();
    break;

    case "podatelnasvj_edit_invoice_finance":
        $id = $_POST["id"];
        $polozky = Array();
        $validate = Array(
            "polozka"=>"\d+",
            "castka"=>"((-)?(\d+[ ])?(\d+[ ])?\d+[.]\d+)",
            "dueDate"=>"\d{2}.\d{2}.\d{4}"
        );
        $invoice            = PodatelnaSvjGetInvoiceBasicById($id);

        if (!preg_match('/^((-)?(\d+[ ])?(\d+[ ])?\d+[.]\d+)$/', $_POST["totalAmount"], $result))
            die(json_encode(Array("result"=>false,"message"=>"Nesprávny formát celkové částky '".$_POST["totalAmount"]."' ")));    
            
        if (IsSet($_POST["polozka"]) && count($_POST["polozka"])>0){
            foreach ($_POST["row"] as $k=>$v){
                array_push($polozky,Array("prescript_id"=>@$_POST["polozka"][$k],"castka"=>@$_POST["castka"][$k],"dueDate"=>@$_POST["dueDate"][$k]));
                if(array_key_exists($k,$_POST["polozka"])){
                    if (!preg_match('/^'.$validate["polozka"].'$/', $_POST["polozka"][$k], $result))
                        die(json_encode(Array("result"=>false,"message"=>"Hodnota položky '".$_POST["polozka"][$k]."' nesplnuje pravidlo ".$validate["polozka"])));   
                    
                    if (!preg_match('/^'.$validate["castka"].'$/', $_POST["castka"][$k], $result))
                        die(json_encode(Array("result"=>false,"message"=>"Nesprávny formát částky '".$_POST["castka"][$k]."' | pravidlo: ".$validate["polozka"])));    
                    
                    if ($_POST["dueDate"][$k]!=""){
                        if (!preg_match('/^'.$validate["dueDate"].'$/', $_POST["dueDate"][$k], $result))
                            die(json_encode(Array("result"=>false,"message"=>"Špatný format datumu '".$_POST["dueDate"][$k]."' | pravidlo: ".$validate["dueDate"])));    
                    }
                }else{
                     die(json_encode(Array("result"=>false,"message"=>"Položka".$k." nemá hodnotu")));    
                }
            }
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Chybí položky faktur")));    
        }

        // Aktualizuj celkovou castku faktury
        $data = Array(Array("d","totalAmount", preg_replace('/\s+/','',$_POST["totalAmount"])));
        $sqlResult = SQL_Update("podatelna_svj_invoice",$id,$data);
        if ($sqlResult->error!=""){
            die(json_encode(Array("result"=>false,"message"=>"Nepodařilo se aktualizovat celkovou částku faktury")));    
        }


        // Prochazej odeslane polozky, vloz nebo aktualizuj
        foreach ($_POST["row"] as $k=>$v){
            $castka =preg_replace('/\s+/','',$_POST["castka"][$k]);
            $data = Array();
            $data = Array(
                Array("i","invoice_id",   $_POST["id"]),
                Array("i","prescript_id", $_POST["polozka"][$k]),
                Array("s","castka",       preg_replace('/\s+/','',$castka))
            );
            if ($_POST["dueDate"][$k]!=""){
                array_push($data,Array("s","dueDate",DateTime::createFromFormat('d.m.Y', $_POST["dueDate"][$k])->format("Y-m-d")));
            }
            //Insert nebo Update
            if ($_POST["rowIndex"][$k]==""){
                $sqlResult = SQL_Insert("podatelna_svj_invoice_rozpocet",$data);
            }else{
                $sqlResult = SQL_Update("podatelna_svj_invoice_rozpocet",$_POST["rowIndex"][$k],$data);
            }
            $error = $sqlResult->error;
        }
        if ($error==""){
            if ($_POST["type"]=="save&return"){
                PodatelnaSvjAddInvoiceNote($_POST["id"],"Faktura byla opravena a vrácena správci","emerald", 0,0);
                $data = Array(Array("i","state",15));
                $sqlResult = SQL_Update("podatelna_svj_invoice",$id,$data);
                if ($sqlResult->error!=""){
                    die(json_encode(Array("result"=>false,"message"=>"Nepodařilo se aktualizovat fakturu")));    
                }else{
                    die(json_encode(Array("result"=>true,"message"=>"Faktura byla aktualizována a vrácena správci")));    
                }
            }
            die(json_encode(Array("result"=>true,"message"=>"Rozúčtování faktury bylo aktualizováno")));   
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Chyba ".$error)));
        }

       


    break;
    case "podatelnasvj_save_finance":
        $invoice_id = $_POST["invoice_id"];
        $mode = $_POST["mode"];
        $dataSource = "POST";   // flag pro formular
        $formError = Array();
        $data = Array();
        $polozky = Array();
        $error = false;
        $validate = Array(
            "polozka"=>"\d+",
            "castka"=>"((-)?(\d+[ ])?(\d+[ ])?\d+[.]\d+)",
            "dueDate"=>"\d{2}.\d{2}.\d{4}"
        );
        $invoice            = PodatelnaSvjGetInvoiceBasicById($invoice_id);
        $invoiceMatchItems  = PodatelnaSvjGetInvoiceRozpocetMatchItems($invoice["subject_id"]);

        // Preskocit Rozucotvani pro Podatelnu
        if (IsSet($_POST["skip"]) && $_POST["skip"]==1){
            include("view/form_invoice_attachment.php");
            die();
        }
        if (IsSet($_POST["polozka"]) && count($_POST["polozka"])>0){
            foreach ($_POST["row"] as $k=>$v){
                array_push($polozky,Array("prescript_id"=>@$_POST["polozka"][$k],"castka"=>@$_POST["castka"][$k],"dueDate"=>@$_POST["dueDate"][$k]));
                if(array_key_exists($k,$_POST["polozka"])){
                    if (!preg_match('/^'.$validate["polozka"].'$/', $_POST["polozka"][$k], $result))
                        array_push($formError,Array("polozka".$k=>"Value '".$_POST["polozka"][$k]."' doesnt meet rule ".$validate["polozka"]));    
                    
                    if (!preg_match('/^'.$validate["castka"].'$/', $_POST["castka"][$k], $result))
                        array_push($formError,Array("castka".$k=>"Value '".$_POST["castka"][$k]."' doesnt meet rule ".$validate["polozka"]));    
                    
                    if ($_POST["dueDate"][$k]!=""){
                        if (!preg_match('/^'.$validate["dueDate"].'$/', $_POST["dueDate"][$k], $result))
                            array_push($formError,Array("dueDate".$k=>"Value '".$_POST["dueDate"][$k]."' doesnt meet rule ".$validate["dueDate"]));    
                    }
                }else{
                    array_push($formError,Array("polozka".$k=>"Polozka".$k." has no value"));    
                }
            }
        }else{
            array_push($formError,Array("polozka"=>"No items"));    
        }
     
        if (count($formError)==0){
            $celkem = $castka = 0;
            foreach ($_POST["row"] as $k=>$v){
                $castka =preg_replace('/\s+/','',$_POST["castka"][$k]);
                $celkem +=$castka;
                $data = Array();
                $data = Array(
                    Array("i","invoice_id",   $_POST["invoice_id"]),
                    Array("i","prescript_id", $_POST["polozka"][$k]),
                    Array("s","castka",       preg_replace('/\s+/','',$castka))
                );
                if ($_POST["dueDate"][$k]!=""){
                    array_push($data,Array("s","dueDate",DateTime::createFromFormat('d.m.Y', $_POST["dueDate"][$k])->format("Y-m-d")));
                }
                // Pokud existuje popis Polozky, aktualizuj prirazeni k polozce rozpoctu
                if (@$_POST["invoiceText"][$k]!=""){
                    $polozkaUpdate = Array(
                        Array("i","subject_id",   $invoice["subject_id"]),
                        Array("i","prescript_id", $_POST["polozka"][$k]),
                        Array("s","invoiceText", $_POST["invoiceText"][$k])
                    );
                    $sqlResult = SQL_Insert("podatelna_svj_invoice_rozpocet_ppm_match",$polozkaUpdate,$polozkaUpdate); // ignore duplicities = insert same data
                }

                //Insert
                if ($_POST["rowIndex"][$k]==""){
                    $sqlResult = SQL_Insert("podatelna_svj_invoice_rozpocet",$data);
                }else{
                    $sqlResult = SQL_Update("podatelna_svj_invoice_rozpocet",$_POST["rowIndex"][$k],$data);
                }
                if(!$sqlResult){
                    $error = true;
                }
            }
            // Aktualizujeme celkovou castku Zalohove faktury
            $faktura = PodatelnaSvjGetInvoiceBasicById($invoice_id);

            // Pokud je zalohova faktura
            if ($faktura["druh_id"]==1){
                $data = Array(Array("d","totalAmount", $celkem));
                $sqlResult = SQL_Update("podatelna_svj_invoice",$invoice_id,$data);
            }
        }else{
            $error = true;
        }
        if ($error == true){
            include("view/form_invoice_finance.php");
            die();
        }else{
            //Next step
            include("view/form_invoice_attachment.php");
            die();
        }
    break;

    case "podatelnasvj_save_attachment":
        $invoice_id = $_POST["invoice_id"];
        $mode = $_POST["mode"];
        $error = false;
        $insert = $delete = Array();
        $currentAttachments = PodatelnaSvjGetInvoiceAttachmentsIds($invoice_id);
        $emailAttachment     = PodatelnaSvjGetEmailAttachmentByInvoiceId($invoice_id);
        
        if (array_key_exists("attachment",$_POST)){
            foreach($_POST["attachment"] as $id=>$value){
                if ($value == 1){
                    if(!in_array($id,$currentAttachments)){
                        $insert[] = $id;
                    }
                }else{
                    $delete[] = $id;
                }
            }
        }
        // Perform Delete
        if(count($delete)>0){
            $query = "Delete FROM podatelna_svj_invoice_attachment WHERE invoice_id=".$invoice_id." AND attachment_id IN(".join(",",$delete).")";
            $result = SQL_UpdateByQuery($query);
        }
        // Perform Insert
        if(count($insert)>0){
            $query = "INSERT INTO podatelna_svj_invoice_attachment (attachment_id,invoice_id,email_id,file,name,contentType) Select id as 'attachment_id', '".$invoice_id."' as 'invoice_id', emailId as 'email_id', file,name,contentType FROM podatelna_svj_email_attachment WHERE id IN(".join(",",$insert).")";
            $result = SQL_UpdateByQuery($query);
        }


        // Update Attachment as Completed
        $data       = Array( Array("i","state",   99));
        $sqlResult  = SQL_Update("podatelna_svj_email_attachment",$emailAttachment["id"],$data);
        // Update Invoice as draftCompleted
        $data       = Array(Array("i","draftComplete",1),Array("s","lastUpdate",date("Y-m-d H:i:s")));
        $sqlResult  = SQL_Update("podatelna_svj_invoice",$invoice_id,$data);

        if ($sqlResult){
            if ($mode == "verify"){
                include("view/form_invoice_finish.php");
            }else{
                include("view/form_invoice_overview.php");
            }
            
        }else{
            include("view/form_invoice_attachment.php");
        }
    break;

    case "podatelnasvj_updateInvoiceAttachment":
        $state = $_POST["state"]==0 ? 0 : 1;
        $invoice_id = intval($_POST["invoice_id"]);
        if ($invoice_id>0){


            if($state == 1){
                $query = "INSERT INTO podatelna_svj_invoice_attachment (attachment_id,invoice_id,email_id,file,name,contentType) Select id as 'attachment_id', '".$invoice_id."' as 'invoice_id', emailId as 'email_id', file,name,contentType FROM podatelna_svj_email_attachment WHERE id=".$id;
                $result = SQL_UpdateByQuery($query);
                if ($result->error==""){
                    echo json_encode(Array("result"=>true,"message"=>"Příloha přidána"));   
                }else{
                    echo json_encode(Array("result"=>false,"message"=>"Přílohu se nepodařilo přidat ".$result->error));   
                }
            }else{
                $query = "Delete FROM podatelna_svj_invoice_attachment WHERE invoice_id=".$invoice_id." AND attachment_id =".$id;
                $result = SQL_UpdateByQuery($query);
                if ($result->error==""){
                    echo json_encode(Array("result"=>true,"message"=>"Příloha odebrána"));   
                }else{
                    echo json_encode(Array("result"=>false,"message"=>"Přílohu se nepodařilo odebrat"));   
                }
            }
        }

    break;

    // Schvaleno spravcem
    case "podatelnasvj_save_draft_final":
        $invoice_id = $_POST["invoice_id"];
        $decision = $_POST["decision"];
        $mode = $_POST["mode"];
        $result = Array("result"=>true,"message"=>"");
        $errorMessage = "";
        $insert = $delete = Array();

        // Get Invoice 
        $invoice = PodatelnaSvjGetInvoiceFullById($invoice_id);
        // Get Subject 
        $subject = PodatelnaSvjGetSubject($invoice["subject_id"]);

        $lastIndex = PodatelnaSvjGetAvailableInvoiceId($invoice);
        $faktura_id = $subject["internal_id"]."-".substr($invoice["fiscalYear"],-2)."-".substr($invoice["druh_id"],-2)."-".str_pad($lastIndex,3,"0",STR_PAD_LEFT);

        If ($invoice["state"]!="10" || $invoice["faktura_id"]!=""){
            return json_encode(Array("result"=>false,"message"=>"Faktura již není ve stavu Návrh Faktury"));   
        }

        SQL_Transaction_Start();
        //Aktualizovat Fakturu - preradit do KnihyFaktur + Mark Draft as Completed
        $data = Array( 
                    Array("s","faktura_id",   $faktura_id),
                    Array("s","draftProcessedBy",   $_SESSION["displayName"]),
                    Array("s","draftProcessedDateTime",   date("Y-m-d H:i:s")),
                    Array("s","lastUpdate",date("Y-m-d H:i:s"))
                );
        $sqlResult  = SQL_Update("podatelna_svj_invoice",$invoice_id,$data);
        if ($sqlResult){
            $sqlResult = PodatelnaSvjUpdateAvailableFakturaId($invoice["subject_id"],$invoice["fiscalYear"],$invoice["druh_id"],$lastIndex);
            if ($sqlResult){
                PodatelnaSvjAddInvoiceNote($invoice_id,"Email s fakturou doručen :".$invoice["emailReceivedDateTime"], "dark",1,1);
                PodatelnaSvjAddInvoiceNote($invoice_id,"Vytvořena faktura ".$faktura_id,"green",1,1);
                SQL_Transaction_Commit();
            }else{
                SQL_Transaction_Rollback();
                $result["result"]  = false;
                $result["message"] = "lastIndex error";    
            }
        }else{
            SQL_Transaction_Rollback();
            $result["result"] = false;
            $result["message"]= "FakturaID_Update";
        }
        
        // Faktura vytvorena - Odesleme ucetni nebo vyboru
        if ($result["result"] == true){
             SQL_Transaction_Start();  
             // Pridame poznamku - schvaleno spravcem
             PodatelnaSvjAddInvoiceNote($invoice_id,"Faktura schválena správcem","green",1,0);

             // Odesleme ucetni
            if ($decision == "ucetni"){
                PodatelnaSvjAddInvoiceNote($invoice_id,"Nevyžaduje se schválení výborem SVJ","dark",1,1);
                PodatelnaSvjAddInvoiceNote($invoice_id,"Změna stavu: Čeká na odeslání do účetnictví","orange",1,1);
                $data       = Array( Array("i","state",  40 ), Array("s","lastUpdate",date("Y-m-d H:i:s")), Array("s","invoiceApprovedDateTime",date("Y-m-d H:i:s")) ); // ceka na odeslani do ucetnictvi
                $sqlResult  = SQL_Update("podatelna_svj_invoice",$invoice_id,$data);
                $result["result"] = $sqlResult->error =="" ? true :false; //pro SQL transakci
                $result["message"]= $sqlResult->error;
            }else{
                $invoice = PodatelnaSvjGetInvoiceBasicById($invoice_id);
                $result = PodatelnaSvjInvoiceCreateApprovalProcess($invoice,$subject);
            }
            if ($result["result"] == false){
                SQL_Transaction_Rollback();
            }else{
                SQL_Transaction_Commit();
                // Vytvorime PDF s potvrzenim 
                if ($invoice["approverConfirmation"]==1){
                    PodatelnaSvjInvoiceSaveConfirmation($invoice_id);
                }
            }
        }
        echo json_encode(Array("result"=>$result["result"],"message"=>$result["message"]));   
        die();
    break;
    case "podatelnasvj_invoice_createVyborApproval":
        $invoice = PodatelnaSvjGetInvoiceBasicById($id);
        $subject = PodatelnaSvjGetSubject($invoice["subject_id"]);
        $result = PodatelnaSvjInvoiceCreateApprovalProcess($invoice,$subject);
        if ($result==true){
            $result = Array("result"=>true,"message"=>"Faktura byla odeslána výboru");
        }else{
            $result = Array("result"=>false,"message"=>"Fakturu se nepodařilo zpracovat: ".$sqlResult->error);    
        }
        echo json_encode($result);   
        die();
    break;
    case "podatelnasvj_invoice_sendtoAccounting":
        PodatelnaSvjAddInvoiceNote($id,"Faktura schválena správcem","green",1,0);
        PodatelnaSvjAddInvoiceNote($id,"Nevyžaduje se schválení výborem SVJ","dark",1,1);
        PodatelnaSvjAddInvoiceNote($id,"Změna stavu: Čeká na odeslání do účetnictví","orange",1,1);
        $data       = Array( Array("i","state",  40 ), Array("s","invoiceApprovedDateTime",date("Y-m-d H:i:s")) , Array("s","lastUpdate",date("Y-m-d H:i:s"))); // ceka na odeslani do ucetnictvi
        $sqlResult  = SQL_Update("podatelna_svj_invoice",$id,$data);
        if ($sqlResult->error==""){
            $result = Array("result"=>true,"message"=>"Faktura byla odeslána do účetnictví");
        }else{
            $result = Array("result"=>false,"message"=>"Fakturu se nepodařilo zpracovat: ".$sqlResult->error);    
        }
        echo json_encode($result);   
        die();
    break;


    case "newsupplier":
        $response = supplier_AddSupplier($_POST["ic"],$_POST["c"]);
        echo json_encode(Array("result"=>$response["result"],"message"=>$response["message"]));   
    break;

    case "podatelnasvj_cancelApprovalProcess":
        $invoice = PodatelnaSvjGetInvoiceFullById($id);
        if ($invoice){
            if ($invoice["allowApprovalReset"]==1){
                $data       = Array(Array("i","approve_id", null ), Array("i","state", 15 ), Array("s","lastUpdate",date("Y-m-d H:i:s")));
                $sqlResult  = SQL_Update("podatelna_svj_invoice",$id,$data);

                if ($sqlResult->error==""){
                    $result = Array("result"=>true,"message"=>"Faktura byla vrácena správci");
                    PodatelnaSvjAddInvoiceNote($id,"Změna stavu: Faktura byla vrácena správci","orange",1,0);
                }else{
                    $result = Array("result"=>false,"message"=>"Chyba zpracování: ".$sqlResult->error);    
                }
            }else{
                $result = Array("result"=>false,"message"=>"Již nelze zrušit schvalovací kolečko");
            }
        }else{
            $result = Array("result"=>false,"message"=>"Chyba vstupních dat");
        }
        echo json_encode($result);
    break;

    case "podatelnasvj_resetApprovalProcess":
        $invoice = PodatelnaSvjGetInvoiceFullById($id);
        if ($invoice){
            if ($invoice["allowApprovalReset"]==1){
                $invoice = PodatelnaSvjGetInvoiceBasicById($id);
                $subject = PodatelnaSvjGetSubject($invoice["subject_id"]);
                PodatelnaSvjAddInvoiceNote($invoice["id"],"Žádost o reset schvalovacího kolečka","orange",0,0);

                $response = PodatelnaSvjInvoiceCreateApprovalProcess($invoice,$subject);
                $result = Array("result"=>$response["result"],"message"=>$response["message"]);
                
            }else{
                $result = Array("result"=>false,"message"=>"Již nelze resetovat schvalovací kolečko");
            }
        }else{
            $result = Array("result"=>false,"message"=>"Chyba vstupních dat");
        }
        echo json_encode($result);
    break;
    case "podatelnasvj_attachmentExtractFiles":
        $files = $_POST["archiveFile"];
        $attachment = PodatelnaSvjGetEmailAttachmentById($id);
        $error = "";
        if (is_array($files) && sizeof($files)>0){
            $z = new ZipArchive(); 
            if ($z){
                $file = $podatelnaSvj["attPath"]."/".$attachment["file"];
                $z->open($file);
                if($z->numFiles > 0){
                    $selected = Array();
                    for( $i = 0; $i < $z->numFiles; $i++ ){ 
                        $f = $z->statIndex($i); 
                        if (in_array($f["index"], $files)){
                            array_push($selected,$f);
                            $z->extractTo($podatelnaSvj["attPath"]."/",$f["name"]);
                            if(file_exists($podatelnaSvj["attPath"]."/".$f["name"])){
                                $attHashId = GenerateAttachmentID("podatelna_svj_email_attachment");
                                if(rename($podatelnaSvj["attPath"]."/".$f["name"],$podatelnaSvj["attPath"]."/".$attHashId)){
                                    $mime = mime_content_type($podatelnaSvj["attPath"]."/".$attHashId);
                                    $insertData = Array(
                                        Array("s","file",$attHashId),
                                        Array("i","emailId",$attachment["emailId"]),
                                        Array("i","parentAttachement",$id),
                                        Array("s","name",$f["name"]),
                                        Array("s","contentType",$mime)
                                    );
                                    $insertResult = SQL_Insert("podatelna_svj_email_attachment",$insertData);
                                    $error .= $insertResult->error;
                                }else{
                                    $result = Array("result"=>false,"message"=>"Unable to rename file","data"=>null);     
                                }
                            }else{
                                $result = Array("result"=>false,"message"=>"Unable to extract file","data"=>null);     
                            }
                        }
                        if ($error == ""){
                            $updateData = Array(
                                Array("i","state",97), // rozbaleno
                                Array("i","type",98)
                            );
                            $sqlResult  = SQL_Update("podatelna_svj_email_attachment",$id,$updateData);
                        }
                        $result = Array("result"=>true,"message"=>"Archiv rozbalen","data"=>$selected);    
                        
                    }
                   
                }else{
                    $result = Array("result"=>false,"message"=>"Nebyl nalezen soubor archivu","data"=>null);    
                }
            }else{
                $result = Array("result"=>false,"message"=>"Nepovedlo se vytvořit instanci ZIP","data"=>null);
            }   
        }else{
            $result = Array("result"=>false,"message"=>"Chyba vstupních dat");
        }
        echo json_encode($result);
    break;
    case "podatelnasvj_invoiceAddNote":
        $invoice = PodatelnaSvjGetInvoiceFullById($id);
        if($invoice){
            $response   = PodatelnaSvjAddInvoiceNote($id,$_POST["note"],"dark",($_POST["showVybor"]== 1 ? 1 : 0),0);
            $result     = ($response->error=="") ? Array("result"=>true,"message"=>"Poznámka byla přídána") : Array("result"=>false,"message"=>"Poznámku se nepodařilo přidat");
        }else{
            $result = Array("result"=>false,"message"=>"Chyba vstupních dat");
        }
        echo json_encode($result);
        die(); 
    break;
    case "podatelnasvj_returnRequest":
        $invoice = PodatelnaSvjGetInvoiceFullById($id);
        $reason  = $_POST["reason"];
        $type    = $_POST["type"];
        $invoice = PodatelnaSvjGetInvoiceBasicById($id);
        if ($invoice){
            switch($type){
                case "storno":
                    PodatelnaSvjAddInvoiceNote($id,"Žádost o storno faktury: ".$reason,"crimson",0,0);
                    $updateData = Array(
                        Array("i","approve_id"  , null ), 
                        Array("i","state"       , 36 ), 
                        Array("s","lastUpdate"  ,date("Y-m-d H:i:s")),
                        Array("s","stornoReason",$reason),
                    );
                    $response = SQL_Update("podatelna_svj_invoice",$id,$updateData);
                    $result = ($response->error=="") ? Array("result"=>true,"message"=>"Žádost o storno byla přijata") : Array("result"=>false,"message"=>"Žádost se nepodařilo zpracovat");
                break;
                case "repair":
                    PodatelnaSvjAddInvoiceNote($id,"Žádost o opravu faktury: ".$reason,"red",0,0);
                    $updateData = Array(
                        Array("i","approve_id"  , null ), 
                        Array("i","state"       , 13 ), 
                        Array("s","lastUpdate"  ,date("Y-m-d H:i:s"))
                    );
                    $response = SQL_Update("podatelna_svj_invoice",$id,$updateData);
                    $result = ($response->error=="") ? Array("result"=>true,"message"=>"Žádost o opravu byla přijata") : Array("result"=>false,"message"=>"Žádost se nepodařilo zpracovat");

                break;
                default:
                    $result = Array("result"=>false,"message"=>"Chyba vstupních dat | type");
            }
        }else{
            $result = Array("result"=>false,"message"=>"Chyba vstupních dat | Invoice");
        }
        echo json_encode($result);
        die();
    break;
    case "podatelnasvj_stornoConfirm":
        $data       = Array(Array("i","approve_id", null ), Array("i","state", 99 ), Array("s","lastUpdate",date("Y-m-d H:i:s")));
        $sqlResult  = SQL_Update("podatelna_svj_invoice",$id,$data);
        if ($sqlResult->error==""){
            $result = Array("result"=>true,"message"=>"Faktura byla stornována");
            PodatelnaSvjAddInvoiceNote($id,"Faktura byla stornována","crimson",1,0);
        }else{
            $result = Array("result"=>false,"message"=>"Chyba zpracování: ".$sqlResult->error);    
        }
        echo json_encode($result);

    break;
    case "podatelnasvj_returnToSpravce":
        $data       = Array(Array("i","approve_id", null ), Array("i","state", 15 ), Array("s","lastUpdate",date("Y-m-d H:i:s")));
        $sqlResult  = SQL_Update("podatelna_svj_invoice",$id,$data);
        if ($sqlResult->error==""){
            $result = Array("result"=>true,"message"=>"Faktura byla vrácena správci");
            PodatelnaSvjAddInvoiceNote($id,"Změna stavu: Faktura byla vrácena správci","orange",1,0);
        }else{
            $result = Array("result"=>false,"message"=>"Chyba zpracování: ".$sqlResult->error);    
        }
        echo json_encode($result);
    break;
}



// GET CALLS
switch(@$_GET["action"]){
    case "saveResolution":
        $sql = "Insert into screen values ('".$_GET["width"]."',1) ON DUPLICATE KEY UPDATE hits=hits+1";
        $result = SQL_UpdateByQuery($sql);
        $result = Array("result"=>true,"message"=>var_dump($result));
    break;
    case "podatelnasvj_remove_finance":
        if (IsSet($_GET["invoice_id"]) && IsSet($_GET["rowIndex"])){
            $sqlResult = SQL_Delete("podatelna_svj_invoice_rozpocet",$_GET["rowIndex"]);
            if($sqlResult){
                $result = Array("result"=>true,"data"=>Array("message"=>"O.K."));
            }else{
                $result = Array("result"=>false,"data"=>Array("message"=>$sqlResult->error));
            }
        }else{
            $result = Array("result"=>false,"data"=>Array("message"=>"wrong input data"));
        }
        echo json_encode($result);
    break;
    case "podatelnasvj_attReturntoEmails":
        if(IsSet($_GET["id"])){
            //check if we can move att
            $att = PodatelnaSvjGetEmailAttachmentById($_GET["id"]);
            if($att["stateAllowManual"]==1){
                if ($att["invoiceId"]!=""){
                    SQL_Delete("podatelna_svj_invoice",$att["invoiceId"],"id");
                    SQL_Delete("podatelna_svj_invoice_attachment",$att["id"],"attachment_id");
                }
                $data       = Array(Array("i","state", 10 ),
                                Array("i","type", 10 ),
                                Array("i","requestId",  NULL),
                                Array("i","invoiceId",  NULL)
                            ); 
                $sqlResult  = SQL_Update("podatelna_svj_email_attachment",$_GET["id"],$data);
                //Odstran vsechny pozadavky
                SQL_Delete("podatelna_svj_invoice_extract_request",$_GET["id"],"attachmentId");
                if ($sqlResult){
                    //Vratime zpatky stav emailu
                    $data       = Array(Array("i","state", 40 ), Array("s","processedDateTime",date("Y-m-d H:i:s"))); // vraceno
                    $sqlResult  = SQL_Update("podatelna_svj_email_inbox",$att["emailId"],$data);
                    $result = Array("result"=>true,"message"=>"Příloha byla vrácena do pošty");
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
    case "test":
        $invoice_id = 167;
        $invoice    =   PodatelnaSvjGetInvoiceFullById($invoice_id);
        $pdfresult     =   PodatelnaSvjGenerateInvoiceConfirmationPDF($invoice);
        if ($pdfresult["result"] == true){
            $insertData = Array(
                Array("i","invoice_id"          ,$invoice["id"] ), 
                Array("i","isConfirmation"      ,1 ), 
                Array("s","file"                ,$result["filename"]),
                Array("s","name"                ,"potvrzení.pdf"),
                Array("s","contentType"         ,"application/pdf"),
            );
            $response = SQL_Insert("podatelna_svj_invoice_attachment",$insertData);
            $result = ($response->error=="") ? Array("result"=>true,"message"=>"Potvrzení uloženo jako PDF") : Array("result"=>false,"message"=>"Potvrzení se nepodařilo uložit");
        } else{
            $result = Array("result"=>false,"message"=>"Nepodařilo se vytvořit PDF soubor");
        } 
        
            
    break;

    

};

?>