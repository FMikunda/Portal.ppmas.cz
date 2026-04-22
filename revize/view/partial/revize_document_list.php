<?php


if ($documentSource == "revize"){
    $itemdiv = "h6";
}else{
    $itemdiv = "div";
}


$documents = RevizeGetDocuments($id);
    //skipPrimary   - preskoc hlacvni prilohu
    //remove        - povol odstraneni faktury
    $source             = @$source ? $source : (IsSet($_GET["source"]) ? $_GET["source"] : ""); 
    $skipPrimary        = @$skipPrimary ? $skipPrimary : (IsSet($_GET["skipPrimary"]) ? $_GET["skipPrimary"] : 0); 
    $remove             = @$remove ? $remove : (IsSet($_GET["remove"]) ? $_GET["remove"] : 0); 
    $isConfirmation     = @$isConfirmation ? $isConfirmation : (IsSet($_GET["isConfirmation"]) ? $_GET["isConfirmation"] : 0); 
    $skipConfirmation   = @$skipConfirmation ? $skipConfirmation : (IsSet($_GET["skipConfirmation"]) ? $_GET["skipConfirmation"] : 0); 
    $manualOnly         = @$manualOnly ? $manualOnly : (IsSet($_GET["manualOnly"]) ? $_GET["manualOnly"] : 0); 

if ($documents){
    echo '<table class="table compact hovered row-hover">';
    foreach ($documents as $k =>$doc){
        // Skip primary if set
        
      
        $color = @array_key_exists($doc["document_type"],$config["documentType"] ) ?  $config["documentType"][($doc["document_type"])]["color"] : "darkGray";
        $icon  = @array_key_exists($doc["document_type"],$config["documentType"] ) ?  $config["documentType"][($doc["document_type"])]["icon"] : "files-empty";
        
        $allowRemove = @$remove==1 &&  (@$doc["failure_id"]=="" && securityCheckRoleAccessForSubject(Array("spravce"),Array($subject_id)) )? 1 : 0;
        if ($documentSource =="renew"){
                $allowRemove =  (securityCheckRoleAccessForSubject(Array("spravce"),Array($subject_id)) )? 1 : 0;
        }else if ($documentSource == "revize"){
            $allowRemove =  (@$doc["failure_id"]=="" && securityCheckRoleAccessForSubject(Array(),Array($subject_id)) )? 1 : 0;
        }
        echo "<tr>";
        echo "<td width='30px'><span class='mif-".$icon." icon mif-2x m-0'></span></td>";
        echo "<td><".$itemdiv." class='text-light m-0 p-0 fg-dark' style='overflow:hidden'><a href='getfile.php?action=revize_get_document&id=".$doc["revize_document_id"]."' target='_blank' class='fg-".$color."'>".$doc["displayName"]."</a></".$itemdiv."></td>";
        echo "<td width='150'>".DateTime::createFromFormat("Y-m-d H:i:s", $doc["created"])->format("d.m.Y")."</td>";
        echo $allowRemove==1 ? "<td width='30px'><a href='#' data-remove='".$remove."' data-manualOnly='".$manualOnly."' data-skipConfirmation='".$skipConfirmation."' data-skipPrimary='".$skipPrimary."' data-parentId='".$doc["revize_id"]."' onClick='revizeRemoveDocument(\"".$doc['revize_document_id']."\",\"".$doc["revize_id"]."\",\"".$documentSource."\",\"".$doc["displayName"]."\")'><span class='mif-cancel fg-red'></span></a></td>" : "";
        echo "</tr>";
    }
    echo '</table>';
}else{
    echo "<h3 class='text-light fg-gray text-center m-5'>Žádné přílohy</h3>";
}


?>