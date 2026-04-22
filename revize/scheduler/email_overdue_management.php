<?php
// Odesila kazdy patek na management
//Revize propadle vic nez mesic



$template = file_get_contents($portal["rootPath"]."revize/view/email_tpl_overdue_mgmt.php");
$subject = "Revize - Seznam s propadlou platností";


$query = "SELECT r.id, u.displayName, IFNULL(s.address_street,s.name) as 'address_street', rt.type, rt.name,  rt.repeat_interval, rt.repeat_unit, DATE_ADD(r.validTill, INTERVAL 1 MONTH) as 'validThreshold', r.validTill, r1.id as 'obnovaID', r1.lastUpdate,
            (SELECT rn.text from revize_note rn WHERE rn.revize_id=r1.id ORDER BY rn.created DESC LIMIT 0,1) as 'note'
            FROM revize r 
            JOIN revize_relationship rr ON rr.relationship_id=r.relationship_id
            JOIN subject s ON s.subject_id=rr.subject_id AND s.active=1
            JOIN revize_template rt ON rt.revize_template_id=rr.template_id
            JOIN user_role_relationship urr ON urr.subject_id=rr.subject_id and urr.role_id='spravce'
            JOIN users u ON u.id=urr.user_id
            LEFT JOIN revize r1 ON r1.relationship_id=r.relationship_id AND r1.isDraft=1
            WHERE r.active=1 AND r.isDraft=0 AND r.replacedBy IS NULL AND  DATE_ADD(r.validTill, INTERVAL 1 MONTH) < NOW()  
            ORDER BY r.validTill ";

$sql  = DBConnection->prepare($query);
$rows = SQL_SelectRows($sql);

$data ="";
if ($rows){
    foreach($rows as $row)    {
        $data .="<tr>
                    <td>".$row["displayName"]."</td>       
                    <td>".$row["address_street"]."</td>
                    <td><strong>".$row["type"]."</strong> | ".$row["name"]." (".revizeGetUserFriendlyInterval($row["repeat_interval"],$row["repeat_unit"]).")</td>
                    <td style='color:red'>".DateTime::createFromFormat("Y-m-d", $row["validTill"])->format("d.m.Y") ."</td>
                    ".($row["obnovaID"]=="" ? "<td style='color:red'>Proces obnovy nebyl spuštěn</td>" : "<td>".DateTime::createFromFormat("Y-m-d H:i:s", $row["lastUpdate"])->format("d.m.Y")." | ".$row["note"]."</td>")."
                    </tr>";
    }
    $placeholders = Array('{{rows}}'=>$data);
    $email = str_replace('{{rows}}',$data, $template);
    $recipients = "elkan@ppmas.cz,kuchar@ppmas.cz,rada@ppmas.cz";
    SendO365Mail("revize",'report',null,$recipients,null,null,$subject,$email,null,"html");
}






?>