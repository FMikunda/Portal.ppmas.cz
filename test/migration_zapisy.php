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
    $query = "Select d.*, u.id as 'newuserid'  from ppmas.dokument d LEFT JOIN ppmas2.users u ON u.uid=d.createdby where d.typ='zapis' AND d.iid=".$oldid;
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
echo "<th>ZapisDate</th>";
echo "<th>Vlozeno</th>";
echo "<th>Vlozil</th>";
echo "<th>Doc</th>";


$query = "SELECT r.*, rc.nazev ,s.subject_id, u.id as 'newuserid', u.displayName  , dd.zapis_id
            FROM ppmas.zapis r 
            JOIN ppmas2.subject s ON s.internal_id=r.oid AND s.active=1 
            JOIN ppmas.zapis_ciselnik rc ON rc.id=r.zid
            LEFT JOIN ppmas2.users u ON u.uid=r.createdby
            LEFT JOIN ppmas2.doc_zapis dd ON dd.old_id=r.id";
$sql = DBConnection->prepare($query);
$rows = SQL_SelectRows($sql);


foreach ($rows as $k=>$r){
    $docs = "";
    if ($r["subject_id"]>0){
           if ($r["zapis_id"]==""){
                $insertData = Array(
                    Array("i","subject_id",       $r["subject_id"]),
                    Array("s","zapis_type",       $r["nazev"]),
                    Array("s","zapis_date",       $r["datum"]),
                    Array("s","created",          $r["created"]),
                    Array("i","createdBy",        $r["newuserid"]),
                    Array("i","old_id",           $r["id"])
                );
                $sqlResult = SQL_Insert("doc_zapis",$insertData,$insertData);
                if ($sqlResult->error == ""){
                    $color = "green";
                    $document_id = $sqlResult->insert_id;
                     $docs = AddDocs('Z',$r["id"],$document_id);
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
                <td>".$r["datum"]."</td>
                <td>".$r["created"]."</td>
                <td>".$r["createdby"]."</td>
                <td>".$docs."</td>
            </tr>";
        
}

?>