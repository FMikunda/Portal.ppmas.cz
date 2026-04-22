<?php
// Odesila kazdy den na management
//Revize propadle vic nez mesic


$template = file_get_contents($portal["rootPath"]."revize/view/email_tpl_incoming_spravce.php");
$subject = "Revize - Seznam blížících se termínů";

$query = "SELECT r.id, u.displayName, u.email, su.name as 'supplierName', IFNULL(s.address_street,s.name) as 'address_street', rt.type, rt.name,  rt.repeat_interval, rt.repeat_unit, r.validTill, r1.id as 'obnovaID', date_format(r1.lastUpdate, '%e.%c.%Y') as 'lastUpdate', date_format(r1.order_date, '%e.%c.%Y') as 'order_date', date_format(r1.realize_date, '%e.%c.%Y') as 'realize_date', 
            (Select count(*) from revize_document rd WHERE rd.revize_id=r1.id AND rd.document_type='P') as 'protokol',rt.renew_alarm, DATE_SUB(r.validTill,INTERVAL rt.renew_alarm DAY) as 'alarm_date'
            FROM revize r 
            JOIN revize_relationship rr ON rr.relationship_id=r.relationship_id
            JOIN supplier su ON su.supplier_id=r.supplier_id
            JOIN subject s ON s.subject_id=rr.subject_id  AND s.active=1
            JOIN revize_template rt ON rt.revize_template_id=rr.template_id
            JOIN user_role_relationship urr ON urr.subject_id=rr.subject_id and urr.role_id='spravce'
            JOIN users u ON u.id=urr.user_id
            LEFT JOIN revize r1 ON r1.relationship_id=r.relationship_id AND r1.isDraft=1
            WHERE r.active=1 AND r.isDraft=0 AND r.replacedBy IS NULL AND  r.validTill > NOW() 
            HAVING alarm_date<NOW()
            ORDER BY u.email, r.validTill";

$sql  = DBConnection->prepare($query);
$rows = SQL_SelectRows($sql);



$data ="";
if ($rows){
    $spravce = Array("name"=>"","email"=>"");

    foreach($rows as $row){ 
        if ($spravce["name"]==""){
            $spravce = Array("name"=>$row["displayName"],"email"=>$row["email"]);
        }
        // Novy spravce - odesli puvodni email, vymaz data
        If ($spravce["email"]!=$row["email"]){
            if($data!=""){
                $placeholders = Array('{{rows}}'=>$data,'{{displayName}}'=>$row["displayName"],"{{email}}"=>$row["email"]);
                $email =  str_replace(array_keys($placeholders),array_values($placeholders),$template);
                SendO365Mail("revize",'report',null,$spravce["email"],null,null,$subject,$email,null,"html");
                //SendO365Mail("revize",'report',null,'fmikunda@pc365.cz',null,null,$subject.' | '.$spravce["email"],$email,null,"html");
            }
            $data = "";
            $spravce = Array("name"=>$row["displayName"],"email"=>$row["email"]);
        }

        $data .="<tr>
                <td>".$row["address_street"]."</td>
                <td>".$row["supplierName"]."</td>       
                <td><strong>".$row["type"]."</strong> | ".$row["name"]." (".revizeGetUserFriendlyInterval($row["repeat_interval"],$row["repeat_unit"]).")</td>
                <td style='color:darkOrange'>".DateTime::createFromFormat("Y-m-d", $row["validTill"])->format("d.m.Y") ."</td>";
                if ($row["obnovaID"]==""){
                    $data .= "<td colspan='4' style='color:red; text-align:center'> Proces obnovy nebyl spuštěn !</td>";
                }else{
                     $data .= "<td>".$row["lastUpdate"]."</td>
                    ".($row["order_date"]=="" ? "<td style='color:red'>NE</td>" : "<td>".$row["order_date"]."</td>")."
                    ".($row["realize_date"]=="" ? "<td style='color:red'>NE</td>" : "<td>".$row["realize_date"]."</td>")."
                    ".($row["protokol"]=="0" ? "<td style='color:red'>NE</td>" : "<td>Ano</td>");
                }
                 $data .= "</tr>";
        
    }
    if ($data!=""){
        $placeholders = Array('{{rows}}'=>$data,'{{displayName}}'=>$spravce["name"],"{{email}}"=>$spravce["email"]);
        $email =  str_replace(array_keys($placeholders),array_values($placeholders),$template);
        SendO365Mail("revize",'report',null,$spravce["email"],null,null,$subject,$email,null,"html");
        //SendO365Mail("revize",'report',null,'fmikunda@pc365.cz',null,null,$subject.' | '.$spravce["email"],$email,null,"html");
    }
    
    
   
    
}






?>