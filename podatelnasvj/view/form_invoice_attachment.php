<?php

// Musi Existovat InvoiceId

if (!isSet($invoice_id)){
    die("no invoice_id");
}

$invoice            = PodatelnaSvjGetInvoiceBasicById($invoice_id);
$emailAttachments   = PodatelnaSvjGetInvoiceEmailAttachments($invoice_id);
$attachmentsIds        = PodatelnaSvjGetInvoiceAttachmentsIds($invoice_id);

$attachments  = PodatelnaSvjGetInvoiceAttachments($invoice_id);

$allowAttChange = securityCheckRoleAccess(Array("podatelna","spravce"));

?>
        <form id="invoiceAttachments" >
            <input type="hidden" name="action" value="podatelnasvj_save_attachment"/>
            <input type="hidden" name="invoice_id" value="<?php echo $invoice_id;?>"/>
            <input type="hidden" name="mode" value="<?php echo $mode;?>"/>
        </form> <!-- End of InvoiceHeader ID -->
        <div class="row">
                    <div class="cell">
                    <a href="#" onClick="AjaxReloadContent('ajax.php?action=form_invoice_finance&invoice_id=<?php echo $invoice_id?>&mode=<?php echo $mode;?>','dataToDisplay')" class="button small alert"><span class="mif-arrow-left"></span>&nbsp; Rozúčtování faktury</a>
                    </div>
                </div>
            <div class="row border-bottom bd-gray">
                <div class="cell"><h2 class="text ml-2 m-0 mt-1">Přílohy Emailu</h2></div>
                <hr class="bg-darkGray"/>
            </div>
            <div class="row">
                <div class="cell">
                    <?php
                        // List All Available Attachments
                        if ($emailAttachments) {
                            echo "<UL class='items-list ml-10 mr-10'>";
                            foreach($emailAttachments as $k=>$v){
                                $selected = in_array($v["id"],$attachmentsIds) ? 1 : 0;
                                //pokud uzivatel nema pravo editovat, pak nezobraz prilohy, ktere nejsou prilozeny
                                if ($mode == "verify" && $allowAttChange==false && $selected==0) continue;

                                
                                $icon     = $selected ? "mif-checkmark fg-green" : "mif-cancel fg-gray";
                                $attOnClick = $allowAttChange ? " onClick='updateAttachment(\"".$v["id"]."\")'" : "";
                                echo "  <li class='bg-lightGray-hover'>
                                            <img class='avatar ml-2' src='img/pdf.png'>
                                            <span class='label ml-3'><a href='getfile.php?action=podatelnasvj_getEmailAttachment&id=".$v["id"]."' target='_blank'>".$v["name"]."</a></span>
                                            <span class='second-label ml-4'>".$v["contentType"]."-".$v["id"]."-".$selected."</span>
                                            <span id='iconAtt".$v["id"]."' class='second-action ".$icon."' ".$attOnClick."  ></span>
                                            <input autocomplete='off' type='hidden' id='formAtt".$v["id"]."' name='attachment[".$v["id"]."]' value='".$selected."'/>
                                        </li>";
                            }
                            echo "</UL>";
                        }else{
                            echo "<h3 class='text-center fg-emerald'>Žádné další přílohy emailu nebyly nalezeny</h3>";
                        }
                    ?>
                </div>
            </div>
            <div class="row border-bottom bd-gray">
                <div class="cell"><h3 class="text ml-2 m-0 mt-1">Ručně přidané přílohy 
                    <small class="m-4 pr-10"><a href="#" class="fg-emerald" onClick="Fancybox.show([{src: 'ajax.php?action=podatelnasvj_uploadAttachment&id=<?php echo $invoice["id"]?>&source=invoiceDetail&skipPrimary=1&remove=1&skipConfirmation=1&manualOnly=1',type: 'ajax',preloader: 'true',cache: false,}]);"><span class="mif-plus place-right"></span></a></small>
                </h3></div>
                <hr class="bg-darkGray"/>
            </div>
            <div class="row"  style="height:10rem; overflow:auto">
                        <div class="cell" id="invoiceDocuments">
                            <?php
                                $remove=1;
                                $skipPrimary = 1;
                                $skipConfirmation=1;
                                $manualOnly =1;
                                $skipConfirmation = 1;
                                require_once("view/invoice_documents.php");
                            ?>
                        </div>
                    </div>
    

            <div class="row">
                <div class="cell text-center m-4">
                    <button class="button large success mr-3" onclick="return PodatelnaSvjSubmitAttachment();">Pokračovat</button>
                </div>
            </div>
           
            </form> <!-- End of InvoiceHeader ID -->





<script>
$(document).ready(function(){
   


    
   
});

function updateAttachment(id){
    var state =  $("#formAtt"+ id).val() == 0 ? 1 : 0; // return opposite value
    var data = "action=podatelnasvj_updateInvoiceAttachment&invoice_id=<?php echo $invoice_id?>&id="+ id +"&state="+ state;
    var result = processRequest(data,false);
    console.log(result);


    var formItem = "#formAtt"+ id;
    var iconAtt  = "#iconAtt"+ id;
    if($(formItem).val()==0){
        //Add
        $(formItem).val(1);
        $(iconAtt).removeClass("mif-cancel fg-gray");
        $(iconAtt).addClass("mif-checkmark fg-green");
    }else{
        // Remove
        $(formItem).val(0);
        $(iconAtt).addClass("mif-cancel fg-gray");
        $(iconAtt).removeClass("mif-checkmark fg-green");
    }
    console.log( $(formItem).val());
}
</script>

