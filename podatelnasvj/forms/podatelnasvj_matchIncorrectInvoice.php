<?php
$attachments    = PodatelnaSvjGetEmailAttachments($id);
$email          = PodatelnaSvjGetEmail($id);

// Zobrazeni prilohy
if (!IsSet($attId) || !$attId){
    $attId = count($attachments)>0 ? $attachments[0]["id"] : 0;
}
$attachment = PodatelnaSvjGetEmailAttachmentById($attId);
$options = PodatelnaSvjGetAttachmentOptions($attachment);

if ($email["waitingResponse"]==1){
    $showWaiting        = $email["state"]==20 ? "inherit" : "none";
    $showWrongInvoice   = $email["state"]==30 ? "inherit" : "none";
    $showAttachmentOptions = "none";
}else{
    $showAttachmentOptions = "inherit";
    $showWaiting = $showWrongInvoice = "none";
}
?>


<div class="grid" style="min-width:1200px !important;">
    <div class="row">

        <div class="cell">
            
                   <div class="cell">
                        <h2 class="fg-emerald"> <span class="class mif-install"></span> Oprava chybné faktury</h2>
                        <hr class="bg-emerald"/>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

    <div class="row">
        <div class="cell-6 border-right bd-darkGray border-size-2" id="emailsWaitingApproval">
            <div class="grid">
                <div class="row">
                    <div class="cell">
                        <h4 class="fg-indigo text-light place-left" id="invoiceListHeader"><span class="mif-uninstall"></span> Seznam emailů čekajících na opravu faktury</h4>
                        <button onClick="javascript:backToIncorrectInvoiceList()"  id="backToListButton" style="display:none" class=" button alert cycle place-right" title="Zpátky na seznam emailů"><span class=" mif-list"></span></button>
                        <hr class="bg-darkTeal" style="clear:both"/>
                    </div>
                </div>
                <div class="row">
                    <div class="cell">
                        <div id="emailIncorrectInvoiceList">
                        <?php 
                            $data = PodatelnaSvjGetEmailsWaitingIncorrectInvoice();
                            if ($data){
                                echo "<table class='display table row-hover compact' style='width:100%'>
                                            <thead>
                                                <tr>
                                                    <th>Email</th>
                                                </tr>
                                            </thead>
                                            <tbody>";
                                    foreach($data as $row){
                                        echo "<tr>";
                                        echo "<td onClick='loadEmailIncorrectInvoice(".$row["id"].")'><small class='text-bold'><span class='fg-darkgray'><span class='icon mif-mail'></span>".$row["senderEmail"]."</span> | ".$row["subject"]."</small> <small class='place-right'>".$row["receivedDateTime"]."</small><br/><small class='fg-darkGray'>". $row["bodyPreview"]."</small></td>";
                                        echo "</tr>";
                                    }

                                echo "      </tbody>
                                        </table>";
                            }else{
                                echo '<h4 class="mt-20 text-light text-center fg-crimson">Nebyl nalezen žádný email čekající na opravu</h4>';
                            }
                        ?>
                        </div>

                        <div id="emailPreview" style="display:none">
                            <div class="grid">
                            <div class="row" style="width:800px !important">
                                    <h3 class="text-light m-0 p-0" id="previewSubject"></h3>
                                </div>
                                <div class="row" style="border-bottom:1px #808080 solid; p-1porta">
                                    <div class="cell-md-6">Od : <span class="text-bold" id="previewFrom"></span></div>
                                    <div class="cell-md-6 text-right-md debg" id="previewReceivedDateTime"></div>
                                </div>
                                <div class="row" style="border-bottom:1px #808080 solid; p-1porta" id="previewAttachmentList"></div>
                                <div id="previewMessage"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cell-6">
        <div class="row">
            <div class="cell">
                <h4 class="fg-teal text-light"><span class="mif-attachment"></span> Náhled přílohy</h4>
                <hr class="bg-darkTeal"/>
            </div>
        </div>
        <div class="row"  id="emailIncorrectInvoiceAttHeader" style="display:none">
            <div class="cell-7 mt-2">
                <h5 id="emailIncorrectInvoiceAttName"><!-- dynamic content--></h5>
            </div>
            <div class="cell-3 text-center " id="emailIncorrectInvoiceAttAddBtn"><!-- dynamic content--></div>
            <div class="cell-2 text-center " id="emailIncorrectInvoiceAttIgnBtn"><!-- dynamic content--></div>
        </div>

        <div class="row">
            <div class="cell  border-top bd-darkGray border-size-2">
                <div id="emailIncorrectInvoiceAttPreview" class="text-center">
                        <h4 class="mt-20 text-light">Nebyl vybrán email / Příloha <br/><small>Zvolte email a následně přílohu v levé části obrazovky</small></h4>
                </div>
            </div>
            
        </div>
            
            
        </div>
</div>



<form style="display:none" id="form_fancyform">
    <input type="hidden" name="id" value="<?php echo $id?>" id="form_id"/>
    <input type="hidden" name="action" value="podatelnasvj_emailMatchIncorrectInvoice"/>
    <input type="hidden" name="emailIncorrectInvoice" value="" id="form_emailIncorrectInvoice"/>
    <input type="hidden" name="attsAdd" value="0" id="form_attsAdd"/>
    <input type="hidden" name="attsIgnore" value="0" id="form_attsIgnore"/>

</form>
