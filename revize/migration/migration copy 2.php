<?php
session_start();
include ("../config.php");

include ($config["rootPath"]."/func/mysql_connect.php");
include ($config["basePath"]."/func/func_revize.php");
include ($config["rootPath"]."/func/mysql.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["rootPath"]."/func/security.php");


function getOldRevizeByTemplateId($id){
    $query = "SELECT dk.*, d.ic as 'orgIC', d.nazev as 'orgName', r.revid, r.oid, r.nazev, ru.eventid, ru.did, ru.kid, ru.start, ru.deadline, ru.finished, 
                        s.subject_id, su.supplier_id,rt.revize_template_id,sc.supplier_contact_id, rr.id as 'newRevizeID'
                FROM ppmas.revize r 
                JOIN ppmas.revize_udalost ru ON ru.revid=r.revid
                JOIN ppmas.dodavatele d ON d.id=ru.did
                JOIN ppmas.dodavatele_kontakt dk ON dk.id=ru.kid
                JOIN ppmas.objekt o ON o.oid=r.oid AND o.active=1
                LEFT JOIN ppmas2.subject s ON s.internal_id=r.oid
                LEFT JOIN ppmas2.supplier_contact sc ON sc.old_id=ru.kid
                LEFT JOIN ppmas2.supplier su ON su.ic=d.ic
                JOIN ppmas2.revize_template rt ON rt.old_id=r.sablonaID
                LEFT JOIN ppmas2.revize rr ON rr.old_id=ru.eventid
            WHERE r.sablonaID=".$id."
            ORDER BY r.oid, ru.eventid";

    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);
}


function AddOldNotes($id){
    $query ="INSERT INTO ppmas2.revize_note (revize_id, text,color,created,createdBy,old_id)  
                (SELECT r.id,p.poznamka, 'dark',p.created,p.createdby,p.id
                    FROM ppmas2.revize r  
                    JOIN ppmas2.revize_template rt ON rt.revize_template_id=r.template_id 
	                JOIN ppmas.poznamka p ON p.iid=r.old_id AND ( (p.typ='revize' AND (rt.type='R' OR rt.type='K')) OR (p.typ='servis' AND rt.type='S') ) AND p.id NOT IN (Select rn.old_id from ppmas2.revize_note rn)
                WHERE r.id=".$id.")";
    return SQL_UpdateByQuery($query);
}




?>
<!DOCTYPE html>
<html lang="en">
  <head>
   <?php require_once("../header.php");?>


<?php
echo "<table class='table compact border cell-border'>";
$showArray = Array("key","eventid","ReplaceBy","revid","oid","did","kid","start","deadline","finished","subject_id","revize_template_id","supplier_id","supplier_contact_id","newRevizeID");
echo "<tr>";
foreach($showArray as $x){
echo "<th>".$x."</th>";
}
echo "</tr>";
$first = true;

$query = "Select * from ppmas.revize_ciselnik";
$sql = DBConnection->prepare($query);
$masterRows = SQL_SelectRows($sql);

foreach($masterRows as $masterRow){
    $rows = getOldRevizeByTemplateId($masterRow["id"]);

    foreach($rows as $k=>$r){
        
        if($first == true){
            $first = false;
            $oid = $r["oid"];
            $replacedBy=null;
        }
        if ($oid != $r["oid"]){
            $oid = $r["oid"];
            $replacedBy=null;
            echo "<tr><td colspan='4'></td></tr><tr>";
        }else{
            echo "<tr>";
        }
        
        
        foreach($showArray as $x){

            if ($x  == "key"){
                echo  "<td>".$k."</td>";
                continue;
            }
            if ($x == "ReplaceBy"){
                $replacedBy =  (array_key_exists($k+1,$rows) && $r["subject_id"]==$rows[$k+1]["subject_id"] && $r["revize_template_id"]==$rows[$k+1]["revize_template_id"]) ? $rows[$k+1]["eventid"] : null;
                echo  "<td>".$replacedBy."</td>";
                continue;
            }

            $color = "";
            $data = "";
            if ($x == "supplier_contact_id"){
                if ($r["supplier_contact_id"]==""){
                    if ($r["supplier_id"]==""){
                        $color = "red";
                    }else{
                        $insertData = Array(
                            Array("s","name",    $r["jmeno"]),
                            Array("s","phone",   $r["telefon"]),
                            Array("s","email",   $r["email"]),
                            Array("i","supplier_id",    $r["supplier_id"]),
                            Array("i","old_id",$r["id"])
                        );
                        $sqlResult = SQL_Insert("supplier_contact",$insertData,$insertData);
                        $supplier_contact_id = $sqlResult->insert_id;
                        $r[$x] = $supplier_contact_id;
                    }
                }
            }

            if ($x == "newRevizeID"){
                if ($r["newRevizeID"]==""){
                    if ($r["subject_id"]!="" && $r["revize_template_id"]!="" && $r["supplier_id"]!="" && $r["supplier_contact_id"]!=""){
                        // Mame data, vlozime revizi
                        $validFrom = $r["start"]!="" ? $r["start"] : $r["deadline"];

                        

                        $insertData = Array(
                            Array("i","subject_id",             $r["subject_id"]),
                            Array("i","template_id",            $r["revize_template_id"]),
                            Array("i","supplier_id",            $r["supplier_id"]),
                            Array("i","supplier_contact_id",    $r["supplier_contact_id"]),
                            Array("i","isDraft", 0),
                            Array("i","replacedBy",$replacedBy),
                            Array("s","supplier_confirm_date",$r["deadline"]),
                            Array("s","order_confirm_date",$r["deadline"]),
                            Array("s","order_date",$r["deadline"]),
                            Array("s","realize_confirm_date",$r["deadline"]),
                            Array("s","realize_date",$r["deadline"]),
                            Array("s","validFrom",$validFrom),
                            Array("s","validTill",$r["deadline"]),
                            Array("s","finished",$r["finished"]),
                            Array("i","old_id",$r["eventid"]),
                        );
                   //     $sqlResult = SQL_Insert("revize",$insertData);
                        $newRevizeID = @$sqlResult->insert_id;

                        // Poznamky
                        $data = $newRevizeID;
                        $replacedBy=$newRevizeID;
                        $color="orange";

                    }else{
                        $color = "red";
                    }   
                }else{
                    $color = "green";
                }
            }

           
            $data = $data=="" ? $r[$x] : $data;
            if ($x=="did"){
                echo "<td class='bg-".$color."'>".$data." | <small>".$r["orgName"]."</small><br/><small>".$r["orgIC"]."</small></td>";
            }elseif($x=="supplier_id"){
                echo $data =="" ? "<td class='bg-red'></td>" : "<td class='bg-green'>".$data."</td>";
            }else{
                echo "<td class='bg-".$color."'>".$data."</td>";
            }
            
            $data = "";
        }
        echo "</tr>";
    }
}
echo "</table>";





?>