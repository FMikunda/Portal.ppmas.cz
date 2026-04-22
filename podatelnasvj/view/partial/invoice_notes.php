<?php
            $notes          = PodatelnaSvjGetInvoiceNotes($invoice_id);
?>
       
            <div class="border bd-grayBlue m-3 bg-white">
                <div class="bg-grayBlue pt-1 pb-1">
                    <h2 class="text-light m-2 fg-white bd-grayBlue border-bottom ">Historie a poznámky
                        <small class="mif-plus m-1 fg-white place-right" style='cursor:pointer' onClick="Fancybox.show([{src: 'ajax.php?action=podatelnasvj_invoice_addNote&id=<?php echo $invoice["id"]?>&source=invoiceDetail',type: 'ajax',preloader: 'true',cache: false,}]);"></small>
                    </h2>
                </div>
                <div class="row" style="height:14rem; overflow:auto;" >
                    <?php

                    if ($notes){
                        echo " <table class='table compact row-hover p-1 m-1'>";
                        echo "<tbody class=''>";
                        // Internal note
                        if ($invoice["internalNote"]!=""){
                            echo " <tr class='op-red-hi m-2 p-2'>";
                            echo "<td>".$invoice["created"]."</td>";
                            echo "<td>SYSTEM</td>";
                            echo "<td><small class='text-bold fg-dark'>Interní poznámka:</small> ".$invoice["internalNote"]."</td>";
                            echo "<td><span class='fg-red mif-organization'></span></td>";
                            echo "</tr>";
                        }

                        foreach ($notes as $k =>$note){
                            $vyborColor = $note["show_vybor"]==1 ? "green" : "red";
                            echo " <tr class='fg-".$note["color"]."'>";
                            echo "<td>".$note["created"]."</td>";
                            echo "<td>".($note["createdByName"]=="" ? "SYSTEM" : $note["createdByName"])."</td>";
                            echo "<td>".$note["note"]."</td>";
                            echo  "<td><span class='fg-".$vyborColor." mif-organization'></span></td>";
                            echo "</tr>";
                        }
                        echo "</tbody></table>";
                        



                        echo "";
                    }else{
                        echo "nejsou poznamky";
                    }
                    ?>
                   
                </div>
            </div>
