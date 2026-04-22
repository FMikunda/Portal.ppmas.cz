
<div class="border bd-darkBlue m-3 bg-white">
                <div class="bg-darkBlue pt-1 pb-1">
                    <h2 class="text-light m-2 fg-white ">Rozúčtování faktury 
                        <?php 
                            if ($invoice["state"]==13 && securityCheckRoleAccess(Array("podatelna"))){?>
                            <small class="mif-pencil fg-white pl-2 m-1 fg-white place-right" style='cursor:pointer' onClick="Fancybox.show([{src: 'form.php?action=podatelnasvj_invoiceFinanceEdit&id=<?php echo $invoice["id"]?>&source=invoiceDetail',type: 'iframe',width:960,height:500}]); "></small>
                        <?php } ?>
                    </h2>
                </div>
                
                <div class="grid" style="height:20rem">
                     <div class="row m-0 bg-gray">
                        <div class="cell-4 text-right border-bottom bd-darkGray  bg-white bg-light">
                            <h6 class="text-light m-0 p-0"><small class="fg-darkGray">Počet položek</small> <?php echo @is_array($polozky) ? @count($polozky) : 0; ?></h6>
                        </div>
                        <div class="cell-8 text-right pr-5 border-bottom bd-darkGray  bg-white bg-light">
                            <h6 class="m-0 p-0"> <small class="fg-darkGray">Celková částka</small> <?php echo $invoice["ftotalAmount"];?></h6>
                        </div>
                    </div>
                    <div class="row" style="height:12rem; overflow:auto;" >
                        <div class="cell m-1">
                            <?php
                                if (@$polozky){
                                    echo '<table class="table compact striped hovered row-hover">';
                                    foreach($polozky as $item){
                                        echo '<tr><td class="text-small">'.$item['name'].'</td><td class="text-small text-right" width="30%">'.$item['ftotalAmount'].'</td>';
                                        echo $item["dueDate"]!="" ? "<td> <span class='mif-calendar fg-gray;'></span> ".date("d.m.Y",strtotime($item["dueDate"]))."</td>" : "";
                                        echo '</tr>';
                                    }
                                    echo '</table>';
                                }else{

                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>