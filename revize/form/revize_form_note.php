<?php
if (!securityCheckRoleAccess(Array("spravce"))){
    die("access denied");
}

$revize = RevizeGetRecord($id);


  
if (!IsSet($formError)) $formError=Array();



?>



<div class="grid">
   
    <div class="row border-bottom bd-gray">
        <div class="cell "><h2 class="text ml-2 m-0 mt-1 mb-2">Přidat poznámku</h2></div>
        <hr class="bg-darkGray"/>
    </div>


    <div class="row">
        <form name="invoiceHeader" action="savedata.php" id="revize_form_note" method="POST">
            <input type="hidden" autocomplete='off' name="action" id="form_action" value="revize_note"/>
            <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo $id;?>"/>
            <input type="hidden" autocomplete='off' name="form_source" id="form_source" value="<?php echo $source;?>"/>
            <div class="grid">
                <div class="row" style="width:600px !important">
                    <div class="cell-4 text-center">
                        <h4 class="fg-crimson">Text Poznámky</h4>
                    </div>
                    <div class="cell-8 text-center">
                        <input type="text" name="note_text" id="note_text" value="" style='width:98%'/>
                    </div>
                </div>

        
        
                <div class="row">
                    <div class="cell text-center m-4">
                        <button class="button large success mr-3" onclick="revizeAddNote('revize_form_note'); return false;" id="saveButton">Přidat</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>


<script>
    

      

</script>