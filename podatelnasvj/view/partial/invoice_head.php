<div class="border bd-darkBlue m-3 bg-white">
                <div class="bg-darkBlue pt-1 pb-1">
                    <h2 class="text-light m-2 fg-white">Základní informace 
                        <?php 
                        if ($invoice["state"]==13 && securityCheckRoleAccess(Array("podatelna"))){?>
                        <small class="mif-pencil fg-white pl-2 m-1 fg-white place-right" style='cursor:pointer' onClick="Fancybox.show([{src: 'form.php?action=podatelnasvj_invoiceHeaderEdit&id=<?php echo $invoice["id"]?>&source=invoiceDetail',type: 'iframe',width:960}]); "></small>
                        <?php } ?>
                        
                    <span class='place-right text-normal'><?php echo $invoice["ftotalAmount"]?></span>
                </h2>
                </div>
                <div class="grid" style="height:20rem">
                    <div class="row mr-3 ml-3">
                        <div class="cell-lg-12 cell-md-12">
                            <small class="fg-darkGray"><strong>Dodavatel</strong></small>
                            <h5 class="text-light m-0 p-0"><strong><?php echo "[".$invoice["ic"]."] ".$invoice["vendorName"]?></strong></h5>
                        </div>

                    </div>
                    <div class="row mr-3 ml-3">
                        <div class="cell-lg-8 cell-md-12">
                            <small class="fg-darkGray">Druh Faktury</small>
                            <h5 class="text-light m-0 p-0"><strong><?php echo $invoice["druhName"]?></strong></h5>
                        </div>
                        <div class="cell-lg-4 cell-md-12">
                            <small class="fg-darkGray">Datum vystavení</small>
                            <h5 class="text-light m-0 p-0"><strong><?php echo $invoice["finvoiceDate"]?></strong></h5>
                        </div>
                    </div>
                    <div class="row mr-3 ml-3">
                        <div class="cell-lg-8 cell-md-12">
                            <small class="fg-darkGray">Typ Faktury</small>
                            <h5 class="text-light m-0 p-0"><strong><?php echo $invoice["typName"]?></strong></h5>
                        </div>
                        <div class="cell-lg-4 cell-md-12">
                            <small class="fg-darkGray">Datum splatnosti</small>
                            <h5 class="text-light m-0 p-0"><strong><?php echo $invoice["fdueDate"]?></strong></h5>
                        </div>
                    </div>
                    <div class="row mr-3 ml-3 mb-1">
                        <div class="cell-lg-8 cell-md-12">
                            <small class="fg-darkGray">Bankovní účet</small>
                            <h5 class="text-light m-0 p-0"><strong><?php echo ($invoice["bankAccountPrefix"]==0 || $invoice["bankAccountPrefix"]=="") ?  "" : $invoice["bankAccountPrefix"]."-"; echo $invoice["bankAccountNumber"]." / ".$invoice["bankAccountCode"];?></strong></h5>
                        </div>
                        <div class="cell-lg-4 cell-md-12">
                            <small class="fg-darkGray">Variabilní symbol</small>
                            <h5 class="text-light m-0 p-0"><strong><?php echo $invoice["variableSymbol"]?></strong></h5>
                        </div>
                    </div>
                    <div class="row mr-3 ml-3 mb-1">
                        <div class="cell-lg-12 cell-md-12">
                            <small class="fg-darkGray">Text Faktury</small>
                            <h5 class="text-light m-0 p-0"><strong><?php echo $invoice["invoiceText"];?></strong></h5>
                        </div>
                      
                    </div>
                </div>
            </div>