<?php
function writeLogMessage($stream,$message){
  $line = Date("Y-m-d H:i:s")."\t ".$message."\n";
  fwrite($stream,$line);
}


function supplier_GetAresData($ic){
    $aresUrl = "https://ares.gov.cz/ekonomicke-subjekty-v-be/rest/ekonomicke-subjekty/";
    if ($curl = curl_init($aresUrl.$ic)) {
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        $content = curl_exec($curl);
        curl_close($curl);
        return json_decode($content);
    }else{
        return false;
    }
}

function supplier_AddSupplier($ic,$c){
  $supplier = supplier_GetSupplierByIC($ic);
  if ($supplier){
     return Array("result"=>false,"message"=>"Dodavatel již existuje");
  }

    if ($c=="cz"){
      $response = supplier_GetAresData($ic);
      
      if ($response){
        if (property_exists($response,"kod")){
           $result = false;
           $message = $response->popis;
        }else{
          $data= Array( Array("s","ic", $ic ),
                        Array("s","name", $response->obchodniJmeno),
                        Array("s","countryCode", "cz"),
                        Array("i","active",  1),
                        Array("s","lastupdate",  date("Y-m-d H:i:s"))
          ); 
          if (property_exists($response,"dic")){
            array_push($data,Array("s","dic",$response->dic));
          }   
          $update = Array(Array("i","active",1));
          $sqlResult  = SQL_INSERT("supplier",$data,$update);
          if($sqlResult->error==""){
            $result = true;
            $message = "Dodavatel přidán<br/>".$response->obchodniJmeno;
          }else{
            $result = false;
            $message = "Chyba databáze: ".$sqlResult->error;
          } 
        }
      }else{
        $result = false;
        $message = "Chyba přístupu k ARES";
      }
    }elseif($c=="sk"){
      require_once("func/connector_osrs_sk.php");
      $orsr = new \lubosdz\parserOrsr\ConnectorOrsr();
      $list = $orsr->findByICO($ic);
      if (count($list)==0){
        return Array("result"=>false,"message"=>"SK Dodavatel nebyl nalezen");
      }else{

         $data= Array( Array("s","ic", $ic ),
                        Array("s","name", key($list)),
                        Array("s","countryCode", "sk"),
                        Array("i","active",  1),
                        Array("s","lastupdate",  date("Y-m-d H:i:s"))
          ); 
          $update = Array(Array("i","active",1));
          $sqlResult  = SQL_INSERT("supplier",$data,$update);
          if($sqlResult->error==""){
            $result = true;
            $message = "Dodavatel přidán<br/>".key($list);
          }else{
            $result = false;
            $message = "Chyba databáze: ".$sqlResult->error;
          } 
      }
    }
    return Array("result"=>$result,"message"=>$message);
};


function supplier_GetBankAccounts($id){
  Global $db;
  $query = "SELECT * from supplier_bankaccount WHERE supplier_id=? ORDER BY prefix,account,bankCode";
  $sql = $db->prepare($query);
  $sql->bind_param("i",$id);
  return SQL_SelectRows($sql,MYSQLI_BOTH);
}

function supplier_GetSupplier($id){
  $query = "SELECT * from supplier WHERE supplier_id=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$id);
  return SQL_SelectRow($sql);
}

function supplier_GetSupplierByIC($ic){
  $query = "SELECT * from supplier WHERE ic LIKE ? AND active=1 LIMIT 0,1";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("s",$ic);
  return SQL_SelectRow($sql);
}



function user_getUserById($id){
  $query = "Select * from users where id=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$id);
  return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function user_GetUsersForSubject($subject_id, $role){
  $query ="SELECT u.id, u.displayName from user_role_relationship urr
	          JOIN subject s ON s.subject_id=urr.subject_id AND s.active=1
            JOIN users u ON u.id=urr.user_id
            WHERE urr.subject_id=? AND urr.role_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("is",$subject_id,$role);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function person_GetPersonByOwnershipPersonId($id){
    $query = "SELECT * from persons WHERE ownership_person_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function person_GetPersonById($person_id){
    $query = "SELECT * from persons WHERE person_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$person_id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}


function person_SearchPersons($query_search,$type="OWNERS"){
  $types = person_GetPersonTypes();

  // Build WHERE clause and parameters dynamically
  
  

  if ($type == "OWNERS" || $type =="RENTAL"){
    $where_conditions = "(p.name LIKE ? OR p.email LIKE ? OR p.cell_phone LIKE ? )";
    $params = array("%" . $query_search . "%", "%" . $query_search . "%", "%" . $query_search . "%",$type);
    $types_str = "ssss";
    $search_query = "SELECT p.ownership_person_id, p.name,p.email,p.cell_phone, IFNULL(s.address_street, s.name) as subject_name
                FROM persons p
                JOIN subject s ON s.subject_id=p.subject_id
                WHERE ".$where_conditions."  AND p.ownership_group_name = ?
                ORDER BY p.name";
           
  }else if($type == "DEPUTY"){
    $where_conditions = "(v.person_name LIKE ? OR p.email LIKE ? OR p.cell_phone LIKE ? )";
    $params = array("%" . $query_search . "%", "%" . $query_search . "%", "%" . $query_search . "%");
    $types_str = "sss";
    $search_query = "SELECT v.person_id as 'ownership_person_id',v.datefrom, v.dateto, v.person_name as 'name',v.email,v.cell_phone, IFNULL(s.address_street, s.name) as subject_name
                FROM vybor v
                LEFT JOIN persons p ON v.person_id=p.person_id
                LEFT JOIN subject s ON s.subject_id=p.subject_id
                WHERE (dateto IS NULL OR dateto>NOW()) AND (datefrom IS NULL OR datefrom<NOW()) AND  (v.person_name LIKE ? OR v.email LIKE ? OR v.cell_phone LIKE ?) GROUP BY ownership_person_id";
  }
  
  $sql = DBConnection->prepare($search_query);
  $sql->bind_param($types_str, ...$params);
  return SQL_SelectRows($sql, MYSQLI_ASSOC);
}

function person_GetPersonTypes(){
    $query = "SELECT * from person_type  ORDER BY order_priority";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function ownership_GetUnitTypes(){
    $query = "SELECT * from ownership_unit_type  ORDER BY order_priority";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function ownership_GetOwnewrshipUnit($id){
    $query = "SELECT * from ownership_unit ou WHERE ou.ownership_unit_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function ownership_GetUnitsForSubject($subject_id){
    $query = "SELECT ou.*,ut.type_name FROM ownership_unit ou JOIN ownership_unit_type ut ON ut.unit_type_id=ou.usage_type JOIN persons p ON p.ownership_id=ou.ownership_id AND p.subject_id=? order by ou.ownership_name;";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$subject_id);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}


function person_GetOwnershipUnitsByPersonId($person_id){
      $query = "SELECT ou.ownership_unit_id, o.name as 'ownership_name', s.address_street, o.vs, p.ownership_person_id, p.ownership_id, ou.unit_name, ou.usage_type, p.ownership_group_name
                FROM persons p 
                JOIN owners o ON o.ownership_id=p.ownership_id
                LEFT JOIN subject s ON s.subject_id=p.subject_id AND s.active=1
                JOIN ownership_unit ou ON ou.ownership_id=p.ownership_id
                WHERE p.person_id=? AND p.ownership_group_id>0";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$person_id);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function list_OwnershipUnits($subject_id,$ownership_unit_id = ""){
  $rows = ownership_GetUnitsForSubject($subject_id);
  foreach($rows as $k){
      $selected = $ownership_unit_id == $k["ownership_unit_id"] ? "SELECTED" : "";
      echo "<OPTION value=\"".$k["ownership_unit_id"]."\" ".$selected." data-name=\"".$k["unit_name"]."\" data-type=\"".$k["usage_type"]."\">".$k["ownership_name"]."|".$k["unit_name"]."|".$k["type_name"]." </OPTION>\n";
    };
}

function list_PersonType($type_id){
  $rows = person_GetPersonTypes();
  foreach($rows as $k){
      $selected = $type_id == $k["person_type_id"] ? "SELECTED" : "";
      echo "<OPTION value=\"".$k["person_type_id"]."\" ".$selected.">".$k["person_type_name"]." </OPTION>\n";
    };
}

function list_OwnershipUnitType($type_id = ""){
  $rows = ownership_GetUnitTypes();
  foreach($rows as $k){
      $selected = $type_id == $k["unit_type_id"] ? "SELECTED" : "";
      echo "<OPTION value=\"".$k["unit_type_id"]."\" ".$selected.">".$k["type_name"]." </OPTION>\n";
    };
}

function listSubjects($roles, $id, $options = []){
  $defaults = Array("onlyAssigned"=>1,"showAll"=>0,"showAllMy"=>0,"valueWithName"=>0);
  $options = array_replace($defaults,$options);

  // Uprava formatu ID pokud je odeslan ve formatu valueWithName Id|Name
  $valueList = explode("|",$id);
  $id = count($valueList)==2 ? $valueList[0] : $id;

  $whereSubject = $options["onlyAssigned"]== 1 ? limitSubjectView($roles) : "";;
  $query = "SELECT s.subject_id,IFNULL(s.address_street,s.name) as 'name',s.id_num, s.internal_id FROM subject s WHERE s.active=1 ".$whereSubject."  ORDER BY name";
  $rows = SQL_SelectRowsByQuery($query,MYSQLI_ASSOC);
  echo  $options["showAll"] == 0 ? "" : "<OPTION value=\"\"> -- všechno --</OPTION>";
  echo  $options["showAllMy"] == 0 ? "" : "<OPTION value=\"my\"> -- Všechny moje objekty --</OPTION>";
  foreach($rows as $k){
    $ic = $k["id_num"]=="NULL" ? "" : "(IČ:".$k["id_num"].")";
    $selected = $id == $k["subject_id"] ? "SELECTED" : "";
    $value = $options["valueWithName"]==1 ? $k["subject_id"]."|".$k["name"] : $k["subject_id"];
    echo "<OPTION value=\"".$value."\" ".$selected.">".$k["name"]." ".$ic."</OPTION>\n";
  }
}

function listVendors($id,$showAll=1){
  $query = "SELECT supplier_id,ic,name FROM supplier WHERE active=1 ORDER BY name ";
  $rows = SQL_SelectRowsByQuery($query,MYSQLI_ASSOC);
  echo  $showAll == 0 ? "" : "<OPTION value=\"\"> -- všechno --</OPTION>";
  foreach($rows as $k){
      $selected = $id == $k["supplier_id"] ? "SELECTED" : "";
      echo "<OPTION value=\"".$k["supplier_id"]."\" ".$selected.">".$k["name"]." (IC: ".$k["ic"].")</OPTION>\n";
    };
}

function listSmouvaType($id,$showAll=1){
  $query = "SELECT smlouva_type_id, type_name FROM doc_smlouva_type ORDER BY type_name ";
  $rows = SQL_SelectRowsByQuery($query,MYSQLI_ASSOC);
  echo  $showAll == 0 ? "" : "<OPTION value=\"\"> -- všechno --</OPTION>";
  foreach($rows as $k){
      $selected = $id == $k["smlouva_type_id"] ? "SELECTED" : "";
      echo "<OPTION value=\"".$k["smlouva_type_id"]."\" ".$selected.">".$k["type_name"]."</OPTION>\n";
    };
}

function listSmlouvaState($id, $showAll=1){
  $states = Array("valid"=>"Jenom platné","invalid"=>"Jenom neplatné");
  echo  $showAll == 0 ? "" : "<OPTION value=\"\"> -- všechno --</OPTION>";
  foreach($states as $k=>$v){
    $selected = $id == $k ? "SELECTED" : "";
    echo "<OPTION value=\"".$k."\" ".$selected.">".$v."</OPTION>\n";
  }
}


function listRole($role,$id,$showAll = 0){
  $query = "SELECT DISTINCT(u.id), u.displayName FROM user_role_relationship urr JOIN users u ON u.id=urr.user_id AND u.active=1 WHERE urr.role_id='".$role."' ORDER by u.displayName";
  $rows = SQL_SelectRowsByQuery($query,MYSQLI_ASSOC);
  echo  $showAll == 0 ? "" : "<OPTION value=\"\"> -- všechno --</OPTION>";
  foreach($rows as $k){
    $selected = $id == $k["id"] ? "SELECTED" : "";
    echo "<OPTION value=\"".$k["id"]."\" ".$selected.">".$k["displayName"]."</OPTION>\n";
  }
}



function listFiscalYear($id,$showAll = 0){
  $min = "2015";
  $max = Date("Y")+1;
  echo  $showAll == 0 ? "" : "<OPTION value=\"\"> -- všechno --</OPTION>";
  for($i = $max; $i>=$min; $i--){
      $selected = $id == $i ? "SELECTED" : "";
      echo "<OPTION value=\"".$i."\" ".$selected.">".$i."</OPTION>\n";
  }
}

function listSubjectCardAction($type,$id = null){
  $query = "SELECT * from subjectcard_action WHERE action_type=? ORDER by action_name";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("s",$type);
  $rows = SQL_SelectRows($sql,MYSQLI_ASSOC);
  foreach($rows as $k){
    $selected = $id == $k["action_id"] ? "SELECTED" : "";
    echo "<OPTION value=\"".$k["action_id"]."\" ".$selected.">".$k["action_name"]."</OPTION>\n";
  }
}

function listSubjectCardArea($type,$id = null){
  $query = "SELECT * from subjectcard_area WHERE area_type=? ORDER by area_name";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("s",$type);
  $rows = SQL_SelectRows($sql,MYSQLI_ASSOC);
  foreach($rows as $k){
    $selected = $id == $k["area_id"] ? "SELECTED" : "";
    echo "<OPTION value=\"".$k["area_id"]."\" ".$selected.">".$k["area_name"]."</OPTION>\n";
  }
}


function GetInvoiceApproverBySubjectId($subject_id){
  $query = "Select s.invoice_approver from subject s JOIN users u ON u.id=s.invoice_approver WHERE s.subject_id=".$subject_id;
  $sql = DBConnection->prepare($query);
  return SQL_SelectValue($sql);
}

function GetSubject($id){
  $query = "Select * from subject WHERE subject_id=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$id);
  return SQL_SelectRow($sql);
}


Function GetSubjectCardBasicInfo($subject_id,$type){
    $query = "SELECT d.*, ar.area_name, ac.action_name, ar.order_priority, s.name as 'supplier_name', sc.name as 'supplier_contact_name', sc.phone as 'supplier_contact_phone', sc.email as 'supplier_contact_email'
              FROM subjectcard_data d
              JOIN subjectcard_area ar ON ar.area_id=d.area_id AND ar.area_type=?
              JOIN subjectcard_action ac ON ac.action_id=d.action_id 
              LEFT JOIN supplier s ON s.supplier_id=d.supplier_id
              LEFT JOIN supplier_contact sc ON sc.supplier_contact_id=d.supplier_contact_id
              WHERE d.subject_id=?
              ORDER BY ar.order_priority";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("si",$type, $subject_id);
    return SQL_SelectRows($sql);
}

function GetSubjectCardById($id){
   $query = "SELECT d.*, ar.area_name, ac.action_name, ar.order_priority, s.name as 'supplier_name', sc.name as 'supplier_contact_name', sc.phone as 'supplier_contact_phone', sc.email as 'supplier_contact_email'
              FROM subjectcard_data d
              JOIN subjectcard_area ar ON ar.area_id=d.area_id
              JOIN subjectcard_action ac ON ac.action_id=d.action_id 
              LEFT JOIN supplier s ON s.supplier_id=d.supplier_id
              LEFT JOIN supplier_contact sc ON sc.supplier_contact_id=d.supplier_contact_id
              WHERE d.data_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i", $id);
    return SQL_SelectRows($sql);
}

function GetSubjectCardServices($subject_id){
    $query = "SELECT se.service_id, se.serviceName, r.relationship_id
                FROM subjectcard_service se
                LEFT JOIN subjectcard_service_relationship r ON r.service_id=se.service_id and r.subject_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i", $subject_id);
    return SQL_SelectRows($sql);   
}

function GetSubjectCardUserContacts($subject_id){
    $query = "SELECT u.displayName, u.email, u.phone, ur.name as 'roleName'
                FROM user_role_relationship urr 
                JOIN users u ON u.id=urr.user_id AND u.active=1 
                JOIN user_role ur ON ur.role_id=urr.role_id 
                WHERE urr.subject_id=? ";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i", $subject_id);
    return SQL_SelectRows($sql);
}

// Vrati Index pro sklonovani slova podle poctu (0,1,2-4,>5) (config["sklonovani"])
function GetSklovnovaniIndex($number){
  if ($number==0) return 0; 
  if ($number==1) return 1;
  if ($number>4)  return 3;
  return 2;
}

function GetSubjectCardHeader($subject_id){
  $query = "Select * from subjectcard_header WHERE subject_id=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i", $subject_id);
  return SQL_SelectRow($sql);   
}

function GetSubjectCardRelationship($subject_id,$service_id){
  $query = "Select * from subjectcard_service_relationship WHERE subject_id=? AND service_id=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("ii", $subject_id, $service_id);
  return SQL_SelectRow($sql);   
}


function GetSupplierContacts($id){
    $query = "Select * from supplier_contact where supplier_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}
function GetSupplierContact($id){
    $query = "Select * from supplier_contact where supplier_contact_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}





Function CopyO365Mail($email_id,$item_id){
  if ($item_id>0 && $email_id>0){
    $query = "INSERT INTO `factory_sendmail` (`module`, `action`, `item_id`, `parent_id`, `sender`, `toRecipients`, `ccRecipients`, `bccRecipients`, `subject`, `contentType`,`messageBody`, `processed`, `status`, `resultCode`, `retry`, `resultPhrase`, `resultMessage`, `created`, `createdBy`)
                SELECT `module`, `action`, '".$item_id."' as `item_id`, item_id as `parent_id`, `sender`, `toRecipients`, `ccRecipients`, `bccRecipients`, `subject`, `contentType`,`messageBody`, `processed`, 'COPY' as `status`, `resultCode`, `retry`, `resultPhrase`, `resultMessage`, `created`, `createdBy` FROM factory_sendmail WHERE id=".$email_id;
    return SQL_UpdateByQuery($query);
  }else{
    return false;
  }

}


Function SendO365Mail($module,$action,$item_id,$to,$cc,$bcc,$subject,$message,$atts,$contentType="html"){
  $result =""; // ocekavame prazdnou hondotu = OK
  $user = isset($_SESSION["displayname"]) ? $_SESSION["displayname"] : "SYSTEM";

  $paths = Array(
                  "helpdesk"       =>"/var/www2/portal/helpdesk/att",
                  "revize"         =>"/var/www2/portal/files/revize",
                );

  $path = array_key_exists($module,$paths) ? $paths[$module] : "files";

  $email_header = "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\" />
                        <style>
                        HTML,BODY, TABLE, P { font-family: Calibri,Arial; }
                        td{  padding:3px;  padding-left:10px; }
                        .fg-orange{  color:orange;  }
                        .fg-green{  color:green;  }
                        .fg-redLight{    color:red;    font-weight:bold; }
                        </style></head><body>";
    $emailBody = $email_header."".$message;

    switch($module){
      case "revize":
        $sender = $action=="report" ? "helpdesk@ppmas.cz" : "ppm_objednavka@ppmas.cz";
      break;
      default:
        $sender = "helpdesk@ppmas.cz";
    }

    $data = Array(
              Array("s","module",$module),
              Array("s","action",$action),
              Array("i","item_id",$item_id),
              Array("s","sender",$sender),
              Array("s","toRecipients",$to),
              Array("s","ccRecipients",$cc),
              Array("s","bccRecipients",$bcc),
              Array("s","subject",$subject),
              Array("s","contentType",$contentType),
              Array("s","messageBody",$message),
    );
    $response = SQL_Insert("factory_sendmail",$data);
    
    if ($response->insert_id > 0){
      $email_id = $response->insert_id;
      // Attachement in a form "["file"]=>"displayname"
      if( !is_null($atts) && sizeof($atts)>0){
        foreach($atts as $file => $fileName){
          $filepath = $path."/".$file;
          $data = Array(
                    Array("i","email_id",$email_id),
                    Array("s","filepath",$filepath),
                    Array("s","filename",$fileName)
          );
          SQL_InsertNoCreatedBy("factory_sendmail_attachment",$data,Array());
        }
      }
    }else{
      $result = $response->error;
    }
    return Array(
      "result"  => $result,
      "To"      => $to,
      "Cc"      => $cc,
      "email_id"=> $email_id
    );

  }







?>  