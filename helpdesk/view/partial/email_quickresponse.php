<?php

?>
    <script src="<?php echo  $config["urlRootPath"]?>/js/ckeditor.js"></script>

<h2 class='fg-darkCyan mb-0 pt-0'> <span class='mif-reply_all fg-darkCyan'></span> Rychlá odpověď</h2>

   <form name="helpdesk_email_ignore" class="mt-3" id="helpdesk_email_quickresponse" method="POST">
        <input type="hidden" autocomplete='off' name="action" id="form_action" value="helpdesk_email_quickresponse_send"/>
        <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo $email["id"];?>"/>
        <div class="row m-0" p-1>
            <div class="cell bg-light p-1 m-0">
                <div class="form-group">
                    <input type="text" data-role="input" name="RecipientsTo" data-prepend="Komu:" disabled  value="<?php echo $email["senderEmail"]?>">
                </div>
            </div>
         </div>
         <!--
        <div class="row m-0 p-1">
            <div class="cell-6 bg-light p-1 m-0">
                <div class="form-group">
                    <input type="text" data-role="input" name="RecipientsCc" data-prepend="Kopie:" value="">
                </div>
            </div>
            <div class="cell-6 bg-light p-1 m-0">
                <div class="form-group">
                    <input type="text" data-role="input" name="RecipientsBcc" data-prepend="Skrytá Kopie:" value="">
                </div>
            </div>
        </div>
        -->
        <div class="row m-0" p-1>
            <div class="cell bg-light p-1 m-0">
                <div class="form-group">
                    <input type="text" data-role="input" disabled name="Subject" data-prepend="Předmět:" value="<?php echo $email["subject"]?>">
                </div>
            </div>
         </div>
        <div class="row m-0">
           <div class="cell bg-light p-1 m-0"> 
                <div class="form-group">
                    <textarea  rows="10" class="textarea w-100" id="editor" name="message"><?php echo "\n\n--------------------------------------------------\n S pozdravem,\n tym EDA PPM"?></textarea>
                </div>
            </div>
        </div>
        <hr>
        <div class="form-actions d-flex flex-wrap flex-justify-center flex-justify-start-lg">
            <div class="ml-auto-lg">
                <button class="button info" onClick="return HelpdeskSaveData('helpdesk_email_quickresponse'); return false;"><span class="mif-paper-plane" ></span>&nbsp;Odeslat</button>
            </div>
        </div>
    </form>
