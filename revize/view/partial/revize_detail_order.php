<?php 
$color      = $renew["supplier_confirm_date"]=="" ? "gray" : "darkRed";
$allowEdit  = $renew["supplier_confirm_date"]=="" ? false: true;
$emails     = RevizeGetOrderEmails($renew["id"]);

?>


<div class="border bd-<?php echo $color;?> m-1 bg-white border-radius-10">
    <div class="bg-<?php echo $color;?> pt-1 pb-1 border-radius-10">
        <h6 class="text-light m-1 fg-white">Objednávka
            <?php 
            if ($allowEdit && $renew["order_date"]!=""){?>
                <small class="mif-warning fg-yellow pl-4 m-1 fg-white place-right" title='Odeslat urgenci' style='cursor:pointer' onclick="Fancybox.show([{src: 'form.php?action=revize_form_order_email&type=O&isUrgency=1&id=<?php echo $renew['id'];?>&source=revizeDetail',type: 'iframe',width:'950', height:'100%'}]);"></small>
                <?php if (securityCheckRoleAccess(Array())){ ?><small class="mif-warning fg-crimson bg-orange m-1 fg-white place-right" title='Odeslat urgenci' style='cursor:pointer' onclick="Fancybox.show([{src: 'form.php?action=revize_email_single&type=U&id=<?php echo $renew['id'];?>&source=revizeDetail',type: 'iframe',width:'1300', height:'100%'}]);"></small><?php } ?>
            <?php } ?>
        </h6>
    </div>
    <div class="grid" style="height:7rem; overflow-y:auto">
        <?php

            if(!$renew["supplier_confirm_date"]){
                echo "<h5 class='text-light text-center mt-8'>Nejdřív potvrďte dodavatele a kontakt</h5/>";
            }else{
        ?>
        <div class="row mr-1 ml-1">
            <div class="cell text-center">
                <?php 
                    if ($renew["order_date"]==""){
                        echo securityCheckRoleAccess(Array()) ? "<button class=' mt-5 button alert mr-2' onclick=\"Fancybox.show([{src: 'form.php?action=revize_email_single&type=O&source=revizeDetail&id=".$renew["id"]."',type: 'iframe',width:'1300', height:'100%'}]);\">Odeslat Novou objednávku</button>" : "";
                        echo "<button class=' mt-5 button primary ' onclick=\"Fancybox.show([{src: 'form.php?action=revize_form_order_email&type=O&isUrgency=0&source=revizeDetail&id=".$renew["id"]."',type: 'iframe',width:'950', height:'100%'}]);\">Odeslat objednávku</button>";
                    }else{
                        //echo "<h3 class='text-light'><span class='mif-checkmark fg-lime'></span>".DateTime::createFromFormat("Y-m-d", $renew["order_date"])->format("d.m.Y")."</h3>";
                        echo "<table class='table compact'>";
                        foreach($emails as $email){
                            $status = $email["status"] == "SENT" ? "<span class='mif-checkmark fg-green' title='Odesláno'></span>" : ($email["status"]=="QUEUED" ? "<span class='mif-hour-glass fg-cyan' title='Čeká na odeslání'></span>" : "<span class='mif-cross fg-red' title='Chyba během odesílání'></span>");
                            $status = $email["status"] == "Assigned" ? "<span class='mif-mail-read fg-cyan' title='Doručeno'></span>" : $status;
                            $type = $email["type"]=="received" ? "Doručena" : "Odeslaná";
                            echo "<tr>";
                            echo "<td width='30px'>".DateTime::createFromFormat("Y-m-d H:i:s", $email["created"])->format("d.m.Y")."</td>";
                            echo "<td align='left' style=' max-width: 200px;overflow: hidden;text-overflow: ellipsis;white-space: nowrap;'><a href='#' onclick=\"Fancybox.show([{src: 'ajax.php?action=revize_order_email_preview&type=".$email["type"]."&id=".$email["id"]."',type: 'ajax',width:'950', height:'100%'}]);\"  style='display: inline-block;  max-width: 100%; overflow: hidden;white-space: nowrap;text-overflow: ellipsis;vertical-align: bottom;'>".$email["subject"]."</a></td>";
                            echo "<td width='30px'>".$status."</td>";
                            echo "</tr>";
                        }
                        echo "</table>";
                    }
                ?>
            </div>
        </div>
                  
        <?php } ?>
    
    </div>
</div>