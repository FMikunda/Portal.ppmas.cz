<?php 


$renew = RevizeGetRecord($revize["renewID"]);
?>
   <div class="row ml-2 bg-orange border-radius-10 bd-gray border">
        <div class="cell-10 m-0">
         <h1 class="text-light fg-white mb-0 ml-10 m-2 "> Proces Obnovy</h1>
        </div>
        <div class="cell-2 text-right">
            <form name="" action="savedata.php" id="revize_cancel_renew_process" method="POST" style="display:none">
                <input type="hidden" autocomplete='off' name="action" id="form_action" value="revize_cancel_renew_process"/>
                <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo @$renew["id"];?>"/>
                <input type="hidden" autocomplete='off' name="parent_id" id="form_parent_id" value="<?php echo @$revize["id"];?>"/>
            </form>
            <?php 
                    
                echo ($renew) ? "<button class='button alert mt-5 mr-3' onClick='revizeCancelRenewalProcess(`revize_cancel_renew_process`)'>Zrušit</button>" : "";

                ?>          

        </div>
    </div>
    <div class="grid container-fluid m-0 p-0 ">
       
                <?php

                    if ($renew){
                        
                        unset($revize); // Zrusime revizi - pracujeme jenom s renew

                        echo "<div class='row m-0 p-0'>";
                            echo "<div class='cell ml-1'>";
                                require("view/partial/revize_detail_renew_state.php");
                            echo "</div>";
                        echo "</div>";
                        echo "<div class='row'>";
                            echo "<div class='cell-6'>";
                                $source = "renew";
                                require("view/partial/revize_detail_renew_supplier.php");
                            echo "</div>";
                            echo "<div class='cell-6'>";
                                $documentSource="renew";
                                 $documentListID = "renew_content_document_list"; // ID seznamu dokumentu
                                require("view/partial/revize_detail_document.php");
                            echo "</div>";
                        echo "</div>";
                        echo "<div class='row'>";
                            echo "<div class='cell-6'>";
                                require("view/partial/revize_detail_order.php");
                            echo "</div>";
                            echo "<div class='cell-6'>";
                                require("view/partial/revize_detail_realize.php");
                            echo "</div>";
                        echo "</div>";
                        echo "<div class='row'>";
                           
                            echo "<div class='cell'>";
                                $noteSource = "renew";
                                require("view/partial/revize_detail_note.php");
                            echo "</div>";
                            
                        echo "</div>";
                    }else{
                        
                        echo $revize["active"]==1 ? " 
                                <div class='row flex-align-center' style='height:42rem !important'>
                                    <div class='cell text-center'><button class='button large primary' onclick=\"Fancybox.show([{src: 'form.php?action=revize_form_renew&id=".$revize["id"]."&source=revizeDetail',type: 'iframe',width:'700', height:'100%'}]);\"><span class='mif-loop2'></span>&nbsp; Spustit proces obnovy</button></div>
                                </div>
                                " : "";
                    }
                ?>
        
    </div>
</div>