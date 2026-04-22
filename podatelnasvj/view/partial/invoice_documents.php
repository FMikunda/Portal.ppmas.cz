<?php
    //skipPrimary   - preskoc hlacvni prilohu
    //remove        - povol odstraneni faktury

    $source             = @$source ? $source : (IsSet($_GET["source"]) ? $_GET["source"] : ""); 
    $skipPrimary        = @$skipPrimary ? $skipPrimary : (IsSet($_GET["skipPrimary"]) ? $_GET["skipPrimary"] : 0); 
    $remove             = @$remove ? $remove : (IsSet($_GET["remove"]) ? $_GET["remove"] : 0); 
    $isConfirmation     = @$isConfirmation ? $isConfirmation : (IsSet($_GET["isConfirmation"]) ? $_GET["isConfirmation"] : 0); 
    $skipConfirmation   = @$skipConfirmation ? $skipConfirmation : (IsSet($_GET["skipConfirmation"]) ? $_GET["skipConfirmation"] : 0); 
    $manualOnly         = @$manualOnly ? $manualOnly : (IsSet($_GET["manualOnly"]) ? $_GET["manualOnly"] : 0); 
    
    

if ($attachments){
    echo '<table class="table compact hovered row-hover">';
    foreach ($attachments as $k =>$attachment){
        // Skip primary if set
        if(@$skipPrimary==1 && $attachment["isPrimary"]==1) continue;
        if(@$skipConfirmation==1 && $attachment["isConfirmation"]==1) continue;
        if ($manualOnly == 1 && $attachment["email_id"]!="") continue;
       
        $color = $attachment["isPrimary"]==1 ? "crimson" : "cyan";
        $color = $attachment["isConfirmation"]==1 ? "emerald" : $color;
        $icon  = $attachment["isPrimary"]==1 ? "file-text" : "file-pdf";
        $icon  = $attachment["isConfirmation"]==1 ? "clipboard" : $icon;
        $allowRemove = @$remove==1 &&  ($attachment["isPrimary"]==0 && $attachment["isConfirmation"]==0)? 1 : 0;
        echo "<tr>";
        echo "<td width='30px'><span class='mif-".$icon." icon mif-2x m-0'></span></td>";
        echo "<td><h6 class='text-light m-0 p-0 fg-dark' style='overflow:hidden'><a href='getfile.php?action=podatelnasvj_getInvoiceAttachment&id=".$attachment["id"]."' target='_blank' class='fg-".$color."'>".$attachment["name"]."</a></h6></td>";
        echo $allowRemove==1 ? "<td width='30px'><a href='#' data-remove='".$remove."' data-manualOnly='".$manualOnly."' data-skipConfirmation='".$skipConfirmation."' data-skipPrimary='".$skipPrimary."' data-invoiceId='".$attachment["invoice_id"]."' onClick='removeInvoiceAttachment(".$attachment['id'].",$(this))'><span class='mif-cancel fg-red'></span></a></td>" : "";
        echo "</tr>";
    }
    echo '</table>';
}else{
    echo "<h3 class='text-light fg-gray text-center m-5'>Žádné přílohy</h3>";
}


?>