<?php 
$color = $renew["order_confirm_date"]=="" ? "gray" : "darkRed";
$allowEdit = $renew["order_confirm_date"]=="" ? false: true;

?>
<div class="border bd-<?php echo $color;?> m-1 bg-white  border-radius-10">
                <div class="bg-<?php echo $color;?> pt-1 pb-1  border-radius-10">
                    <h6 class="text-light m-1 fg-white">Termín realizace
                         <?php 
            if ($allowEdit && $renew["realize_date"]!=""){?>
            <small class="mif-pencil fg-yellow pl-2 m-1 fg-white place-right" title='Změnit termín' style='cursor:pointer' onclick="Fancybox.show([{src: 'form.php?action=revize_form_realize&id=<?php echo $renew['id'];?>&source=revizeDetail',type: 'iframe',width:'500', height:'500'}]);"></small>
            <?php } ?>
                </h6>
                </div>
                <div class="grid" style="height:7rem">
                <?php

                    if(!$renew["order_confirm_date"]){
                        echo "<h5 class='text-light text-center mt-8'>Nejdřív potvrďte odeslání objednávky</h5/>";
                    }else{
                ?>

                    <div class="row mr-3 ml-3">
                        <div class="cell">
                            <span class="fg-dark">Potvrzen termín realizace</span>
                        </div>
                    </div>
                    <div class="row mr-3 ml-3">
                    <div class="cell text-center">
                            <?php 
                                if ($renew["realize_date"]==""){
                                    echo "<button class='button primary' onclick=\"Fancybox.show([{src: 'form.php?action=revize_form_realize&id=".$renew["id"]."&source=revizeDetail',type: 'iframe',width:'500', height:'500'}]);\">Zadejte termín realizace</button>";
                                }else{
                                    echo "<h3 class='text-light'><span class='mif-checkmark fg-lime'></span>".DateTime::createFromFormat("Y-m-d", $renew["realize_date"])->format("d.m.Y")."</h3>";
                                }
                            ?>
                           
                        </div>
                        
                    </div>
                  
                      <?php } ?>
                  
                </div>
            </div>