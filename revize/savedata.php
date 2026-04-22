<?php
session_start();

include ("config.php");


include ($config["rootPath"]."func/func.php");
include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/security.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["basePath"]."func/func_revize.php");



$action     = IsSet($_POST["action"])    ? intval($_POST["action"]) : "";
$do         = IsSet($_POST["do"])        ? intval($_POST["do"]) : "";
$id         = IsSet($_POST["id"])        ? intval($_POST["id"]) : 0;

switch (@$_POST["action"]){
    case "user_settings_toggleGlobal":
      $globalRole = securitGetGlobalRole();
      $_SESSION["role"] = ($globalRole && IsSet($_SESSION["role"]) && $_SESSION["role"]==$globalRole["role_id"]) ? "" : $globalRole["role_id"];
      $message = $_SESSION["role"]=="" ? "Globální role byla vypnuta" : "Globální role byla zapnuta";
      die(json_encode(Array("result"=>true,"message"=>$message)));
    break;
    case "revize_newTemplate":
        $formError = Array();
        $required = Array(
            "name"=>"(.)+",
            "type"=>"(.)+",
            "interval"=>"\d+",
            "unit"=>"(.)+",
            "renewalReminder"=>"\d+"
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
        if (empty($formError)){
            $insertData = Array(
                Array("s","name",           $_POST["name"]),
                Array("s","type",           $_POST["type"]),
                Array("i","repeat_interval",$_POST["interval"]),
                Array("s","repeat_unit",    strtoupper($_POST["unit"])),
                Array("i","renew_alarm",    $_POST["renewalReminder"] ),
            );
            $sqlResult = SQL_Insert("revize_template",$insertData);
            if ($sqlResult->error==""){
                die(json_encode(Array("result"=>true,"message"=>"Šablona byla přidána")));    
            }else{
                die(json_encode(Array("result"=>true,"message"=>"Chyba". $sqlResult->error))); 
            }
        }

    break;

    case "revize_renew_start":
        $supplier_id            = @(int)$_POST["supplier_id"];
        $supplier_contact_id    = @(int)$_POST["supplier_contact_id"];
        $supplier_contact_name  = (string)$_POST["supplier_contact_name"];
        $supplier_contact_phone = (string)$_POST["supplier_contact_phone"];
        $supplier_contact_email = (string)$_POST["supplier_contact_email"];

        $revize = RevizeGetRecord($id);

        // Nova kontaktni osoba        
        if ($supplier_contact_name!="" && $supplier_id!=""){
            $insertData = Array(
                Array("s","name",    $supplier_contact_name),
                Array("s","phone",   $supplier_contact_phone),
                Array("s","email",   $supplier_contact_email),
                Array("i","supplier_id",    $supplier_id),
            );
            $sqlResult = SQL_Insert("supplier_contact",$insertData);
            $supplier_contact_id = $sqlResult->insert_id;
        }
        
        // Vytvorime novy zaznam /draft/
        $insertData = Array(
            Array("i","subject_id",    $revize["subject_id"]),
            Array("i","relationship_id",   $revize["relationship_id"]),
            Array("i","template_id",   $revize["template_id"]),
            Array("i","isDraft",   1),
            Array("s","lastUpdate",  date("Y-m-d H:i:s") )

        );
        if ($supplier_contact_id>0){
            array_push($insertData,Array("i","supplier_contact_id",$supplier_contact_id));
        }
        if ($supplier_id>0){
            array_push($insertData,Array("i","supplier_id",$supplier_id));
        }
        if ($supplier_contact_id>0 && $supplier_id>0){
            array_push($insertData,Array("s","supplier_confirm_date",date("Y-m-d H:i:s")));
        }


        $sqlResult = SQL_Insert("revize",$insertData); 
        if ($sqlResult->error==""){
            revizeAddNote($revize["id"],"Byl spuštěn proces obnovy (ID: ".$sqlResult->insert_id.")","green");
            revizeAddNote($sqlResult->insert_id,"Zahájení procesu obnovy (Původní ID: ".$revize["id"].")","green");
            die(json_encode(Array("result"=>true,"message"=>"Proces obnovy byl spuštěn"))); 
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
        }
        


    break;

    case "revize_renew_supplier":
        $revize        = RevizeGetRecord($id);
        

        $supplier_id            = (int)$_POST["supplier_id"];
        $original_supplier      = (int)$_POST["original_supplier"];
        $supplier_contact_id    = @(int)$_POST["supplier_contact_id"];
        $supplier_contact_name  = (string)$_POST["supplier_contact_name"];
        $supplier_contact_phone = (string)$_POST["supplier_contact_phone"];
        $supplier_contact_email = (string)$_POST["supplier_contact_email"];

        if (!$supplier_id){
            die(json_encode(Array("result"=>false,"message"=>"Chyba dodavatele"))); 
        }

        if ($supplier_id == $revize["supplier_id"] && $supplier_contact_id == $revize["supplier_contact_id"]){
            die(json_encode(Array("result"=>true,"message"=>"Dodavatel zůstal nezměněn"))); 
        }

        if (!$supplier_contact_id){
            if ($supplier_contact_name==""){
                die(json_encode(Array("result"=>false,"message"=>"Chybí kontatkní osoba"))); 
            }else{
                // nemame kontakt ID ale mame novou osobu, pridame..
                $insertData = Array(
                    Array("s","name",    $supplier_contact_name),
                    Array("s","phone",   $supplier_contact_phone),
                    Array("s","email",   $supplier_contact_email),
                    Array("i","supplier_id",    $supplier_id),
                );
                $sqlResult = SQL_Insert("supplier_contact",$insertData,$insertData);
                $supplier_contact_id = $sqlResult->insert_id;
            }
        }

        $updateData = Array(
            Array("i","supplier_id",           $supplier_id),
            Array("i","supplier_contact_id",$supplier_contact_id),
            Array("s","supplier_confirm_date",date("Y-m-d H:i:s")),
            Array("s","lastUpdate",date("Y-m-d H:i:s"))

        );
        $sqlResult = SQL_Update("revize",$revize["id"],$updateData);
        if($sqlResult->error == ""){
            //Pokud byl zmenen dodavatel, resetujeme proces
            if ($supplier_id <> $original_supplier){
                $updateData = Array(
                    Array("s","order_date",null),
                    Array("s","order_confirm_date",null),
                    Array("s","realize_date",null),
                    Array("s","realize_confirm_date",null),
                    Array("s","lastUpdate",date("Y-m-d H:i:s"))
        
                );
                $sqlResult = SQL_Update("revize",$revize["id"],$updateData);
                revizeAddNote($revize["id"],"Změna dodavatele, proces obnovy byl resetován","red");    
            }
            $revize  = RevizeGetRecord($id);
            revizeAddNote($revize["id"],"Byl potvrzen dodavatel: [".$revize["supplierIC"]."] ".$revize["supplierName"],"dark");
            revizeAddNote($revize["id"],"Byl potvrzen kontakt: ".$revize["contactName"],"dark");

            die(json_encode(Array("result"=>true,"message"=>"Dodavatel a kontakt byl nastaven"))); 
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
        }


    break;

    case "revize_renew_order":
        $revize        = RevizeGetRecord($id);

        $order_date = DateTime::createFromFormat("d.m.Y", $_POST["order_date"])->format("Y-m-d");
        if ($order_date==""){
            die(json_encode(Array("result"=>false,"message"=>"Chybi datum"))); 
        }else{
            $updateData = Array(
                Array("s","order_date",$order_date),
                Array("s","order_confirm_date",date("Y-m-d H:i:s")),
                Array("s","lastUpdate",date("Y-m-d H:i:s"))
            );
            $sqlResult = SQL_Update("revize",$revize["id"],$updateData);
            if($sqlResult->error==""){
                revizeAddNote($revize["id"],"Objednávka odeslána dne ".DateTime::createFromFormat("Y-m-d", $order_date)->format("d.m.Y"),"dark");
                die(json_encode(Array("result"=>true,"message"=>"Datum objednávky byl uložen"))); 
            }else{
                die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
            }
        }
    break;

    case "revize_renew_realize":
        $revize        = RevizeGetRecord($id);

        $realize_date = DateTime::createFromFormat("d.m.Y", $_POST["realize_date"])->format("Y-m-d");
        if ($realize_date==""){
            die(json_encode(Array("result"=>false,"message"=>"Chybi datum"))); 
        }else{
            $updateData = Array(
                Array("s","realize_date",$realize_date),
                Array("s","realize_confirm_date",date("Y-m-d H:i:s")),
                Array("s","lastUpdate",date("Y-m-d H:i:s"))
            );
            $sqlResult = SQL_Update("revize",$revize["id"],$updateData);
            if($sqlResult->error==""){
               
                if ($revize["realize_date"]==""){
                     revizeAddNote($revize["id"],"Termín realizace potvrzen: ".DateTime::createFromFormat("Y-m-d", $realize_date)->format("d.m.Y"),"dark");
                    die(json_encode(Array("result"=>true,"message"=>"Termín realizace byl uložen"))); 
                }else{
                     revizeAddNote($revize["id"],"Nový termín realizace byl potvrzen: ".DateTime::createFromFormat("Y-m-d", $realize_date)->format("d.m.Y"),"dark");
                    die(json_encode(Array("result"=>true,"message"=>"Nový termin realizace byl uložen"))); 
                }
          
            }else{
                die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
            }
        }
    break;



    case "revize_zavada_add":
        $revize        = RevizeGetRecord($id);
        $failure_text      = (string)$_POST["failure_text"];
        $failure_type      = (int)$_POST["failure_type"];

        $insertData = Array(
            Array("s","failure_text",    $failure_text),
            Array("i","revize_id",       $id),
            Array("i","failure_type",    $failure_type)
        );

        $sqlResult = SQL_Insert("revize_zavada",$insertData,$insertData);
        if($sqlResult->error==""){
            revizeAddNote($revize["id"],"Nová Závada: ".$failure_text, "dark");
            die(json_encode(Array("result"=>true,"message"=>"Závada byla Přidána"))); 
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
        }
    break;

    case "revize_note":
        $revize        = RevizeGetRecord($id);
        $note_text      = (string)$_POST["note_text"];
        $sqlResult = revizeAddNote($revize["id"],$note_text,"grey",0);

        if(@$sqlResult->error==""){
            RevizeUpdateLastUpdate($revize["id"]);
            die(json_encode(Array("result"=>true,"message"=>"Poznámka byla Přidána"))); 
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
        }
    break;

    case "revize_failure_edit":
        $failure                = RevizeGetFailure($id);
        $resolution_text        = (string)$_POST["resolution_text"];
        $resolution_date        = (string)$_POST["resolution_date"];
        $resolved               = IsSet($_POST["resolved"]) ? 1:0;
        $document_id            = IsSet($_POST["document_id"]) ? $_POST["document_id"]: false;

        $updateData = Array( Array("i","resolved",    $resolved));
        
        if ($resolution_text!=""){
            array_push($updateData,Array("s","resolution_text",$resolution_text));
        }
        if ($resolution_date!=""){
            array_push($updateData,Array("s","resolved_date",DateTime::createFromFormat("d.m.Y", $resolution_date)->format("Y-m-d")));
        }
        
        if ($resolved==1 && ($resolution_date=="" || $resolution_text=="")){
            die(json_encode(Array("result"=>false,"message"=>"Zadejte text a datum"))); 
        }
        if ($resolved ==1 && $document_id==false){
            die(json_encode(Array("result"=>false,"message"=>"Pro odstranění závady musíte zvolit dokument"))); 
        }
        
      
        if (count($updateData)>1){
            $sqlResult = SQL_Update2("revize_zavada",$updateData,"revize_zavada_id",$id);
            if($sqlResult->error==""){
                // poznamka podle toho jestli odstraneno nebo jen aktualizovano
                $resolvedText = $resolved ==1 ? "ANO": "NE";
                $text = $failure["failure_text"]."<br/>Popis řešení: ".$resolution_text."<br/>Datum opravy: ".$resolution_date."<br/>Závada odstraněna: ".$resolvedText;
                revizeAddNote($failure["revize_id"],"Aktualizace závady: ".$text, "dark");
                if ($document_id){
                      $updateData = Array( Array("i","failure_id",    $id));
                      $sqlResult = SQL_Update2("revize_document",$updateData,"revize_document_id",$document_id);
                }
                die(json_encode(Array("result"=>true,"message"=>"Závada byla Aktualizována"))); 

            }else{
                die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
            }
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Chyba dat"))); 
        }
        
    break;
    
    case "revize_zavada_remove":
        $zavada = RevizeGetFailure($id);
        if ($zavada){
            $sqlResult = SQL_Delete("revize_zavada",$id,"revize_zavada_id");
            if($sqlResult->error==""){
                revizeAddNote($zavada["revize_id"],"Odstraněna Závada: ".$zavada["failure_text"], "dark");
                die(json_encode(Array("result"=>true,"message"=>"Závada byla Odstraněna"))); 
            }else{
                die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
            }
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Chyba vstupu")));  
        }
    break;
    case "revize_failure_document_remove":
        $doc = RevizeGetDocument($id);
        $failure = RevizeGetFailure($doc["failure_id"]);
        if ($failure){
            $revize = RevizeGetRecord($failure["revize_id"]);
            if (securityCheckRoleAccessForSubject(Array("spravce"),Array($revize["subject_id"]))){
                $sqlResult = SQL_Delete("revize_document",$id,"revize_document_id");
                if($sqlResult->error==""){
                    $fullpath = $config["docPath"]."/".$doc["file"];
                    unlink($fullpath);
                    revizeAddNote($revize["id"],"Odstraněn Dokument: ".$doc["displayName"], "red");
                    die(json_encode(Array("result"=>true,"message"=>"Dokument byl odstraněn"))); 
                }else{
                    die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
                }
            }else{
                die(json_encode(Array("result"=>false,"message"=>"Přístup zamítnut")));  
            }
         }else{
            die(json_encode(Array("result"=>false,"message"=>"Chyba vstupu"))); 
        }
    break;
     case "revize_document_remove":
        $doc = RevizeGetDocument($id);
        if ($doc){
            $revize = RevizeGetRecord($doc["revize_id"]);
            if (securityCheckRoleAccessForSubject(Array("spravce"),Array($revize["subject_id"]))){
                $sqlResult = SQL_Delete("revize_document",$id,"revize_document_id");
                if($sqlResult->error==""){
                    $fullpath = $config["docPath"]."/".$doc["file"];
                    unlink($fullpath);
                    revizeAddNote($revize["id"],"Odstraněn Dokument: ".$doc["displayName"], "red");
                    die(json_encode(Array("result"=>true,"message"=>"Dokument byl odstraněn"))); 
                }else{
                    die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
                }
            }else{
                die(json_encode(Array("result"=>false,"message"=>"Přístup zamítnut")));  
            }
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Chyba vstupu")));  
        }
    break;

    case "revize_renew_confirm":
        $validFrom      = (string)$_POST["validFrom"];
        $validTill      = (string)$_POST["validTill"];
        $revize         = RevizeGetRecord($id);
        $revizeParent = RevizeGetParentRevizeByRenewId($id);
        
        
        if (@$revizeParent){
            $updateData     = Array( 
                Array("i","isDraft",    0),
                Array("s","finished",    date("Y-m-d")),
            );
            
    
            if ($validFrom!=""){
                array_push($updateData,Array("s","validFrom",DateTime::createFromFormat("d.m.Y", $validFrom)->format("Y-m-d")));
            }
            if ($validTill!=""){
                array_push($updateData,Array("s","validTill",DateTime::createFromFormat("d.m.Y", $validTill)->format("Y-m-d")));
            }

            if (count($updateData)==4){
                $sqlResult = SQL_Update2("revize",$updateData,"id",$id);
                if($sqlResult->error==""){
                    $updateData     = Array( Array("i","replacedBy",    $revize["id"]),   Array("s","lastUpdate",date("Y-m-d H:i:s")) );
                    $sqlResult = SQL_Update2("revize",$updateData,"id",$revizeParent["id"]);
                    if($sqlResult->error==""){
                        revizeAddNote($id,"Revize byla úspěšně obnovena","emerald");
                        revizeAddNote($revizeParent["id"],"Revize byla úspěšně nahrazena","emerald");
                        die(json_encode(Array("result"=>true,"message"=>"Obnova proběhla úspěšně"))); 
                    }else{
                        die(json_encode(Array("result"=>false,"message"=>"Chyba aktualizace nadřazeného záznamu-".$sqlResult->error ))); 
                    }
                }else{
                    die(json_encode(Array("result"=>false,"message"=>$sqlResult->error)));         
                }
            }else{
                die(json_encode(Array("result"=>false,"message"=>"Chyba vstupních dat"))); 
            }
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Nepodařilo se získat ID nadřazeného záznamu "))); 
        }
        

    break;

    case "revize_order_email":
        $revize = RevizeGetRecord($id);
        $responseText = @$_POST["responseText"];

        $to         = $_POST["recipients"];
        $subject    = $_POST["subject"];
        $action     = $_POST["isUrgency"]==1 ? "orderUrgency" : "order";
        $note       = $_POST["isUrgency"]==1 ? "Urgence objednávky byla odeslána" : "Objednávka byla odeslána";
        $atts       = Array();
        $body       = $_POST["emailText"];


        if (array_key_exists("attlist",$_POST) && @sizeof($_POST["attlist"]) > 0){
            foreach($_POST["attlist"] as $att){
                $doc = RevizeGetDocument($att);
                $atts[($doc["file"])] = $doc["displayName"];
            }
        }

        //Generuj ReferenceId
        $ref = RevizeGenerateOrderReference($id);
        $subject .=" [Ref:".$ref."]";
        $body    .="\r\r[Ref:".$ref."]";

        $email      = SendO365Mail("revize",$action,$_POST["id"],$to,$_POST["cc"],null,$subject,$body,$atts,"text");

        If ($email["result"]==""){
            if ($action=="orderUrgency"){
                $updateData = Array(  Array("s","order_urgency_date",date("Y-m-d")),  Array("s","lastUpdate",date("Y-m-d H:i:s")) );
            }else{
                $updateData = Array(  Array("s","order_date",date("Y-m-d")), Array("s","order_confirm_date",date("Y-m-d")),  Array("s","lastUpdate",date("Y-m-d H:i:s")) );
            }
                
                $sqlResult = SQL_Update2("revize",$updateData,"id",$_POST["id"]);
                revizeAddNote($revize["id"],$note,"dark");
                $result = Array("result"=>true,"message"=>$note.$sqlResult->error);
                 
        }else{
            $result = Array("result"=>false,"message"=>"Objednávku se nepodařilo odeslat (".$email["result"].")");
        }
        echo json_encode($result); 
    break;
    case "revize_new_entry":
        $subject_id       = (int)$_POST["subject_id"];
        $supplier_id      = (int)$_POST["supplier_id"];
        $template_id      = (int)$_POST["template_id"];
        $valid_till       = (string)$_POST["valid_till"];
        $valid_from       = (string)$_POST["valid_from"];
        $supplier_contact_id    = @(int)$_POST["supplier_contact_id"];
        $supplier_contact_name  = (string)$_POST["supplier_contact_name"];
        $supplier_contact_phone = (string)$_POST["supplier_contact_phone"];
        $supplier_contact_email = (string)$_POST["supplier_contact_email"];

         if (!$supplier_id){
            die(json_encode(Array("result"=>false,"message"=>"Chybí dodavatel"))); 
        }

        if (!$supplier_contact_id){
            if ($supplier_contact_name==""){
                die(json_encode(Array("result"=>false,"message"=>"Chybí kontatkní osoba"))); 
            }else{
                // nemame kontakt ID ale mame novou osobu, pridame..
                $insertData = Array(
                    Array("s","name",    $supplier_contact_name),
                    Array("s","phone",   $supplier_contact_phone),
                    Array("s","email",   $supplier_contact_email),
                    Array("i","supplier_id",    $supplier_id),
                );
                $sqlResult = SQL_Insert("supplier_contact",$insertData,$insertData);
                $supplier_contact_id = $sqlResult->insert_id;
            }
        }
        // Novy Relationship ID
         $insertData = Array(
                    Array("i","subject_id",             $subject_id),
                    Array("i","template_id",            $template_id)
                );
                $sqlResult = SQL_InsertNoCreatedBy("revize_relationship",$insertData,Array());
                $relationship_id = $sqlResult->insert_id;

         $insertData = Array(
            Array("i","supplier_id",           $supplier_id),
            Array("i","subject_id",           $subject_id),
            Array("i","template_id",           $template_id),
            Array("i","relationship_id",       $relationship_id),
            Array("i","supplier_contact_id",$supplier_contact_id),
            Array("i","isDraft",0),
            Array("s","validTill",DateTime::createFromFormat("d.m.Y", $valid_till)->format("Y-m-d")),
            Array("s","validFrom",DateTime::createFromFormat("d.m.Y", $valid_from)->format("Y-m-d"))

        );
        $sqlResult = SQL_Insert("revize",$insertData);
        if($sqlResult->error==""){
            revizeAddNote($sqlResult->insert_id,"Nový záznam","dark");
            die(json_encode(Array("result"=>true,"message"=>"Záznam byl vytvořen". $sqlResult->insert_id))); 
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
        }
        
    break;
    case "revize_cancel_renew_process":
        echo json_encode(RevizeCancelRenewProcess($id,$_POST["parent_id"])); 
    break;
    case "revize_stop_processing":
        $revize = RevizeGetRecord($id);
        $renew  = RevizeGetObnovaByParentId($id);
        if ($renew){
            $result = RevizeCancelRenewProcess($renew["id"],$id);
            if ($result["result"]=="true"){
                $updateData = Array(  Array("i","active",0),Array("s","lastUpdate",date("Y-m-d H:i:s")) );
                $sqlResult = SQL_Update2("revize",$updateData,"id",$id);
                revizeAddNote($id,"Záznam byl deaktivován","crimson");
                die(json_encode(Array("result"=>true,"message"=>"Záznam byl deaktivován. Proces obnovy byl zrušen"))); 
            }
        }else{
                $updateData = Array(  Array("i","active",0),Array("s","lastUpdate",date("Y-m-d H:i:s")) );
                $sqlResult = SQL_Update2("revize",$updateData,"id",$id);
                revizeAddNote($id,"Záznam byl deaktivován","crimson");
                die(json_encode(Array("result"=>true,"message"=>"Záznam byl deaktivován"))); 
        }
    break;
   case "revize_start_processing":
        $revize = RevizeGetRecord($id);
        $updateData = Array(  Array("i","active",1),Array("s","lastUpdate",date("Y-m-d H:i:s")) );
        $sqlResult = SQL_Update2("revize",$updateData,"id",$id);
        revizeAddNote($id,"Záznam byl aktivován","emerald");
        die(json_encode(Array("result"=>true,"message"=>"Záznam byl aktivován"))); 
    break;
    case "revize_assign_email":
        $subject = GetSubject($_POST["subject_id"]);
        $revize = RevizeGetRecord($_POST["revize_id"]);
        $email = RevizeGetInboxEmailById($_POST["id"]);
        if ($subject && $revize && $revize["isDraft"]==1){
            $updateData = Array(  
                    Array("i","subject_id",$_POST["subject_id"]),
                    Array("i","revize_id",$_POST["revize_id"]),
                    Array("i","state",70),
                    Array("s","processedDateTime",date("Y-m-d H:i:s")) 
                );
            $sqlResult = SQL_Update2("revize_email_inbox",$updateData,"id",$id);
            if($sqlResult->error==""){
                revizeAddNote($revize["id"],"Email byl přiřazen: ".$email["subject"],"darkCyan");
                die(json_encode(Array("result"=>true,"message"=>"Email byl zpracován"))); 
            }else{
                die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
            }
        }else{
            die(json_encode(Array("result"=>false,"message"=>"CHyba dat"))); 
        }
    break;
    case "revize_ignore_email":
        $email = RevizeGetInboxEmailById($_POST["id"]);
        if ($email && $_POST["ignoreEmailConfirmation"]==1){
            $updateData = Array(  
                    Array("i","state",80), //email ignorovan
                    Array("s","processedDateTime",date("Y-m-d H:i:s")) 
                );
            $sqlResult = SQL_Update2("revize_email_inbox",$updateData,"id",$id);
            if($sqlResult->error==""){
                die(json_encode(Array("result"=>true,"message"=>"Email byl odstraněn z fronty"))); 
            }else{
                die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
            }
        }else{
            die(json_encode(Array("result"=>false,"message"=>"CHyba dat"))); 
        }
    break;
}



?>