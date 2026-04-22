<?php
session_start();
include ("../config.php");

include ($config["rootPath"]."/func/mysql_connect.php");
include ($config["basePath"]."/func/func_revize.php");
include ($config["rootPath"]."/func/mysql.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["rootPath"]."/func/security.php");
include ($config["rootPath"]."/func/email.php");


//TRUNCATE TABLE revize_zavada;
//TRUNCATE TABLE revize;
//TRUNCATE TABLE revize_document;
//TRUNCATE TABLE revize_note;
//TRUNCATE TABLE revize_relationship
//UPDATE `revize` SET active=0 WHERE isDraft=0 and replacedBy is null and finished IS NOT NULL;


function AddRevizeNotes($eventid,$type,$newid){
    // Get Notes
    if ($type=="R"){
        $query = "Select * from ppmas.poznamka where typ='revize' AND iid=".$eventid;
    }else{
        $query = "Select * from ppmas.poznamka where typ='servis' AND iid=".$eventid;
    }
    $sql = DBConnection->prepare($query);
    $notes = SQL_SelectRows($sql);

    if($notes){
        foreach($notes as $note){
             $insertData = Array(
                    Array("i","revize_id",  $newid),
                    Array("s","text",       $note["poznamka"]),
                    Array("s","color",      "dark"),
                    Array("i","createdBy",  0),
                    Array("i","old_id",     $note["id"]),
                    Array("s","created",    $note["created"])
                );
                $sqlResult = SQL_Insert("revize_note",$insertData,$insertData);
        }
    }
}

function AddRevizeDocs($eventid,$type,$newid){
    $copyFailures = 0;
    // Get Notes
    if ($type=="R"){
        $query = "Select * from ppmas.dokument where typ='revize' AND iid=".$eventid;
    }else{
        $query = "Select * from ppmas.dokument where typ='servis' AND iid=".$eventid;
    }
    $sql = DBConnection->prepare($query);
    $docs = SQL_SelectRows($sql);

    if($docs){
        $oldPath = "/var/www/upload/";
        $newPath = "/var/www2/portal/files/revize/";

        foreach($docs as $doc){
            $file = GenerateAttachmentID("revize_document");
            $copy = copy($oldPath.$doc["filename"],$newPath.$file);
            $copyFailures = !$copy ? ($copyFailures+1) : $copyFailures;
            $insertData = Array(
                    Array("i","revize_id",  $newid),
                    Array("s","file",       $file),
                    Array("s","displayName",$doc["subor"]),
                    Array("i","contentType","application/octet-stream"),
                    Array("i","old_id",     $doc["id"]),
                    Array("i","filesize",filesize($newPath.$file)+0)
                );
                $sqlResult = SQL_Insert("revize_document",$insertData,$insertData);
            
        }
    }
    return $copyFailures;
}

function LookUpSupplierContact($name,$email,$phone){
    $query = "Select supplier_contact_id from supplier_contact where name LIKE ? AND email like ? AND phone like ?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("sss",$name,$email,$phone);
    return SQL_SelectValue($sql);
}

function LookupSupplierContactByID($id){
    $query = "Select supplier_contact_id from supplier_contact where old_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectValue($sql);
}




?>
<!DOCTYPE html>
<html lang="en">
  <head>
   <?php require_once("../header.php");?>


<?php
echo "<table class='table compact border cell-border'>";
$showArray = Array("key","recordID","eventid","ReplaceBy","recordID","oid","did","kid","start","deadline","finished","subject_id","revize_template_id","supplier_id","supplier_contact_id","newRevizeID","noteCount", "docCount","previousId");
echo "<tr>";
echo "<th>Template ID</th><th>CountNew</th><th>Old IDs</th><th>Data</th>";

echo "</tr>";
$first = true;

$query = "Select * from ppmas.revize_ciselnik";
$sql = DBConnection->prepare($query);
$masterRows = SQL_SelectRows($sql);


$query = "Select * from ppmas2.revize_template WHERE revize_template_id=".$_GET["id"];
//$query = "Select * from ppmas2.revize_template";

$sql = DBConnection->prepare($query);
$tplRows = SQL_SelectRows($sql);


foreach ($tplRows as $tpl){
    $oids = explode(",",$tpl["old_id"]);
    echo "<tr><td>".$tpl["old_id"]."</td>";
    echo "<td>".sizeof($oids)."</td>";
    echo "<td>".implode(",",$oids)."</td>";
    echo "<td>";
    echo "<table>";
    foreach ($oids as $oid){
        echo "<tr><td>".$oid."</td><td width='300'>";
        preg_match('/^(\d+)([A-Za-z]+)$/', $oid, $matches);
        $number = $matches[1]; // "2"
        $letter = $matches[2]; // "S"

        If ($letter == "R"){
             $query ="SELECT rc.nazev, dk.*, d.ic as 'orgIC', d.nazev as 'orgName', r.revid as 'recordID', r.oid, r.nazev, ru.eventid, ru.did, ru.kid, ru.start, ru.deadline, ru.finished, ru.zavada, ru.zavada_popis,
                        s.subject_id,'".$tpl["revize_template_id"]."' as 'revize_template_id',sc.supplier_contact_id, rr.id as 'newRevizeID',
                        (Select su.supplier_id from ppmas2.supplier su WHERE su.ic=d.ic GROUP BY su.ic) as 'supplier_id',
                        (Select count(*) from ppmas.poznamka p WHERE p.typ='revize' and p.iid=ru.eventid) as 'noteCount',
                        (Select count(*) from ppmas.dokument p WHERE p.typ='revize' and p.iid=ru.eventid) as 'docCount'
                FROM ppmas.revize r 
                JOIN ppmas.revize_udalost ru ON ru.revid=r.revid
                JOIN ppmas.dodavatele d ON d.id=ru.did
                JOIN ppmas.dodavatele_kontakt dk ON dk.id=ru.kid
                JOIN ppmas.objekt o ON o.oid=r.oid AND o.active=1
                JOIN ppmas.revize_ciselnik rc ON rc.id=r.sablonaID
                LEFT JOIN ppmas2.supplier_contact sc ON sc.old_id=ru.kid
                LEFT JOIN ppmas2.subject s ON s.internal_id=r.oid
                LEFT JOIN ppmas2.revize rr ON rr.old_id=CONCAT('R',ru.eventid)
            WHERE r.sablonaID=".$number."
            ORDER BY subject_id, recordID, eventid";

          
        }
        if($letter == "S"){
            $query ="SELECT rc.nazev, dk.*, d.ic as 'orgIC', d.nazev as 'orgName', r.id as 'recordID', r.oid, r.nazev, ru.eventid, ru.did, ru.kid, ru.start, ru.deadline,ru.finished, ru.zavada, ru.zavada_popis,
                        s.subject_id,'".$tpl["revize_template_id"]."' as 'revize_template_id',sc.supplier_contact_id, rr.id  as 'newRevizeID',
                        (Select su.supplier_id from ppmas2.supplier su WHERE su.ic=d.ic GROUP BY su.ic) as 'supplier_id',
                        (Select count(*) from ppmas.poznamka p WHERE p.typ='servis' and p.iid=ru.eventid) as 'noteCount',
                        (Select count(*) from ppmas.dokument p WHERE p.typ='servis' and p.iid=ru.eventid) as 'docCount'
                FROM ppmas.servis r 
                JOIN ppmas.servis_udalost ru ON ru.sid=r.id
                JOIN ppmas.dodavatele d ON d.id=ru.did
                JOIN ppmas.dodavatele_kontakt dk ON dk.id=ru.kid
                JOIN ppmas.objekt o ON o.oid=r.oid AND o.active=1
                JOIN ppmas.servis_ciselnik rc ON rc.id=r.sablonaID
                LEFT JOIN ppmas2.supplier_contact sc ON sc.old_id=ru.kid
                LEFT JOIN ppmas2.subject s ON s.internal_id=r.oid
                LEFT JOIN ppmas2.revize rr ON rr.old_id=CONCAT('S',ru.eventid)
            WHERE r.sablonaID=".$number."
            ORDER BY subject_id, recordID, eventid";
        }
      
      echo $query;
      echo "</td><td>";
        $sql = DBConnection->prepare($query);
        $rows =  SQL_SelectRows($sql);
        echo "<table class='table compact border cell-border'>";
        echo "<tr>";
        foreach($showArray as $x){
            echo "<th>".$x."</th>";
        }
        echo "</tr>";
        
        foreach($rows as $k=>$r){
        
            if ($revizeID != $r["recordID"]){
                $revizeID = $r["recordID"];
                $replacedBy=null;
                $isStart = true;
                echo "<tr><td colspan='4' class='bg-grey'></td></tr><tr>";
                $insertData = Array(
                    Array("i","subject_id",             $r["subject_id"]),
                    Array("i","template_id",            $r["revize_template_id"])
                );
                $sqlResult = SQL_InsertNoCreatedBy("revize_relationship",$insertData,Array());
                $relationshipId = $sqlResult->insert_id;
            }else{
                $isStart = false;
                echo "<tr>";
            }

            //if ($r["subject_id"]!=125) continue;

       
        
        
        foreach($showArray as $x){

            if ($x  == "key"){
                $start = $isStart ? "1":"0";
                echo  "<td>".$k." - ".$start."</td>";
                continue;
            }
           

            $color = "";
            $data = "";
            if ($x == "supplier_contact_id"){
                if ($r["supplier_contact_id"]==""){
                    if ($r["supplier_id"]==""){
                        $color = "purple";
                    }else{
                        $insertData = Array(
                            Array("s","name",    $r["jmeno"]),
                            Array("s","phone",   $r["telefon"]),
                            Array("s","email",   $r["email"]),
                            Array("i","supplier_id",    $r["supplier_id"]),
                            Array("i","old_id",    $r["kid"])
                        );
                        $sqlResult = SQL_Insert("supplier_contact",$insertData,$insertData);
                        if ($sqlResult->error == ""){
                            $supplier_contact_id = $sqlResult->insert_id;
                            $r["supplier_contact_id"] = $supplier_contact_id;
                            $color = "steel";
                        }else{
                            $color = "lime";
                           // $supplier_contact_id_search =LookUpSupplierContact($r["jmeno"],$r["email"],$r["telefon"]);
                          $supplier_contact_id = LookupSupplierContactByID($r["kid"]);
                          $r[$x] = $supplier_contact_id;
                           // $r["supplier_contact_id"]= $supplier_contact_id_search ? $supplier_contact_id_search : "";
                        }
                        $data = $supplier_contact_id;
                    
                        
                    }
                }
            }

            if ($x == "ReplaceBy"){
                $replacedBy =  (array_key_exists($k+1,$rows) && $r["subject_id"]==$rows[$k+1]["subject_id"] && $r["recordID"]==$rows[$k+1]["recordID"]) ? $rows[$k+1]["eventid"] : null;
                echo  "<td>".$replacedBy."</td>";
                continue;
            }

            if ($x == "newRevizeID"){
                if ($r["newRevizeID"]==""){
                    if ($r["subject_id"]!="" && $r["revize_template_id"]!="" && $r["supplier_id"]!="" && $r["supplier_contact_id"]!=""){
                        // Mame data, vlozime revizi
                        $validFrom = $r["start"]!="" ? $r["start"] : $r["deadline"];

                        // Pokud mame poznamky v neukoncene revizi - zalozime jako

                        $insertData = Array(
                            Array("i","subject_id",                     $r["subject_id"]),
                            Array("i","template_id",                    $r["revize_template_id"]),
                            Array("i","supplier_id",                    $r["supplier_id"]),
                            Array("i","relationship_id",                $relationshipId),
                            Array("i","supplier_contact_id",            $r["supplier_contact_id"]),
                            Array("i","replacedBy",                     $replacedBy),
                            Array("i","isDraft",                        0),
                            Array("s","validFrom",                      $validFrom),
                            Array("s","validTill",                      $r["deadline"]),
                            Array("s","old_id",                         $letter.$r["eventid"]),
                        );
                        if ($r["finished"]!=""){
                            array_push($insertData, Array("s","finished",@$r["finished"]));
                        }

                        $sqlResult = SQL_Insert("revize",$insertData);
                        $newRevizeID = @$sqlResult->insert_id;

                      
                        $data = $newRevizeID;
                        $color="orange";

                        
                        


                        // Posledni zaznam
                        if ($r["finished"]==""){
                            $date1 = new DateTime("now");
                            $date2 = new DateTime($r["deadline"]);
                            $interval = $date1->diff($date2);
                            // existuje poznamka nebo dokument -> zacneme proces obnovy
                            $days = $interval->invert==1 ? -1*$interval->days : $interval->days;
                            if ($days<30 && ($r["noteCount"]>0 || $r["docCount"]>0)){
                                    $insertData = Array(
                                        Array("i","subject_id",             $r["subject_id"]),
                                        Array("i","template_id",            $r["revize_template_id"]),
                                        Array("i","supplier_id",            $r["supplier_id"]),
                                        Array("i","supplier_contact_id",    $r["supplier_contact_id"]),
                                        Array("i","relationship_id",        $relationshipId),
                                        Array("i","isDraft",                1),
                                        Array("s","lastUpdate",             date("Y-m-d H:i:s") ),
                                        Array("s","order_date",             date("Y-m-d")),
                                        Array("s","order_confirm_date",     date("Y-m-d H:i:s")),
                                        Array("s","supplier_confirm_date",  date("Y-m-d H:i:s"))
                                    );
                                    $sqlResult = SQL_Insert("revize",$insertData); 
                                    revizeAddNote($newRevizeID,"Byl spuštěn proces obnovy (ID: ".$sqlResult->insert_id.")","green");
                                    revizeAddNote($sqlResult->insert_id,"Zahájení procesu obnovy (Původní ID: ".$newRevizeID.")","green");
                                    $color = $sqlResult->insert_id > 0 ? "yellow" : $color;
                                    
                                    $recordId = ($isStart == true) ? $r["eventid"] : $rows[$k-1]["eventid"];
                                    $eventIndex = $k;
                                    // Poznamky
                                    AddRevizeNotes($rows[$eventIndex]["eventid"],$letter,$sqlResult->insert_id);
                                    //Dokumenty
                                    $docs = AddRevizeDocs($rows[$eventIndex]["eventid"],$letter,$sqlResult->insert_id);
                                    $color = ( $docs> 0)? "amber": $color;
                                    //Zavady
                                    if($rows[$eventIndex]["zavada"]>1){
                                        $insertData = Array(Array("i","revize_id", $sqlResult->insert_id),Array("i","failure_type", $rows[$eventIndex]["zavada"]-1),Array("s","failure_text", $rows[$eventIndex]["zavada_popis"]));
                                        $sqlResult = SQL_Insert("revize_zavada",$insertData);
                                    }
                            }else{
                                AddRevizeNotes($r["eventid"],$letter,$newRevizeID);
                                AddRevizeDocs($r["eventid"],$letter,$newRevizeID);
                           }
                            
                        }

                        $recordId = ($isStart == true) ? $r["eventid"] : $rows[$k-1]["eventid"];
                        $eventIndex = ($isStart == true) ? $k : $k-1;
                        // Poznamky
                        AddRevizeNotes($rows[$eventIndex]["eventid"],$letter,$newRevizeID);
                        //Dokumenty
                        $docs = AddRevizeDocs($rows[$eventIndex]["eventid"],$letter,$newRevizeID);
                        $color = ( $docs> 0)? "amber": $color;
                        //Zavady
                        if($rows[$eventIndex]["zavada"]>1){
                            $insertData = Array(Array("i","revize_id",    $newRevizeID),Array("i","failure_type", $rows[$eventIndex]["zavada"]-1),Array("s","failure_text", $rows[$eventIndex]["zavada_popis"]));
                            $sqlResult = SQL_Insert("revize_zavada",$insertData);
                        }
                            
                        

                    }else{
                        $color = "pink";
                        $data = $r["subject_id"].",".$r["revize_template_id"].",".$r["supplier_id"].",".$r["supplier_contact_id"];
                    }   
                }else{

                    $color = "green";
                }
            }

            if ($x == "docCount"){
                $data = $r["docCount"];
            }

            if ($x == "previousId"){
                $data = $recordId;
            }
           
            $data = $data=="" ? $r[$x] : $data;
            if ($x=="did"){
                echo "<td class='bg-".$color."'>".$data." | <small>".$r["orgName"]."</small><br/><small>".$r["orgIC"]."</small></td>";
            }elseif($x=="supplier_id"){
                echo $data =="" ? "<td class='bg-red'></td>" : "<td class='bg-green'>".$data."</td>";
            }elseif($x=="supplier_contact_id"){
                echo $data =="" ? "<td class='bg-red'></td>" : "<td class='bg-green'>".$data."</td>";
            }else{
                echo "<td class='bg-".$color."'>".$data."</td>";
            }
            
            $data = "";
        }
        echo "</tr>";
        }
        echo "</table></td></tr>";
        echo "</td></tr>";
    }
    echo "</td></tr></table>";
    
}
echo "</td></tr></table>";





?>