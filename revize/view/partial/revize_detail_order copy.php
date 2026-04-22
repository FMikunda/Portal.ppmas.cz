<?php 
$color      = $revize["supplier_confirm_date"]=="" ? "gray" : "cyan";
$allowEdit  = $revize["supplier_confirm_date"]=="" ? false: true;
$emails     = RevizeGetOrderEmails($revize["id"]);

?>


<div class="border bd-<?php echo $color;?> m-1 bg-white border-radius-10">
    <div class="bg-<?php echo $color;?> pt-1 pb-1 border-radius-10">
        <h2 class="text-light m-2 fg-white">Objednávka
            <?php 
            if ($allowEdit && $revize["order_date"]!=""){?>
            <small class="mif-warning fg-crimson pl-2 m-1 fg-white place-right" title='Odeslat urgenci' style='cursor:pointer' onclick="Fancybox.show([{src: 'form.php?action=revize_form_order_email&type=O&isUrgency=1&id=<?php echo $revize['id'];?>&source=renewDetail',type: 'iframe',width:'950', height:'100%'}]);"></small>
            <?php } ?>
        </h2>
    </div>
    <div class="grid" style="height:10rem; overflow-y:auto">
        <?php

            if(!$revize["supplier_confirm_date"]){
                echo "<h5 class='text-light text-center mt-8'>Nejdřív potvrďte dodavatele a kontakt</h5/>";
            }else{
        ?>
        <div class="row mr-3 ml-3">
            <div class="cell text-center">
                <?php 
                    if ($revize["order_date"]==""){
                        echo "<button class=' mt-5 button primary ' onclick=\"Fancybox.show([{src: 'form.php?action=revize_form_order_email&type=O&isUrgency=0&id=".$revize["id"]."&source=renewDetail',type: 'iframe',width:'950', height:'100%'}]);\">Odeslat objednávku</button>";
                    }else{
                        //echo "<h3 class='text-light'><span class='mif-checkmark fg-lime'></span>".DateTime::createFromFormat("Y-m-d", $revize["order_date"])->format("d.m.Y")."</h3>";
                        echo "<table class='table compact'>";
                        foreach($emails as $email){
                            $status = $email["status"] == "SENT" ? "<span class='mif-checkmark fg-green' title='Odesláno'></span>" : ($email["status"]=="QUEUED" ? "<span class='mif-hour-glass fg-cyan' title='Čeká na odeslání'></span>" : "<span class='mif-cross fg-red' title='Chyba během odesílání'></span>");
                            echo "<tr>";
                            echo "<td width='80px'>".DateTime::createFromFormat("Y-m-d H:i:s", $email["created"])->format("d.m.Y")."</td>";
                            echo "<td><a href='#' onclick=\"Fancybox.show([{src: 'ajax.php?action=revize_order_email_preview&id=".$email["id"]."',type: 'ajax',width:'950', height:'100%'}]);\">".($email["action"]=="order" ? "Objednávka" : "Urgence Objednávky")."</a></td>";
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