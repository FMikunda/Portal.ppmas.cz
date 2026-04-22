<div class="border bd-amber bg-white border-radius-10">
    <div class="bg-darkRed pt-1 pb-1 border-radius-10">
        <h6 class="text-light m-1 fg-white">Stav</h6>
    </div>
    <div class="" style="height:4rem">
      
        
    <?php 
    $lastUpdate = new dateTime($renew["lastUpdate"]);
    $lastUpdateDiff =      $lastUpdate->diff(new DateTime("now"));
    $lastUpdateColor = ($lastUpdateDiff->d > 7) ? "red" : "green";


    if ($renew["protocolCount"]>0 && $renew["supplier_confirm_date"]!="" && $renew["order_confirm_date"]!="" && $renew["realize_confirm_date"]!=""){
        echo "<div class='row'>
                <div class='cell text-center mt-2'> 
                    <button class=\"button success\" onclick=\"Fancybox.show([{src: 'renew_review.php?id=".$renew["id"]."',type: 'iframe'}]);\"> Ukončit proces obnovy</button>
                </div>
               </div>";
    }else{
        echo "  <div class='row m-0 p-0'>
                    <div class='cell-3 text-center text-small fg-dark'>
                        Poslední aktualizace
                    </div>
                    <div class='cell-3 text-center text-small fg-dark'>
                        Objednávka
                    </div>
                    <div class='cell-3 text-center text-small fg-dark'>
                        Termín realizace
                    </div>
                    <div class='cell-3 text-center text-small fg-dark'>
                        Protokol
                    </div>
                </div>
                <div class='row  m-0 p-0'>
                    <div class='cell-3 text-center fg-".$lastUpdateColor." text-small'>
                       <h6><strong>".DateTime::createFromFormat("Y-m-d H:i:s", $renew["lastUpdate"])->format("d.m.Y")."</strong></h6>
                    </div>
                    <div class='cell-3 text-center text-small'>
                        ".($renew["order_confirm_date"]!="" ? "<span class='mif-checkmark fg-green mif-2x'></span>" : "<span class='fg-red mif-2x mif-cancel'></span>")."
                    </div>
                    <div class='cell-3 text-center text-small'>
                        ".($renew["realize_confirm_date"]!="" ? "<span class='mif-checkmark fg-green mif-2x'></span>" : "<span class='fg-red mif-2x mif-cancel'></span>")."
                    </div>
                    <div class='cell-3 text-center text-small'>
                        ".($renew["protocolCount"]>0 ? "<span class='mif-checkmark fg-green mif-2x'></span>" : "<span class='fg-red mif-2x mif-cancel'></span>")."
                    </div>
                </div>


            ";

    }

       
        
            ?>
          
                       
      
    </div>
</div>