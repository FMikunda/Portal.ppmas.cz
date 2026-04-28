<?php
session_start();

include ("config.php");


include ($portal["basePath"]."func/func.php");
include ($portal["basePath"]."func/func_shared.php");
include ($portal["basePath"]."func/mysql_connect.php");
include ($portal["basePath"]."func/mysql.php");
include ($portal["basePath"]."func/security.php");


If (!IsSet($_SESSION["access_token"])){
  Header("Location: https://intranet.ppmas.cz/oauth.php?error=nosession");
  die();
}

$id         = @$_POST["id"];
ob_clean();
switch (@$_POST["action"]){
    case "user_settings_toggleGlobal":
      $globalRole = securitGetGlobalRole();
      $_SESSION["role"] = ($globalRole && IsSet($_SESSION["role"]) && $_SESSION["role"]==$globalRole["role_id"]) ? "" : $globalRole["role_id"];
      $message = $_SESSION["role"]=="" ? "Globální role byla vypnuta" : "Globální role byla zapnuta";
      die(json_encode(Array("result"=>true,"message"=>$message)));
    break;
    case "subjectPPMPermissions":
      $roles      = getRoles(0); //ne-globalni
      $subject = getSubjectSimple($id);

      if ($subject){
        foreach ($roles as $k =>$role ){
          $error = 0;
          if (IsSet($_POST[($role["role_id"])])){
            SQL_Transaction_Start();
            $query = "DELETE from user_role_relationship WHERE subject_id=? AND role_id=?";
            $sql = DBConnection->prepare($query);
            $sql->bind_param("is",$id,$role["role_id"]);
            $result = $sql->execute();
            if ($result){
                // 2. vytvor nove pristupy
                If($_POST[($role["role_id"])]!=""){
                  $users = explode(",",$_POST[($role["role_id"])]);
                  foreach ($users as $u =>$user){
                    $insertData = Array(
                        Array("i","subject_id",   $id),
                        Array("s","role_id",   $role["role_id"]),
                        Array("i","user_id",     $user)
                    );
                    $insertResult = SQL_InsertNoCreatedBy("user_role_relationship",$insertData,Array()); //ignore duplicities
                    if (!$insertResult)  $error++;
                  }
                  if ($error == 0){
                    SQL_Transaction_Commit();
                  }else{
                    SQL_Transaction_Rollback();
                  }
                }else{
                  //prazdne pole, neni co ulozit, schvalit
                  SQL_Transaction_Commit();
                }
            }else{
              SQL_Transaction_Rollback();
              $error++;
            }
          }
        } //end foreach
        If ($error==0){
          echo json_encode(Array("result"=>true,"message"=>"Práva byla aktualizována"));    
        }else{
          echo json_encode(Array("result"=>false,"message"=>$error. " Chyb během ukládání dat"));    
        }
      }else{
        echo json_encode(Array("result"=>false,"message"=>"Wrong SubjectId"));    
      }
    break;
    case "subjectPPMBasics":
      $subject = getSubjectSimple($id);
      $data = Array (
                Array("i","invoice_approver",   $_POST["invoice_approver"]),
                Array("i","invoice_approve_limit",   $_POST["invoice_approve_limit"])
      );
      $sqlResult  = SQL_Update2("subject",$data,"subject_id",$id,"i");
      if($sqlResult->error==""){
        $result = true;
        $message = "Objekt upraven<br/>";
      }else{
        $result = false;
        $message = "Objekt se nepodařilo aktualizovat";
      } 
      echo json_encode(Array("result"=>$result,"message"=>$message));   
    break;
    case "userPermissions":
      if (!securityCheckRoleAccess2(Array("admin"))){
        echo json_encode(Array("result"=>false,"message"=>"Nemáte oprávnění"));
        die();
      }
      $roles            = getRoles(0); //ne-globalni
      $userPermissions  = getRolesBySubjectForUser($id);
      $user             = getUserSimple($id);

      if ($user){
        foreach ($roles as $k =>$role ){
          $error = 0;
          if (IsSet($_POST[($role["role_id"])])){
            SQL_Transaction_Start();
            $query = "DELETE from user_role_relationship WHERE user_id=? AND role_id=?";
            $sql = DBConnection->prepare($query);
            $sql->bind_param("is",$id,$role["role_id"]);
            $result = $sql->execute();
            if ($result){
                // 2. vytvor nove pristupy
                If($_POST[($role["role_id"])]!=""){
                  $subjects = explode(",",$_POST[($role["role_id"])]);
                  foreach ($subjects as $k =>$v){
                    $insertData = Array(
                        Array("i","subject_id", $v),
                        Array("s","role_id",    $role["role_id"]),
                        Array("i","user_id",    $id)
                    );
                    $insertResult = SQL_InsertNoCreatedBy("user_role_relationship",$insertData,Array()); //ignore duplicities
                    if (!$insertResult)  $error++;
                  }
                  if ($error == 0){
                    SQL_Transaction_Commit();
                  }else{
                    SQL_Transaction_Rollback();
                  }
                }else{
                  //prazdne pole, neni co ulozit, schvalit
                  SQL_Transaction_Commit();
                }
            }else{
              SQL_Transaction_Rollback();
              $error++;
            }
          }
        } //end foreach
        If ($error==0){
          echo json_encode(Array("result"=>true,"message"=>"Práva byla aktualizována"));    
        }else{
          echo json_encode(Array("result"=>false,"message"=>$error. "Chyba během ukládání dat"));    
        }
      }else{
        echo json_encode(Array("result"=>false,"message"=>"Chyba vstupu"));    
      }
    break;
    case "userGlobalPermissions":
      if (!securityCheckRoleAccess2(Array("admin"))){
        echo json_encode(Array("result"=>false,"message"=>"Nemáte oprávnění"));
        die();
      }
      $data = Array (
                Array("s","role_id",   $_POST["role_id"])
      );
      $sqlResult  = SQL_Update2("users",$data,"id",$id,"i");
      if($sqlResult->error==""){
        $result = true;
        $message = "Globálni role nastavena<br/>";
      }else{
        $result = false;
        $message = "Roli se nepodařilo aktualizovat";
      } 
      echo json_encode(Array("result"=>$result,"message"=>$message));   
    break;
    case "userModulePermissions":
      if (!securityCheckRoleAccess2(Array("admin"))){
        echo json_encode(Array("result"=>false,"message"=>"Nemáte oprávnění"));
        die();
      }
      $modules            = getModules();
      $userPermissions    = getModulesForUser($id);
      $user               = getUserSimple($id);
      $error              = "";
      if ($user){
        // Review current modules - remove 
       if (is_array($userPermissions)){
        if (isset($_POST["module_id"]) && is_array($_POST["module_id"])){
          foreach($userPermissions as $p){
            if(!in_array($p["module_id"],$_POST["module_id"])){
              $result = SQL_UpdateByQuery("DELETE FROM user_module_admin where module_id='".$p["module_id"]."' AND user_id=".$id);
              if ($result->error!=""){
                echo json_encode(Array("result"=>false,"message"=>$result->error));   
                die();
              }
            }
          }
        }else{
          foreach($userPermissions as $p){
              $result = SQL_UpdateByQuery("DELETE FROM user_module_admin where module_id='".$p["module_id"]."' AND user_id=".$id);
              if ($result->error!=""){
                echo json_encode(Array("result"=>false,"message"=>$result->error));   
                die();
              }
          }
        }

        // Add missing permissions
        if (isset($_POST["module_id"]) && is_array($_POST["module_id"])){
          foreach($_POST["module_id"] as $p){
            $data = Array (Array("s","module_id",$p), Array("i","user_id",$id));
            $result = SQL_InsertNoCreatedBy("user_module_admin",$data,$data);
            if ($result->error!=""){
              echo json_encode(Array("result"=>false,"message"=>$result->error));   
              die();
            }
          }
        }
        echo json_encode(Array("result"=>true,"message"=>"Práva byla aktualizována"));   
          die();
        
       }else{
          echo json_encode(Array("result"=>false,"message"=>"Chyba uživatele"));   
          die();
       }

      }
      
    break;
    case "newsupplier":
      $response = supplier_AddSupplier($_POST["ic"],$_POST["c"]);
      echo json_encode(Array("result"=>$response["result"],"message"=>$response["message"]));   
    break;
    case "updateSupplier":
      $ic         = $_POST["ic"];
      $data=  Array(  Array("s","ic", $ic ),
                      Array("i","active", $_POST["flag"])
          ); 
          $sqlResult  = SQL_Update2("supplier",$data,"ic",$ic,"s");
          if($sqlResult->error==""){
            $result = true;
            $message = "Dodavatel upraven<br/>";
          }else{
            $result = false;
            $message = "Dodavatele se nepodařilo aktualizovat";
          } 
      echo json_encode(Array("result"=>$result,"message"=>$message));   
    break;
    case "supplierAccount":
      $id         = @$_POST["id"];
      $result     = true;
      $required = Array(
                  "prefix"=>"\d{0,6}",
                  "account"=>"\d{1,10}",
                  "bankCode"=>"\d{3,4}");

      foreach ($required as $k=>$v){
        if (array_key_exists($k,$_POST)){
          if (!preg_match('/^'.$v.'$/', $_POST[$k], $result)){
            $result   = false;
            $message  = "Hodnota '".$k."' nesplňuje pravidlo ".$v;    
            break;
          }
        }else{
            $result   = false;
            $message  = "Chybí hodnota pro '".$k;    
        }
      }
      if ($result == true){
          if ($id == ""){
            $insertData = Array(  
                            Array("s","supplier_id", $_POST["supplier_id"] ),
                            Array("s","prefix", $_POST["prefix"]),
                            Array("s","account", $_POST["account"]),
                            Array("s","bankCode", $_POST["bankCode"]),
                          ); 
            $sqlResult = SQL_Insert("supplier_bankaccount",$insertData);
          }else{
            $updateData = Array(  
                            Array("s","prefix", $_POST["prefix"]),
                            Array("s","account", $_POST["account"]),
                            Array("s","bankCode", $_POST["bankCode"]),
                          ); 
              $sqlResult = SQL_Update("supplier_bankaccount",$id,$updateData);
          }
          if ($sqlResult->error){
              $result = false;
              $message = $sqlResult->error;
          }else{
            $result = true;
            $message = "Záznam byl uložen";
          }
      }
      echo json_encode(Array("result"=>$result,"message"=>$message));   
    break;
    case "supplierRemoveAccount":
      $id         = @$_POST["id"];
      $sqlResult = SQL_Delete("supplier_bankaccount",$id);
      if ($sqlResult->error){
        $result = false;
        $message = $sqlResult->error;
      }else{
        $result = true;
        $message = "Záznam byl odstraněn";
      }
      echo json_encode(Array("result"=>$result,"message"=>$message));   
    break;
    case "supplierUpdateExtractModel":
      $updateData = Array(  
        Array("s","extractModel", $_POST["extractModel"])
      ); 
      $sqlResult = SQL_Update2("supplier",$updateData,"supplier_id",$_POST["supplier_id"],"s");
      if ($sqlResult->error){
        $result = false;
        $message = $sqlResult->error;
      }else{
        $result = true;
        $message = "Model byl upraven";
      }
      echo json_encode(Array("result"=>$result,"message"=>$message));   
    break;
    case "invoicePpmPrescriptMatchAdd":
      $insertData = Array(
          Array("i","subject_id", $_POST["subject_id"]),
          Array("i","prescript_id", $_POST["prescript_id"]),
          Array("s","invoiceText", $_POST["invoiceText"]) 
      );
      $sqlResult = SQL_Insert("podatelna_svj_invoice_rozpocet_ppm_match",$insertData);
      if ($sqlResult->error){
        $result = false;
        $message = $sqlResult->error;
      }else{
        $result = true;
        $message = "Záznam byl uložen";
      }
      die(json_encode(Array("result"=>$result,"message"=>$message)));   

    break;
    case "invoicePpmPrescriptRemoveEntry":
      $id         = @$_POST["id"];
      $sqlResult = SQL_Delete("podatelna_svj_invoice_rozpocet_ppm_match",$id);
      if ($sqlResult->error){
        $result = false;
        $message = $sqlResult->error;
      }else{
        $result = true;
        $message = "Záznam byl odstraněn";
      }
      echo json_encode(Array("result"=>$result,"message"=>$message));   
      die();
    break;
    case "subjectcard_data":
        $type                   = (string)$_POST["type"];
        $area_id                = (int)$_POST["area_id"];
        $action_id              = (int)$_POST["action_id"];
        $supplier_id            = (int)$_POST["supplier_id"];
        $supplier_contact_id    = @(int)$_POST["supplier_contact_id"];
        $supplier_contact_name  = (string)$_POST["supplier_contact_name"];
        $supplier_contact_phone = (string)$_POST["supplier_contact_phone"];
        $supplier_contact_email = (string)$_POST["supplier_contact_email"];
        $emergency_flag         = IsSet($_POST["emergency_flag"]) ? 1:0;
        $note                   = (string)$_POST["note"];

        if (!$supplier_id){
            die(json_encode(Array("result"=>false,"message"=>"Chyba dodavatele"))); 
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

        $insertData = Array(
          Array("i","subject_id", $_POST["id"]),
          Array("i","area_id", $area_id),
          Array("i","action_id", $action_id),
          Array("i","supplier_id", $supplier_id),
          Array("i","supplier_contact_id", $supplier_contact_id),
          Array("i","emergency_flag", $emergency_flag),
          Array("s","note", $note)
        );
        $sqlResult = SQL_Insert("subjectcard_data",$insertData);
         if($sqlResult->error==""){
            die(json_encode(Array("result"=>true,"message"=>"Záznam byl vytvořen". $sqlResult->insert_id))); 
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
        }
    break;
    case "subjectcard_head":
        $vlastnictvi           = (string)$_POST["vlastnictvi"];
        $sprava_od             = (string)$_POST["sprava_od"];
        $email                 = (string)$_POST["email"];
        $vchodu                = (int)$_POST["vchodu"]+0;
        $bytu                  = (int)$_POST["bytu"]+0;
        $pasportizace          = IsSet($_POST["pasportizace"]) ? 1:0;
        $insertData = Array(
          Array("i","subject_id", $_POST["id"]),
          Array("i","pasportizace", $pasportizace),
          Array("s","sprava_od", DateTime::createFromFormat("d.m.Y", $sprava_od)->format("Y-m-d")),
          Array("s","email", $email),
          Array("i","vchodu", $vchodu),
          Array("i","pocet_bytu", $bytu),
          Array("s","vlastnictvi", $vlastnictvi)
        );
        $sqlResult = SQL_Insert("subjectcard_header",$insertData,$insertData);
         if($sqlResult->error==""){
            die(json_encode(Array("result"=>true,"message"=>"Záznam byl upraven". $sqlResult->insert_id))); 
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
        }

    break;
    case "subjectcard_data_remove":
       $data = GetSubjectCardById($id);
        if ($data){
            $sqlResult = SQL_Delete("subjectcard_data",$id,"data_id");
            if($sqlResult->error==""){
                die(json_encode(Array("result"=>true,"message"=>"Záznam byla Odstraněn"))); 
            }else{
                die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
            }
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Chyba vstupu")));  
        }
    break;
    case "subjectcard_service_toggle":
        $subject_id   = (int)$_POST["subject_id"];
        $service_id   = (int)$_POST["service_id"];
        $data = GetSubjectCardRelationship($subject_id,$service_id);
        // Existuje Zanzma => Vymazeme
        if ($data){
            $sqlResult = SQL_Delete("subjectcard_service_relationship",$data["relationship_id"],"relationship_id");
                if($sqlResult->error==""){
                    die(json_encode(Array("result"=>true,"message"=>"Služba byla deaktivována"))); 
                }else{
                    die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
                }
        }else{
          // Neexistuje znaznam => vytvorime
          $insertData = Array(
            Array("i","subject_id", $subject_id),
            Array("i","service_id", $service_id)
          );
          $sqlResult = SQL_InsertNoCreatedBy("subjectcard_service_relationship",$insertData,Array());
          if($sqlResult->error==""){
            die(json_encode(Array("result"=>true,"message"=>"Služba byla aktivována"))); 
          }else{
            die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
          }
        }

    break;
    case "doc_remove_attachment":
      include ($portal["basePath"]."func/func_doc.php");
      if (!securityCheckRoleAccess2(Array("admin"))){
        echo json_encode(Array("result"=>false,"message"=>"Nemáte oprávnění"));
        die();
      }
      $att = docGetAttachment($id);
      if ($att){
        //Vymazeme soubor
        $fullpath = $portal["docPath"]."/".$att["file"];
        if(unlink($fullpath)){
             $sqlResult = SQL_Delete("doc_attachment",$id,"attachment_id");
              if($sqlResult->error==""){
                die(json_encode(Array("result"=>true,"message"=>"Příloha byla odstraněna"))); 
              }else{
                die(json_encode(Array("result"=>true,"message"=>"Chyba SQL".$sqlResult->error))); 
              }
        }else{
          echo json_encode(Array("result"=>false,"message"=>"Soubor se nepodařilo odtranit"));
          die();  
        }
         
      }else{
        echo json_encode(Array("result"=>false,"message"=>"Chyba vstupu"));
        die();
      }

    break;
    case "document_update":
      include ($portal["basePath"]."func/func_doc.php");
      if (!securityCheckRoleAccess2(Array("admin"))){
        echo json_encode(Array("result"=>false,"message"=>"Nemáte oprávnění"));
        die();
      }
      $updateData = Array(
        Array("s","document_name", $_POST["document_name"])
      );
       $sqlResult = SQL_Update2("doc_dokument",$updateData,"document_id",$id);
      if($sqlResult->error==""){
        die(json_encode(Array("result"=>true,"message"=>"Dokument byl aktualizován"))); 
      }else{
        die(json_encode(Array("result"=>true,"message"=>"Chyba SQL".$sqlResult->error))); 
      }
    break;
    case "document_remove":
      include ($portal["basePath"]."func/func_doc.php");
      if (!securityCheckRoleAccess2(Array("admin"))){
        echo json_encode(Array("result"=>false,"message"=>"Nemáte oprávnění"));
        die();
      }
      $types_table = Array ("D"=>"doc_dokument","R"=>"doc_report","Z"=>"doc_zapis","S"=>"doc_smlouva");
      $types_col    = Array ("D"=>"document_id","R"=>"report_id","Z"=>"zapis_id","S"=>"smlouva_id");

      if (!array_key_exists($_POST["type"],$types_table)){
        echo json_encode(Array("result"=>false,"message"=>"Chyba vstupních dat"));
        die();
      }else{
           $path = $portal["rootPath"]."/files/dokumenty/";
           $attachments = docGetAttachments($_POST["type"],$id);
           $error=0;
           foreach($attachments as $att){
            $fullpath = $path.$att["file"];
            if(@unlink($fullpath)){
              SQL_Delete("doc_attachment",$att["attachment_id"],"attachment_id");
            }else{
              $error++;
            }
           }
           // Vymaz hlavni zaznam
           if ($error==0){
              $sqlResult = SQL_Delete($types_table[($_POST["type"])],$id,$types_col[($_POST["type"])]);
              if($sqlResult->error==""){
                die(json_encode(Array("result"=>true,"message"=>"Záznam byl odstraněn"))); 
              }else{
                die(json_encode(Array("result"=>true,"message"=>"Chyba SQL".$sqlResult->error))); 
              }
           }else{
                die(json_encode(Array("false"=>true,"message"=>"Chyba behem mazani souboru"))); 
           }
      }
    break;
    case "smlouva_edit":
      ob_clean();
      include ($portal["basePath"]."func/func_doc.php");
      if (!securityCheckRoleAccess(Array("admin"))){
        echo json_encode(Array("result"=>false,"message"=>"Nemáte oprávnění"));
        die();
      }
      $subject_id         = (int)@$_POST["subject_id"]        or die(json_encode(Array("result"=>false,"message"=>"Zvolte objekt")));
      $supplier_id        = (int)@$_POST["supplier_id"]       or die(json_encode(Array("result"=>false,"message"=>"Zvolte smluvní protistranu")));
      $smlouva_type_id    = (int)@$_POST["smlouva_type_id"]   or die(json_encode(Array("result"=>false,"message"=>"Zvolte typ smlouvy")));
      $permanent_contract = (int)@$_POST["permanent_contract"];
      $valid_from         = (string)@$_POST["valid_from"]     or die(json_encode(Array("result"=>false,"message"=>"Zvolte Platnost Od")));
      $smlouva_name       = (string)@$_POST["smlouva_name"];
      $valid_till         = (string)@$_POST["valid_till"];
      $notice_period      = (string)@$_POST["notice_period"]  or die(json_encode(Array("result"=>false,"message"=>"Zvolte výpovědní lhůtu")));
      if ($permanent_contract == 0 && $valid_till=="") {    die(json_encode(Array("result"=>false,"message"=>"Zvolte Platnost Do / Na dobu neurčitou"))); }

      if (strlen($smlouva_name) < 5){
          die(json_encode(Array("result"=>false,"message"=>"Nebyl zvolen název smlouvy")));
      }

      $sqlData = Array(
          Array("i","subject_id",         $subject_id),
          Array("i","supplier_id",        $supplier_id),
          Array("s","smlouva_name",       $smlouva_name),
          Array("i","smlouva_type_id",    $smlouva_type_id),
          Array("s","valid_from",        DateTime::createFromFormat("d.m.Y", $valid_from)->format("Y-m-d")),
          Array("s","valid_till",        $valid_till=="" ? null : DateTime::createFromFormat("d.m.Y", $valid_till)->format("Y-m-d")),
          Array("s","notice_period",     $notice_period)
      );
      $response =  SQL_Update2("doc_smlouva",$sqlData,"smlouva_id",$id,"i");
      If ($response->error == ""){
        die(json_encode(Array("result"=>true,"message"=>"Smlouva byla aktualizována")));
      }else{
        die(json_encode(Array("result"=>false,"message"=>"Chyba DB - Příloha")));
      }
    break;
    case "smlouva_att_edit":
       ob_clean();
      include ($portal["basePath"]."func/func_doc.php");
      if (!securityCheckRoleAccess(Array("admin","helpdesk"))){
        echo json_encode(Array("result"=>false,"message"=>"Nemáte oprávnění"));
        die();
      }
      $doucment_category = (string)@$_POST["smlouva_doc_cat"]     or die(json_encode(Array("result"=>false,"message"=>"Zvolte Kategorii dokumentu")));
      $attachment = docGetAttachment($id);
      if ($attachment){
        $updateData = Array(
          Array("s","document_category",$doucment_category)
        );
        $response = SQL_Update2("doc_attachment",$updateData,"attachment_id",$id,"i");
        If ($response->error == ""){
          die(json_encode(Array("result"=>true,"message"=>"Smlouva byla aktualizována")));
        }else{
          die(json_encode(Array("result"=>false,"message"=>"Chyba DB - Příloha")));
        }
      }else{
        die(json_encode(Array("result"=>false,"message"=>"Chyba dat")));
      }
      
      

    break;

}






?>
