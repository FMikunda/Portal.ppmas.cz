<?php
session_start();
include ("../config.php");

include ($portal["rootPath"]."/func/mysql_connect.php");
include ($portal["rootPath"]."/func/mysql.php");
include ($portal["rootPath"]."/func/email.php");



//TRUNCATE TABLE doc_dokument;
//TRUNCATE TABLE doc_attachment;
//UPDATE `revize` SET active=0 WHERE isDraft=0 and replacedBy is null and finished IS NOT NULL;



function AddDocs($doctype, $oldid, $newid){
    $query = "Select d.*, u.id as 'newuserid'  from ppmas.dokument d LEFT JOIN ppmas2.users u ON u.uid=d.createdby where d.typ='smlouva' AND d.iid=".$oldid;
    $sql = DBConnection->prepare($query);
    $docs = SQL_SelectRows($sql);
    $files=0;
    $copyFailures=0;

    if($docs){
        $oldPath = "/var/www/upload/";
        $newPath = "/var/www2/portal/files/dokumenty/";

        
        foreach($docs as $doc){
            $file = GenerateAttachmentID("doc_attachment");
            $copy = copy($oldPath.$doc["filename"],$newPath.$file);
            $files++;
            $copyFailures = (!file_exists($newPath.$file)) ? $copyFailures++ : $copyFailures;
            
            $insertData = Array(
                    Array("i","item_id",  $newid),
                    Array("s","document_type",$doctype),
                    Array("s","file",       $file),
                    Array("s","displayName",$doc["subor"]),
                    Array("i","contentType","application/octet-stream"),
                    Array("i","old_id",     $doc["id"]),
                    Array("i","createdBy",  $doc["newuserid"]),
                    Array("s","created",     $doc["created"]),
                    Array("i","filesize",@filesize($newPath.$file)+0)
                );
                $sqlResult = SQL_Insert("doc_attachment",$insertData,$insertData);
        }
    }
    return count($docs).":".$files.":".$copyFailures;;
}


?>
<!DOCTYPE html>
<html lang="en">
  <head>
   <?php require_once("../header.php");?>


<?php
echo "<table class='table compact border cell-border'>";
echo "<th>old id </th>";
echo "<th>objekt</th>";
echo "<th>nazev </th>";
echo "<th>ReportDate</th>";
echo "<th>Vlozeno</th>";
echo "<th>Vlozil</th>";
echo "<th>Doc</th>";

// update smlouva set dodafvaleIC_tmp=NULL;
// update smlouva set dodavatelIC_tmp=LPAD(dodavatelIC,8,'0');




$query = "SELECT sm.*, smc.new_id as 'smlouva_type_id',s.subject_id, u.id as 'newuserid',su.supplier_id,  u.displayName, dd.smlouva_id, smc.nazev as 'smlouva_name'
            FROM ppmas.smlouva sm 
            JOIN ppmas2.subject s ON s.internal_id=sm.oid AND s.active=1 
            JOIN ppmas.smlouva_ciselnik smc ON smc.nazev=sm.nazev
            LEFT JOIN ppmas2.users u ON u.uid=sm.createdby
            LEFT JOIN ppmas2.doc_smlouva dd ON dd.old_id=sm.id
            LEFT JOIN ppmas2.supplier su ON su.ic=sm.dodavatelIC";
$sql = DBConnection->prepare($query);
$rows = SQL_SelectRows($sql);


foreach ($rows as $k=>$r){
    $docs = "";
    if ($r["subject_id"]>0){
         if ($r["smlouva_id"]==""){


                $state = ($r["validtill"]!="" && $r["validtill"]<Date("Y-m-d")) ? 0 : 1;

                $insertData = Array(
                    Array("i","subject_id",       $r["subject_id"]),
                    Array("i","smlouva_type_id",  $r["smlouva_type_id"]),
                    Array("i","supplier_id",      $r["supplier_id"]),
                    Array("s","valid_from",       $r["validfrom"]),
                    Array("s","valid_till",       $r["validtill"]),
                    Array("s","notice_period",    $r["vypoved"]),
                    Array("s","smlouva_name",     $r["smlouva_name"]),
                    Array("i","old_id",           $r["id"]),
                    Array("i","state",            $state),
                    Array("s","created",          $r["created"]),
                    Array("i","createdBy",        $r["newuserid"])
                );
                $sqlResult = SQL_Insert("doc_smlouva",$insertData,$insertData);
                if ($sqlResult->error == ""){
                    $color = "green";
                    $document_id = $sqlResult->insert_id;
                    $docs = AddDocs('S',$r["id"],$document_id);
                    $result = explode(":",$docs);
                    if ($result[1]==0){
                        $color = "pink";
                    }else{
                        $color = $result[2]>0 ? "orange"  : "green";
                    }
                }else{
                    $color = "red";
                }
        }else{
            $color = "lime";
        }
    }else{
        $color = "crimson";
    }
        

    echo "<tr class='bg-".$color."'>
                <td>".$r["id"]."</td>
                <td>".$r["subject_id"]."</td>
                <td>".$r["nazev"]."</td>
                <td>".$r["validfrom"]."</td>
                <td>".$r["created"]."</td>
                <td>".$r["createdby"]."</td>
                <td>".$docs."</td>
            </tr>";
        
}

?>