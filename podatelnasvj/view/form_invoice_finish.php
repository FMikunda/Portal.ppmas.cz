<?php

// Musi Existovat InvoiceId

if (!isSet($invoice_id)){
    die("no invoice_id");
}

$invoice            = PodatelnaSvjGetInvoiceFullById($invoice_id);
$emailAttachments   = PodatelnaSvjGetInvoiceEmailAttachments($invoice_id);
$attachments        = PodatelnaSvjGetInvoiceAttachments($invoice_id);
$polozky            = PodatelnaSvjGetInvoiceRozpocet($invoice);
$vyborApprovers     = PodatelnaSvjGetInvoiceVyborApprovers($invoice["subject_id"]);
$subject            = PodatelnaSvjGetSubject($invoice["subject_id"]);

?>
        <form id="invoiceDraftFinal" >
            <input type="hidden" name="action" value="podatelnasvj_save_draft_final"/>
            <input type="hidden" name="invoice_id" value="<?php echo $invoice_id;?>"/>
            <input type="hidden" name="mode" value="<?php echo $mode;?>"/>
            <input type="hidden" name="decision" value="" id="form_decision"/>
        </form>

    <div class="row border-bottom bd-gray">
        <div class="cell-12"><h2 class="text ml-2 m-0 mt-1 fg-emerald"><span class="mif-checkmark"></span> Hotovo - Faktura byla zpracována</h2></div>
        <hr class="bg-darkGray"/>
    </div>
    <div class="row mr-1">
        
        <div class="cell">
            <div class="border bd-taupe bg-white">
                <div class="bg-taupe pt-1 pb-1">
                    <h4 class="text m-0 ml-2 fg-white">1. Základní informace</h4>
                </div>
                <div class="grid">
                    <div class="row mr-2 ml-2">
                        <div class="cell-lg-12 cell-md-12">
                            <small class="fg-darkGray">Objekt</small>
                            <h6 class="text m-0 p-0"><?php echo "[".$invoice["subjectInternalId"]."] ".$invoice["subjectName"]?></h6>
                        </div>
                    </div>
                    <div class="row mr-2 ml-2">
                        <div class="cell-lg-12 cell-md-12">
                            <small class="fg-darkGray">Dodavatel</small>
                            <h6 class="text m-0 p-0"><?php echo "[".$invoice["vendorId"]."] ".$invoice["vendorName"]?></h6>
                        </div>
                    </div>
                    <div class="row mr-2 ml-2">
                        <div class="cell-lg-8 cell-md-12">
                            <small class="fg-darkGray">Druh Faktury</small>
                            <h6 class="text m-0 p-0"><?php echo $invoice["druhName"]?></h6>
                        </div>
                        <div class="cell-lg-4 cell-md-12">
                            <small class="fg-darkGray">Datum vystavení</small>
                            <h5 class="text m-0 p-0"><?php echo $invoice["finvoiceDate"]?></h5>
                        </div>
                    </div>
                    <div class="row mr-2 ml-2">
                        <div class="cell-lg-8 cell-md-12">
                            <small class="fg-darkGray">Typ Faktury</small>
                            <h6 class="text m-0 p-0"><?php echo $invoice["typName"]?></h6>
                        </div>
                        <div class="cell-lg-4 cell-md-12">
                            <small class="fg-darkGray">Datum splatnosti</small>
                            <h5 class="text m-0 p-0"><?php echo $invoice["fdueDate"]?></h5>
                        </div>
                    </div>
                    <div class="row mr-2 ml-2 mb-1">
                        <div class="cell-lg-8 cell-md-12">
                            <small class="fg-darkGray">Bankovní účet</small>
                            <h5 class="text m-0 p-0"><?php echo ($invoice["bankAccountPrefix"]==0 || $invoice["bankAccountPrefix"]=="") ?  "" : $invoice["bankAccountPrefix"]."-"; echo $invoice["bankAccountNumber"]." / ".$invoice["bankAccountCode"];?></h5>
                        </div>
                        <div class="cell-lg-4 cell-md-12">
                            <small class="fg-darkGray">Variabilní symbol</small>
                            <h5 class="text m-0 p-0"><?php echo $invoice["variableSymbol"]?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mr-1">
        <div class="cell-6">
            <div class="border bd-olive  bg-white">
                <div class="bg-olive pt-1 pb-1">
                    <h4 class="text m-0 ml-2 fg-white border-bottom ">2. Rozúčtování faktury</h4>
                </div>
                
                <div class="grid ">
                     <div class="row m-0 bg-gray">
                        <div class="cell-4 text-right border-bottom bd-darkGray  bg-white bg">
                            <h6 class="text m-0 p-0"><small class="fg-darkGray">Počet položek</small> <?php echo @count($polozky)+0; ?></h6>
                        </div>
                        <div class="cell-8 text-right pr-5 border-bottom bd-darkGray  bg-white bg">
                            <h6 class="m-0 p-0"> <small class="fg-darkGray">Celková částka</small> <?php echo $invoice["ftotalAmount"];?></h6>
                        </div>
                    </div>
                    <div class="row" style="height:10rem; overflow:auto;" >
                        <div class="cell m-1">
                            <?php
                                if ($polozky){
                                    echo '<table class="table compact hovered row-hover">';
                                    foreach($polozky as $item){
                                        echo '<tr>
                                                <td class="text-small">'.$item['name'].'</td>
                                                <td class="text-small text-right" width="30%">'.$item['ftotalAmount'].'</td>
                                            </tr>';
                                    }
                                    echo '</table>';
                                }else{

                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cell-6" >
            <div class="border bd-mauve  bg-white">
                <div class="bg-mauve pt-1 pb-1">
                    <h4 class="text m-0 ml-2 fg-white border-bottom ">3. Přílohy faktury</h4>
                </div>
                
                <div class="grid">
                     <div class="row m-0 bg-gray">
                        <div class="cell text-right pr-5 border-bottom bd-darkGray  bg-white bg">
                            <h6 class="text m-0 p-0"><small class="fg-darkGray">Počet příloh</small> <?php echo @count($attachments)-1 // minus main attachment; ?></h6>
                        </div>
                    </div>
                    <div class="row"  style="height:10rem; overflow:auto">
                        <div clas="cell m-1">
                            <?php
                                if ($attachments){
                                    echo '<table class="table compact hovered row-hover">';
                                    foreach ($attachments as $k =>$attachment){
                                        if ($attachment["isPrimary"]==1) continue;
                                        echo "<tr>";
                                        echo "<td width='30px'><span class='mif-file-pdf icon mif-2x m-0'></span></td>";
                                        echo "<td><h6 class='text m-0 p-0 fg-dark' style='overflow:hidden'><a href='getfile.php?action=podatelnasvj_getInvoiceAttachment&id=".$attachment["id"]."' target='_blank'>".$attachment["name"]."</a></h6></td>";
                                        echo "</tr>";
                                    }
                                    echo '</table>';
                                }else{

                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <?php
        if (securityCheckRoleAccess(Array("spravce"))){
    ?>
    <div class="row border-bottom bd-gray">
        <div class="cell-12 text-center"><h2 class="ml-2 text-bold m-0 mt-1 fg-emerald"><span class="mif-checkmark"></span> Schvaluji návrh faktury a..</h2></div>
        <hr class="bg-darkGray"/>
    </div>
    <div class="container-fluid" id="invoice_send">
        <div class="row flex-justify-center">
            <div class="cell-4 flex-align-self-center mr-10">
            <?php 
                if ($subject["invoice_approve_limit"]==0){
                    echo "<h5 class=\"p-0 m-0 pt-2 fg-crimson\"><span class=\"mif-organization\"></span> Fakturu nelze odeslat výboru</h5>";
                    echo "<small class=\"fg-dark\">Nastavení objektu nevyžaduje schválení výborem</small>";
                }else{
                    if ($vyborApprovers){
                        echo "<button class=\"command-button warning\" onClick=\"return ApproveInvoice('vybor')\">
                            <span class=\"mif-organization icon\"></span>
                            <span class=\"caption\">
                                Odeslat výboru SVJ
                                <small>Odeslat a zavřít okno</small>
                            </span>
                        </button>
                        <div class=\"text-center\">Počet schvalovatelů: <strong>".count($vyborApprovers)."</strong></div>";
                    }else{
                        echo "<h5 class=\"p-0 m-0 pt-2 fg-crimson\"><span class=\"mif-organization\"></span> Fakturu nelze odeslat výboru</h5>";
                        echo "<small class=\"fg-dark\">Nikdo z výboru nemá právo schvalovat faktury</small>";
                    }
                }
            ?>
            </div>
            <div class="cell-4 flex-align-self-center ml-10">
                <button class="command-button primary" onClick="return ApproveInvoice('ucetni')">
                    <span class="mif-book-reference icon"></span>
                    <span class="caption">
                        Odeslat do účetnictví
                        <small>Odeslat a zavřít okno</small>
                    </span>
                </button>
            </div>
        </div>
    </div>
<?php }else{ ?>
    <div class="row border-bottom bd-gray">
        <div class="cell-12 text-center"><h2 class="ml-2 text m-0 mt-1 fg-red"><span class="mif-cancel2"></span> Fakturu může schválit jenom správce nebo Admin</h2></div>
        <hr class="bg-darkGray"/>
    </div>
<?php } ?>
              
       






<script>
$(document).ready(function(){
   


    
   
});


</script>

