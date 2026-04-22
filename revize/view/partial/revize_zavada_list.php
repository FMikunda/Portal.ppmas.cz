<?php 
$zavady = @RevizeGetFailures($revize["id"]);

if ($zavady){
    echo '<table class="table compact hovered row-hover">';
    foreach ($zavady as $k =>$zavada){
        // Skip primary if set
        
        $resolvedIcon  = $zavada["resolved"]==1 ? "checkmark" : "cancel";
        $resolvedColor = $zavada["resolved"]==1 ? "green" : "red";
        $allowRemove = @$remove==1 ? 1 : 0;
        $allowRemove = @$remove==1 &&  ($zavada["resolved"]==0 && securityCheckGlobalRoleAccess(Array("spravce")) )? 1 : 0;

        $allowRemove = (@$zavada["resolved"]==0 && securityCheckRoleAccessForSubject(Array("spravce"),Array($zavada["subject_id"])) )? 1 : 0;
        $allowEdit   = (@$zavada["resolved"]==0 || securityCheckRoleAccessForSubject(Array(),Array($zavada["subject_id"])) )? 1 : 0;


        $link = $allowEdit==1 ? "<a href='#' onclick='Fancybox.show([{src: \"form.php?action=revize_form_zavada_edit&id=".$zavada["revize_zavada_id"]."&source=".$failureSource."&remove=1\",type: \"iframe\",width:\"700\", height:\"600\"}]);'>".$zavada["failure_text"]."</a>" : $zavada["failure_text"];
        echo "<tr>";
        echo "<td width='30px'><span class='mif-".$zavada["icon"]." fg-".$zavada["color"]." icon mif-2x m-0'></span></td>";
        echo "<td class='text-light m-0 p-0 fg-dark' style='overflow:hidden'>".$link." ".($zavada["resolution_text"]=="" ? "" : "<br/><small class='fg-green'>".$zavada["resolution_text"]."</small>")."</td>";
        echo "<td width='100' class='text-light fg-".$resolvedColor."'><span class='mif-".$resolvedIcon."'></span> ".( $zavada["resolved_date"]=="" ? "Nevyřešeno" : DateTime::createFromFormat("Y-m-d", $zavada["resolved_date"])->format("d.m.Y"))."</td>";
        echo $allowRemove==1 ? "<td width='30px'><a href='#' onClick='revizeRemoveFailure(".$zavada['revize_zavada_id'].",".$zavada["revize_id"].",\"".$source."\",\"".$zavada["failure_text"]."\")'><span class='mif-cancel fg-red'></span></a></td>" : "";
        echo "</tr>";
    }
    echo '</table>';
}else{
    if (@$showCOnfirmationButton == true){
        echo "<div class='text-center m-3'><input type='checkbox' name='noFailureConfirmation' id='noFailureConfirmation' data-role='checkbox' value='1'   data-cls-caption='fg-red text-bold' data-caption='Potvrzuji, že protokol neobsahuje žádné závady'/></div>";
    }else{
        echo "<h3 class='text-light fg-green text-center m-5'> <span class='mif-checkmark'></span> Žádné závady</h3>";
    }
    
}



?>