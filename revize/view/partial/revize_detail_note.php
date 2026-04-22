<?php



if (@$noteSource == "revize" || $noteSource=="list"){
    $headerSize = "h2";
    $supplierSize = "h2";
    $contactSize = "h5";
    $allowEdit = false;
    $margin = 3;
    $height = 10;
    $color = "darkCobalt";
    $header = "Historie";
    $addButton = true;
}elseif($noteSource=="history"){
    $headerSize = "h4";
    $supplierSize = "h4";
    $contactSize = "h5";
    $allowEdit = false;
    $margin = 3;
    $height = 10;
    $color = "darkCobalt";
    $header = "Historie Poznámek";
    $addButton = false;
}else{
    $headerSize = "h6";
    $supplierSize = "H6";
    $contactSize = "H6";
    $allowEdit = true;
    $revize = $renew; // replace data for renew;
    $margin=1;
    $height=7;
    $color = "darkRed";
    $header = "Poznámky k procesu obnovy";
    $addButton = true;
}
$notes          = RevizeGetNotes($revize["id"]);
?>    
    
    <div class="border bd-<?php echo $color;?> m-1 bg-white  border-radius-10">
        <div class="bg-<?php echo $color;?> pt-1 pb-1  border-radius-10">
            <<?php echo $headerSize?> class="text-light m-<?php echo $margin?> fg-white"><?php echo $header?>
              
            <?php
                if (securityCheckRoleAccess(Array("spravce")) && $addButton && (($source=="revize" && $revize["renewID"]=="") || $source!="revize") && $revize["active"]==1){
                    echo "<small class=\"mif-plus m-1 fg-white place-right\" style='cursor:pointer' onClick=\"Fancybox.show([{src: 'form.php?action=revize_form_note&id=".@$revize["id"]."&source=".@$noteSource."',type: 'iframe',width:'700', height:'300'}]);\"></small>";
                }
                if (securityCheckRoleAccess(Array("spravce"))  && $source=="revize" && $revize["active"]==1){
                    echo "<small class=\"mif-books m-1 mr-5 fg-yellow place-right\" style='cursor:pointer' onClick=\"Fancybox.show([{src: 'ajax.php?action=revize_history_list&id=".@$revize["relationship_id"]."',type: 'ajax',width:'800', height:'400'}]);\" title='Zobrazit Archív'></small>";
                }
                    ?>
        </<?php echo $headerSize?>>
        </div>
        <div class="row m-2" style="max-height:10rem; overflow:auto;" >
                    <?php

                    if ($notes){
                        echo " <table class='table compact row-hover p-1 m-1'>";
                        echo "<tbody class=''>";

                        if ($noteSource =="renew"){
                            foreach ($notes as $k =>$note){
                                $vyborColor = $note["show_vybor"]==1 ? "green" : "red";
                                echo " <tr class='fg-".$note["color"]."'>";
                                echo "<td width='150'><small>".DateTime::createFromFormat("Y-m-d H:i:s", $note["created"])->format("d.m.Y H:i:s")."<br/>".($note["createdByName"]=="" ? "SYSTEM" : $note["createdByName"])."</small></td>";
                                echo "<td>".$note["text"]."</td>";
                                echo "</tr>";
                            }
                        }else{
                            foreach ($notes as $k =>$note){
                                $vyborColor = $note["show_vybor"]==1 ? "green" : "red";
                                echo " <tr class='fg-".$note["color"]."'>";
                                echo "<td width='150'>".DateTime::createFromFormat("Y-m-d H:i:s", $note["created"])->format("d.m.Y H:i:s")."</td>";
                                echo "<td width='200'>".($note["createdByName"]=="" ? "SYSTEM" : $note["createdByName"])."</td>";
                                echo "<td>".$note["text"]."</td>";
                                echo "</tr>";
                            }
                        }
                        
                        echo "</tbody></table>";
                    }else{
                        echo "<div class='cell text-center mt-5'> <".$headerSize." class='text-ligh fg-gray'>Nejsou žádné poznámky</".$headerSize."></div>";
                    }
                    ?>
        </div>
    </div>
            