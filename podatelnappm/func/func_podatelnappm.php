<?php
function PodatelnaPPMGetEmailByMessageId($messageId){
    $query = "SELECT id from podatelna_ppm_email_inbox WHERE messageId=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("s",$messageId);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function podatelnaPPMListState($id,$showAll = 0){
    $query = "Select * from podatelna_ppm_invoice_state ORDER BY id";
    $rows = SQL_SelectRowsByQuery($query,MYSQLI_ASSOC);
    echo  $showAll == 0 ? "" : "<OPTION value=\"\"> -- všechno --</OPTION>";
    foreach($rows as $k){
      $selected = $id == $k["id"] ? "SELECTED" : "";
      echo "<OPTION value=\"".$k["id"]."\" ".$selected.">".$k["stavName"]."</OPTION>\n";
    }
}

Function PodatelnaPPMListDruh($id,$showAll = 0){
    $query = "Select * from podatelna_ppm_invoice_druh ORDER BY poradi";
    $rows = SQL_SelectRowsByQuery($query,MYSQLI_ASSOC);
    echo  $showAll == 0 ? "" : "<OPTION value=\"\"> -- všechno --</OPTION>";
    foreach($rows as $k){
      $selected = $id === $k["id"] ? "SELECTED" : "";
      echo "<OPTION value=\"".$k["id"]."\" ".$selected.">".$k["name"]."</OPTION>\n";
    }
  }

  function PodatelnaPPMListFiscalYear($id,$showAll = 0){
    $min = "2015";
    $max = Date("Y")+1;
    echo  $showAll == 0 ? "" : "<OPTION value=\"\"> -- všechno --</OPTION>";
    for($i = $max; $i>=$min; $i--){
        $selected = $id == $i ? "SELECTED" : "";
        echo "<OPTION value=\"".$i."\" ".$selected.">".$i."</OPTION>\n";
    }
}

function PodatelnaPPMGetEmailsToProcess(){
    $query = "SELECT i.*, IFNULL(i.processedDateTime,i.receivedDateTime) as 'lastUpdate', s.name as 'stateName', s.icon as 'stateIcon', s.color as 'stateColor',s.waitingResponse as 'stateWaitingResponse', s.unprocessed,
                (Select count(*) from podatelna_ppm_email_attachment a where a.emailId=i.id) as 'attachmentCount',
                (Select JSON_ARRAYAGG(JSON_OBJECT('attachmentId',a.id,'type',a.type,'name',t.name,'color',t.color,'colorText',t.colorText,'icon',t.icon)) from podatelna_ppm_email_attachment a JOIN podatelna_ppm_email_attachment_type t ON t.id=a.type WHERE a.emailId=i.id) as 'attachmentList'
                FROM podatelna_ppm_email_inbox i 
                JOIN podatelna_ppm_email_state s ON i.state=s.id AND s.unprocessed=1
                ORDER BY lastUpdate DESC";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql,MYSQLI_BOTH);
}

function PodatelnaPPMGetAttachmentsToProcess(){
  $filter = PodatelnaPPMFilterGetQuery("a");
  $sqlCondition = count($filter["condition"])>0 ? " AND ".join(" AND ",$filter["condition"]) : "";

  $query = "SELECT a.id,a.emailId,a.state,a.type, a.name as 'attachmentFileName', a.contentType, s.name as 'stateName',s.icon as 'stateIcon', s.color as 'stateColor', s.allowManual,
                  t.name as 'typeName', t.icon as 'typeIcon', t.colortext as 'typeColorText', i.senderEmail, i.subject, i.bodyPreview, i.receivedDateTime,
                  r.statusCode as 'requestStatusCode', r.response as 'requestResponse',timestampdiff(MINUTE,r.created,NOW()) as 'requestAge', 
                  IF(timestampdiff(MINUTE,r.created,NOW())>10 AND r.responseDateTime IS NULL,1,0) as 'requestDelayed', a.pages, a.processedDateTime, a.processedBy, a.note
              FROM podatelna_ppm_email_attachment a
              JOIN podatelna_ppm_email_attachment_type t ON a.type=t.id AND t.processAtt=1
              JOIN podatelna_ppm_email_attachment_state s ON s.id=a.state AND s.isProcessed=0
              JOIN podatelna_ppm_email_inbox i ON a.emailId=i.id
              LEFT JOIN podatelna_ppm_invoice_extract_request r ON r.id=a.requestId
              WHERE 1=1 ".$sqlCondition." 
              ORDER BY processedDateTime DESC";
  $sql = DBConnection->prepare($query);
  if (count($filter["values"])>0){
      $sql->bind_param(join("",$filter["valueTypes"]), ...$filter["values"]);
  }
  return SQL_SelectRows($sql,MYSQLI_BOTH);
}

function PodatelnaPPMFilterGetQuery($prefix=""){
  $filter = Array(    "state"         =>Array("field"=>"state",       "type"=>"i","operand"=>"="),
                      "processedBy"   =>Array("field"=>"processedBy", "type"=>"s","operand"=>"="),
                      "approver"      =>Array("field"=>"approver",    "type"=>"i","operand"=>"="),
                  );
  $values = $valueTypes = $condition = Array();
  parse_str($_SERVER["QUERY_STRING"], $arguments);
  $prefix = $prefix=="" ? "" : $prefix.".";
  foreach($arguments as $name => $value){
      if (array_key_exists($name,$filter)){
          $valueList      = explode("|",$value);
          $value          = @count($valueList)==2 ? $valueList[0] : $value;
          $condition[]    = $prefix."".$filter[$name]["field"]. ' '.$filter[$name]["operand"].' ?';
          $values[]       = $filter[$name]["operand"] == "LIKE" ? "%".$value."%" : $value;
          $valueTypes[]   = $filter[$name]["type"];
      }
  }
  return Array("values"=>$values,"condition"=>$condition,"valueTypes"=>$valueTypes);
}


function PodatelnaPPMGetEmailStates(){
    $query = "Select * from podatelna_ppm_email_state";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);
}

function PodatelnaPPMGetAttachmentStates(){
  $query = "Select * from podatelna_ppm_email_attachment_state";
  $sql = DBConnection->prepare($query);
  return SQL_SelectRows($sql);
}

function PodatelnaPPMGetEmailAttachments($id){
  $query = "SELECT a.*,t.name as 'typeName', t.icon as 'typeIcon', t.color as 'typeColor',t.colorText as 'typeColorText' ,s.name as 'stateName', s.icon as 'stateIcon', s.color as 'stateColor', a.invoiceId
              FROM podatelna_ppm_email_attachment a 
              JOIN podatelna_ppm_email_attachment_type t ON a.type=t.id
              LEFT JOIN podatelna_ppm_email_attachment_state s ON a.state=s.id
              WHERE a.emailId=? order by a.type";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$id);
  return SQL_SelectRows($sql,MYSQLI_BOTH);
}

function PodatelnaPPMGetEmail($id){
  $query = "SELECT i.*,s.name as 'stateName', s.icon as 'stateIcon', s.color as 'stateColor',s.waitingResponse, s.unprocessed,
              (Select JSON_ARRAYAGG(JSON_OBJECT('attachmentId',a.id,'attachmentName',a.name,'state',a.state,'name',s.name,'color',s.color,'icon',s.icon)) from podatelna_ppm_email_attachment a JOIN podatelna_ppm_email_attachment_state s ON s.id=a.state WHERE a.emailId=i.id) as 'attachmentList'
              FROM podatelna_ppm_email_inbox i 
              JOIN podatelna_ppm_email_state s ON s.id=i.state
              WHERE i.id=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$id);
  return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function PodatelnaPPMGetEmailAttachmentById($id){
  $query = "SELECT a.*,t.name as 'typeName', t.icon as 'typeIcon', t.color as 'typeColor',t.colorText as 'typeColorText' ,s.name as 'stateName', s.icon as 'stateIcon', s.color as 'stateColor', s.allowManual as 'stateAllowManual',
              (SELECT count(id) from podatelna_ppm_invoice_attachment ia WHERE ia.attachment_id=a.id group by ia.attachment_id) as 'attInUse'
                  FROM podatelna_ppm_email_attachment a 
                  JOIN podatelna_ppm_email_attachment_type t ON a.type=t.id
                  LEFT JOIN podatelna_ppm_email_attachment_state s ON a.state=s.id
                  WHERE a.id=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$id);
  return SQL_SelectRow($sql);
}

function PodatelnaPPMGetEmailByAttachmentId($id){
  $query = "SELECT i.*,s.name as 'stateName', s.icon as 'stateIcon', s.color as 'stateColor',s.waitingResponse, s.unprocessed,
                 (Select JSON_ARRAYAGG(JSON_OBJECT('attachmentId',a.id,'attachmentName',a.name,'state',a.state,'name',s.name,'color',s.color,'icon',s.icon)) from podatelna_ppm_email_attachment a JOIN podatelna_ppm_email_attachment_state s ON s.id=a.state WHERE a.emailId=i.id) as 'attachmentList'
                  FROM podatelna_ppm_email_attachment a
                  JOIN podatelna_ppm_email_inbox i ON i.id=a.emailId
                  JOIN podatelna_ppm_email_state s ON s.id=i.state
                  WHERE a.id=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$id);
  return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function PodatelnaPPMGetAttachmentOptions($att){
  $options = Array();
      if (is_array($att)){
          if ($att["attInUse"]>0){
              // zadna akce neni k dispozici
          }else{
              if ($att["state"]!=99){
                  if ($att["contentType"] =="application/octet-stream" || $att["contentType"] =="application/pdf"){
                      $options["auto"]=1;
                      $options["manual"]=1;
                      $options["keep"]=1;
                      $options["ignore"]=1;
                  }else{
                      $options["manual"]=1;
                      $options["keep"]=1;
                      $options["ignore"]=1;
                  }
              }
          }
          $options["showStatus"] = $att["type"]==10 ? "" : "<h3 class='mt-1 fg-".$att["typeColorText"]." text-light'><span class='icon mif-".$att["typeIcon"]." '></span> ".$att["typeName"]."<h3>" ;
      }
      return $options;
  }

  function PodatelnaPPMCreateExtractRequest($attachmentId,$type,$extractModel = null){
    $insertData = Array(Array("s","extractModel",$extractModel),Array("s","requestType",$type), Array("i","attachmentId",$attachmentId));
    $insertResult = SQL_Insert("podatelna_ppm_invoice_extract_request",$insertData);
    if ($insertResult->error==""){
        $updateData = Array(Array("i","requestId",$insertResult->insert_id));
        $updateResult = SQL_Update("podatelna_ppm_email_attachment",$attachmentId,$updateData);
    }
    return $insertResult->insert_id;
}

function PodatelnaPPMGetEmailUnprocessedAttachments($id){
  $query = "SELECT IFNULL(count,0) as 'count' FROM (Select count(*) as 'count' from podatelna_ppm_email_attachment a WHERE a.emailId=? and a.type=10) as a;";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$id);
  return SQL_SelectValue($sql);

}

function PodatelnaPPMShowFilterTags(){
  $allowed = Array("state","processedBy","approver","subject_id","toProcess");
  $nameList = Array("state"=>"Stav","processedBy"=>"Zpracovatel","approver"=>"Schvalovatel","toProcess"=>"Faktury ke zpracování");
  parse_str($_SERVER["QUERY_STRING"], $arguments);
  foreach($arguments as $name =>$value){
      $tmparg = $arguments;
      $valueList = explode("|",$value);
      $showValue = count($valueList)==2 ? $valueList[1] : $value;
      if (in_array($name,$allowed)){
          unset($tmparg[$name]);
          echo "<code class=' place-left ml-1 bg-lightPink fg-white'><strong>".$nameList[$name]."</strong> = ".$showValue." <a href=\"".$_SERVER["SCRIPT_NAME"]."?".http_build_query($tmparg)."\"><span class='ml-1 mif-cancel fg-red'></span></a></code>";
      }
  }
}

function PodatelnaPPMGetInvoiceBasicById($id){
  $query = "Select i.*, su.name as 'vendorName' from podatelna_ppm_invoice i JOIN supplier su ON su.supplier_id=i.vendorId WHERE i.id=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$id);
  return SQL_SelectRow($sql);
}

function PodatelnaPPMGetInvoiceExractData($id){
  $query = "SELECT r.statusCode, r.response ,d.* FROM podatelna_ppm_invoice_extract_request r LEFT JOIN podatelna_ppm_invoice_extract_data d ON d.requestId=r.id WHERE r.id=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$id);
  return SQL_SelectRow($sql);
}

function PodatelnaPPMInvoiceExtractSubjectLookup($customerId){
  if ($customerId){
    $query = "SELECT subject_id from subject WHERE id_num LIKE ?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("s",$customerId);
    return SQL_SelectRow($sql);
  }else{
    return false;
  }
  
}

function PodatelnaPPMGetExtractScore($score){
  global $podatelnaPPM;
  foreach ($podatelnaPPM["extractScoreTable"]  as $k=>$v){
      if ($score*100 >= $k){
          return $podatelnaPPM["extractScoreTable"][$k];
      }
  }
  return end($podatelnaPPM["extractScoreTable"]);
}

function PodatelnaPPMGetAvailableDraftId($subject_id, $fiscalYear){
  // druh_id 99 = Draft
  $query = "Select IFNULL((Select MAX(lastIndex)+1 FROM `podatelna_ppm_invoice_lastindex` WHERE subject_id=? AND fiscalYear=? AND druh_id=99),1) as 'lastIndex'";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("ii",$subject_id,$fiscalYear);
  $result = SQL_SelectRow($sql);
  return $result["lastIndex"];
}

function PodatelnaPPMUpdateAvailableDraftId($subject_id,$fiscalYear,$lastIndex){
  $insertData = Array(
      Array("i","subject_id",      $subject_id),
      Array("i","fiscalYear",     $fiscalYear),
      Array("i","druh_id",           "99"),
      Array("i","lastIndex",         $lastIndex)
  );
  $updateData = Array(  Array("i","lastIndex",$lastIndex));
  $insertResult = SQL_Insert("podatelna_ppm_invoice_lastindex",$insertData,$updateData);
  return $insertResult;
}

function PodatelnaPPMAddBankAccountFromInvoice($id){
  $query = "INSERT INTO supplier_bankaccount  (supplier_id,prefix,account,bankCode) SELECT vendorId,bankAccountPrefix,bankAccountNumber,bankAccountCode from podatelna_ppm_invoice WHERE id=".$id." ON DUPLICATE KEY UPDATE supplier_bankaccount.id=supplier_bankaccount.id;";
  $data = SQL_UpdateByQuery($query);
}

function PodatelnaPPMGetInvoiceDuplcityByKeys($vendorId,$variableSymbol,$invoiceDate,$dueDate,$druh_id){
  $query = "Select * from podatelna_ppm_invoice WHERE vendorId=? AND variableSymbol=? AND invoiceDate=? AND dueDate=? AND druh_id=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("ssssi",$vendorId,$variableSymbol,$invoiceDate,$dueDate,$druh_id);
  $data = SQL_SelectRow($sql,MYSQLI_ASSOC);
  return ($data) ? $data : Array(); // Return empty array if no data
}

function PodatelnaPPMGetInvoiceEmailAttachments($invoice_id){
  // Email attachments available for Invoice
  $query = "Select a1.* from podatelna_ppm_email_attachment a JOIN podatelna_ppm_email_attachment a1 ON a1.emailId=a.emailId AND a1.type=90 WHERE a.invoiceId=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$invoice_id);
  return SQL_SelectRows($sql);
}

function PodatelnaPPMGetInvoiceAttachmentsIds($invoice_id){
  // Seznam IDcek priloh - pro porovnani se seznamem priloh (form_invoice_attachment)
  $query = "Select attachment_id as 'id' from podatelna_ppm_invoice_attachment WHERE invoice_id=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$invoice_id);
  $data = SQL_SelectRows($sql,MYSQLI_NUM);
  $atts = Array();
  if($data){
      foreach ($data as $k=>$v){
          array_push($atts,$v[0]);
      }
  }
  return $atts;
}

function PodatelnaPPMGetInvoiceAttachments($id){
  $query = "Select * from podatelna_ppm_invoice_attachment WHERE invoice_id=? ORDER BY isPrimary DESC, isConfirmation DESC, created DESC";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$id);
  return SQL_SelectRows($sql);
}

function PodatelnaPPMGetInvoiceAttachmentById($id){
  $query = "Select * from podatelna_ppm_invoice_attachment WHERE id=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$id);
  return SQL_SelectRow($sql);
}

function PodatelnaPPMGetRequestsForPowerAutomate($limit = 5){
    
  $query = "SELECT r.id, r.attachmentId, r.email_id, r.requestType, r.extractModel, a.file, a.name, a.contentType, a.pages
              FROM podatelna_ppm_invoice_extract_request r 
              LEFT JOIN podatelna_ppm_email_attachment a ON a.id=attachmentId
              WHERE r.processedDateTime IS NULL
              ORDER BY r.created LIMIT 0,".$limit;
  $sql = DBConnection->prepare($query);
  return SQL_SelectRows($sql,MYSQLI_BOTH);
}

function PodatelnaPPMUpdateExtractRequest($requestId,$result,$attachmentId = null){
  // Aktualizace pozadavku
  $updateData = Array( Array("s","processedDateTime",date("Y-m-d H:i:s")),   Array("i","statusCode",$result["code"]),   Array("s","response",$result["message"]) );
  $updateResult = SQL_Update("podatelna_ppm_invoice_extract_request",$requestId,$updateData);
  //Aktualizace prilohy
  if ($attachmentId !=null || $arrachmentId==""){
      $updateData = Array(    Array("i","state",$result["state"]),   Array("i","requestId",$requestId));
      $updateResult = SQL_Update("podatelna_ppm_email_attachment",$attachmentId,$updateData);
  }
}

function PodatelnaPPMGetInvoiceExtractRequestById($id){
  $query = "SELECT * from podatelna_ppm_invoice_extract_request WHERE id=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$id);
  return SQL_SelectRow($sql);
}

function PodatelnaPPMGetParsedDataForExtractRequest($request_id){
  $query = "SELECT d.customerId,d.vendorId,r1.id FROM `podatelna_ppm_invoice_extract_request` r 
              JOIN podatelna_ppm_invoice_extract_request r1 ON r1.attachmentId=r.attachmentId AND r1.requestType='parseInvoice'
              JOIN podatelna_ppm_invoice_extract_data d ON d.requestId=r1.id
              AND r.id=? ORDER BY r1.id DESC LIMIT 0,1";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$request_id);
  return SQL_SelectRow($sql);
}

function PodatelnaPPMParseBankAccount($input){
  $ucet = Array("prefix"=>"","number"=>"","code"=>"");
  // 1.Odstran pocatecni bordel - C.Uctu zacina cislem
  $bankAccount =preg_replace("/[^0-9-\/]/", "", $input); 

  //2. Rozloz retezec na casti
  preg_match('/^(([0-9]{0,6})-)?([0-9]{2,10})[\/| ]([0-9]{4})$/', $bankAccount, $parts);
  if ($parts){
      // 2 = predcisli, 3 = cislo uctu, 4 = kod banky
      $ucet["prefix"]= ($parts[2]=="" || $parts[2]==0) ? null : $parts[2];
      $ucet["number"]=$parts[3];
      $ucet["code"]=$parts[4];
  }
  return $ucet;
}

function PodatelnaPPMGetVendorsToMatch(){
  // Vsechny dodavatele - vynechat PPM
  $query = "SELECT s.ic,s.dic,s.name,s.extractModel,m.zalohyModel,m.zalohyText 
              FROM supplier s 
              LEFT JOIN supplier_extractmodel m ON m.model=s.extractModel
              WHERE s.ic!='27212149' AND s.active=1";
  $sql = DBConnection->prepare($query);
  return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function PodatelnaPPMSetVendorHitMatch($ic){
    $query = "UPDATE supplier SET invoice_hit_count=invoice_hit_count+1 WHERE ic='".$ic."' AND active=1";
    SQL_UpdateByQuery($query);
}

function PodatelnaPPMGetIcSubjects(){
  $query = "Select id_num,name from subject where active=1 AND id_num is NOT NULL";
  $sql = DBConnection->prepare($query);
  return SQL_SelectRows($sql);
}

function PodatelnaPPMGetSupplierExtractModel($model){
  $query = "Select * from supplier_extractmodel where model=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("s",$model);
  return SQL_SelectRow($sql);
}

function PodatelnaPPMGetEmailAttachmentByInvoiceId($id){
  $query = "SELECT a.*,t.name as 'typeName', t.icon as 'typeIcon', t.color as 'typeColor',t.colorText as 'typeColorText' ,s.name as 'stateName', s.icon as 'stateIcon', s.color as 'stateColor'
                  FROM podatelna_ppm_email_attachment a 
                  JOIN podatelna_ppm_email_attachment_type t ON a.type=t.id
                  LEFT JOIN podatelna_ppm_email_attachment_state s ON a.state=s.id
                  WHERE a.invoiceId=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$id);
  return SQL_SelectRow($sql);
}

function PodatelnaPPMGetInvoiceFullById($id){
    
  $query = "SELECT i.*,su.name as vendorName, d.name as druhName, date_format(i.invoiceDate,'%d.%c.%Y') as 'finvoiceDate', 
                  date_format(i.dueDate,'%d.%c.%Y') as 'fdueDate', st.stavName,st.stavIcon, st.stavColor, s.name as 'subjectName', s.internal_id as 'subjectInternalId',
                  CONCAT(FORMAT(i.totalAmount,2,'cs_CZ'),' Kč') as 'ftotalAmount', st.isDraft, st.allowApprovalReset, a.email_id, a.attachment_id as 'primaryAttachmentId', s.address_street
              FROM podatelna_ppm_invoice i 
              JOIN supplier su ON su.supplier_id=i.vendorId
              JOIN podatelna_ppm_invoice_attachment a ON a.invoice_id=i.id AND a.isPrimary=1
              JOIN podatelna_ppm_invoice_state st on st.id=i.state
              LEFT JOIN podatelna_ppm_invoice_druh d ON d.id = i.druh_id
              JOIN subject s ON s.subject_id=i.subject_id 
              WHERE i.id=?";
  $sql = DBConnection->prepare($query);
  $sql->bind_param("i",$id);
  return SQL_SelectRow($sql);
}




?>