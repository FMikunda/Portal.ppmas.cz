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
    $query = "Select d.*, u.id as 'newuserid' from ppmas.dokument d LEFT JOIN ppmas2.users u ON u.uid=d.createdby where d.typ='report' AND d.iid=".$oldid;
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

// Reporty PPM nemigrujeme
//yfix, qfix - posun o minus 1 kvartal
$query = "SELECT r.*, rc.nazev ,s.subject_id, u.id as 'newuserid', u.displayName  , dd.report_id, 
                CEIL(MONTH(r.datum)/3) as 'q', 
                YEAR(r.datum) as 'y',
                IF(CEIL(MONTH(r.datum)/3)=1,4,CEIL(MONTH(r.datum)/3)-1) as 'qfix', 
                IF(CEIL(MONTH(r.datum)/3)=1,YEAR(r.datum)-1,YEAR(r.datum)) as 'yfix'
            FROM ppmas.reporty r 
            JOIN ppmas2.subject s ON s.internal_id=r.oid AND s.active=1 
            JOIN ppmas.reporty_ciselnik rc ON rc.id=r.rid
            LEFT JOIN ppmas2.users u ON u.uid=r.createdby
            LEFT JOIN ppmas2.doc_report dd ON dd.old_id=r.id
            WHERE r.rid>1";
$sql = DBConnection->prepare($query);
$rows = SQL_SelectRows($sql);

$reportType = Array("Report Výbor"=>"Report kvartální","Report SVJ"=>"Report shromáždění SVJ");

foreach ($rows as $k=>$r){
    $docs = "";
    if ($r["subject_id"]>0){
          if ($r["report_id"]==""){
                $insertData = Array(
                    Array("i","subject_id",       $r["subject_id"]),
                    Array("s","report_type",      $reportType[($r["nazev"])]),
                    Array("s","report_date",      $r["datum"]),
                    Array("s","created",          $r["created"]),
                    Array("i","createdBy",        $r["newuserid"]),
                    Array("i","old_id",           $r["id"])
                );
                if ($r["nazev"]=="Report Výbor"){
                      array_push($insertData,Array("i","report_y",$r["yfix"]));
                      array_push($insertData,Array("i","report_q",$r["qfix"]));
                }

                $sqlResult = SQL_Insert("doc_report",$insertData,$insertData);
                if ($sqlResult->error == ""){
                    $document_id = $sqlResult->insert_id;
                    $docs = AddDocs('R',$r["id"],$document_id);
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