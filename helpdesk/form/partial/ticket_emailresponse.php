<?php

if (!securityCheckRoleAccess(Array("spravce"))){
    die("access denied");
}

  

if (!IsSet($formError)) $formError=Array();

$attachments = HelpdeskGetTicketAttachments($id);
?>



<div class="cell "><h2 class="text ml-2 m-0 mt-1 mb-2">Kontaktovat Žadatele</h2></div>
<hr class="bg-darkGray"/>
    
<form name="invoiceHeader" action="savedata.php" id="helpdesk_ticket_response" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="action" id="form_action" value="helpdesk_ticket_response"/>
    <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo $id;?>"/>
    <input type="hidden" autocomplete='off' name="source" id="form_source" value="<?php echo @$source ?>"/>

<div class="grid">
    <div class="row bg-lightGray">
        <div class="cell">
            <div id="emailReplyCompose">
                <div class="row" >
                    <div class="cell-2 text-right mt-2 text-bold">Komu :</div>
                    <div class="cell-4"><input type="text" autocomplete='off' class="metro-input" DISABLED style="width:250px" name="RecipientsTo"  value="<?php echo $ticket["requestor_email"];?>" id="form_recipientsTo"/></div>
                    <div class="cell-2 text-right mt-2 text-bold">Kopie:</div>
                    <div class="cell-4"><input type="text" autocomplete='off' class="metro-input" style="width:250px" name="RecipientsCc"  value="" id="form_recipientsCc"/></div>
                </div>
                <div class="row" style="border-bottom:1px #808080 solid;">
                    <div class="cell-2 text-right mt-2 text-bold">Předmět:</div>
                    <div class="cell-10"><input type="text" autocomplete='off' class="metro-input" style="width:95%" name="subject"  value="[#INC<?php echo $ticket["ticket_id"];?>] - Odpověď na požadavek"  id="form_subject"/></div>
                </div>
                <div class="row" style="border-bottom:1px #808080 solid;">
                    <div class="cell-2 text-right mt-2 text-bold">Příloha:</div>
                    <div class="cell-10">
                        <select id="renew_order_attachement" name="attachments[]" multiple="multiple" style='width:95%'> 
                            <?php 
                                foreach($attachments as $k=>$v){
                                    echo "<Option value='".$v["attachment_id"]."'>".$v["displayName"]."</OPTION>";
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="row" style="border-bottom:1px #808080 solid;" id="emailReplyFormRow">
                    <div class="text-right m-1 p-0"><strong>Text Emailu:</strong></div>
                        <textarea class="" rows="15" cols="130" name="emailText">




Děkuji za spolupráci, s pozdravem

<?php echo $_SESSION["displayName"]?>


Prague Property Management, a. s.
Československého exilu 2288/38, 143 00 Praha 4


                        </textarea>
                    </form>
                </div>
                 <div class="row" style="border-bottom:1px #808080 solid;">
                        <div class="celltext-left align-left">
                        <div class="input-control">
                            <label class="input-control checkbox h6">
                                <input type="checkbox" name="ticket_waiting4Requestor" value="1" >
                                <span class="check"></span>
                                <span class="caption fg-cyan"><strong>Změnit stav: Čeká na majitele</strong></span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="row" style="border-bottom:1px #808080 solid;" id="emailReplyButtonRow">
                    <div class="cell text-center align-center">
                        <button class="command-button success  rounded m-1" onclick="return HelpdeskSubmitNewTicket('helpdesk_ticket_response');">
                            <span class="mif-mail icon"></span>
                            <span class="caption">
                                    Odeslat odpověď
                                <small></small>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>





        </div>
</div>

<script>

    $(document).ready(function(){
            $("#renew_order_attachement").select2();

    });


</script>
