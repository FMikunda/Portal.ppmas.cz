<?php

$documents = docGetAttachments("S",$id);

if ($documents){
    echo '<table class="table hovered row-hover" style="min-width:600px;">';
    echo "<thead><tr><th>Název dokumentu</th><th>Přidáno</th><th></th></tr></thead>";
    foreach ($documents as $k =>$doc){
        // Skip primary if set
        $allowRemove = securityCheckRoleAccess(Array()) ? 1 : 0;
        echo "<tr>";
        echo "<td><a href='getfile.php?action=document&id=".$doc["attachment_id"]."' target='_blank' class='fg-cyanDark'>".$doc["displayName"]."</a></td>";
        echo "<td width='150'>".DateTime::createFromFormat("Y-m-d H:i:s", $doc["created"])->format("d.m.Y")."</td>";
        echo $allowRemove==1 ? "<td width='30px'><a href='#' onClick='documentRemove(\"".$doc['attachment_id']."\",\"".$doc["displayName"]."\")' title='Odstranit Dokument'><span class='mif-cancel fg-red'></span></a></td>" : "";
        echo "</tr>";
    }
    echo '</table>';
}else{
    echo "<h3 class='text-light fg-gray text-center m-5'>Žádné přílohy</h3>";
}


?>