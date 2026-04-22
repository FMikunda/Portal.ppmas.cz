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
                        <h2 class="fg-green"> <span class="class mif-verified"></span> Potvrzení faktury</h2>
                        <hr class="bg-green"/>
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
                        <h4 class="fg-teal text-light"><span class="mif-alarm"></span> Seznam emailů čekajících na potvrzení</h4>
                        <hr class="bg-darkTeal"/>
                    </div>
                </div>
                <div class="row">
                    <div class="cell">
                        <?php 
                            $data = PodatelnaSvjGetEmailsWaitingApproval();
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
                                        echo "<td onClick='loadEmailWaitingApproval(".$row["id"].")'><small class='text-bold'><span class='fg-darkgray'><span class='icon mif-mail'></span>".$row["senderEmail"]."</span> | ".$row["subject"]."</small> <small class='place-right'>".$row["receivedDateTime"]."</small><br/><small class='fg-darkGray'>". $row["bodyPreview"]."</small></td>";
                                        echo "</tr>";
                                    }

                                echo "      </tbody>
                                        </table>";
                            }else{

                            }
                        ?>

                        
                    </div>
                </div>
            </div>
        </div>
        <div class="cell-6">
                
         
            
            <div id="emailWaitingApprovalPreview" style="display:none">
                <div class="grid">
                <div class="row">
                    <div class="cell text-center  border-bottom bd-darkGray border-size-2">
                        <button class="image-button bg-green fg-white" onClick="submitFancyFormFancyClose()">
                            <span class="mif-attachment icon"></span>
                            <span class="caption">Nastavit Email jako potvrzení faktury</span>
                        </button><br/>
                        <input type="checkbox" onclick="$('#form_emailPDF').val($(this).is(':checked') ? 1 :0)" data-role="checkbox" data-style="2" data-caption="Připojit email jako PDF přílohu" data-cls-caption="fg-green text-bold" data-cls-check="bd-cyan myCheck"> 
                    </div>
                </div>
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
            <div id="emailWaitingApprovalNoEmail" class="text-center m-10" style="display:inherit">
                <h2 class="mt-20 text-light">Nebyl vybrán email. <br/><small>Zvolte email v levé části obrazovky</small></h2>
            </div>
        </div>
</div>



<form style="display:none" id="form_fancyform">
    <input type="hidden" name="id" value="<?php echo $id?>" id="form_id"/>
    <input type="hidden" name="action" value="podatelnasvj_emailAssignConfirmation"/>
    <input type="hidden" name="confirmationEmailId" value="" id="form_confirmationEmailId"/>
    <input type="hidden" name="emailPDF" value="0" id="form_emailPDF"/>

</form>
