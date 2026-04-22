<?php

if (!securityCheckRoleAccess(Array("spravce"))){
    die("access denied");
}

  $revizeParent        = RevizeGetRecord($id);
  $revizeRenew         = RevizeGetObnovaByParentId($id);
  $revize              = RevizeGetObnovaByParentId($revizeRenew["id"]);
if (!IsSet($formError)) $formError=Array();

?>



<div class="grid">
   
        <div class="row border-bottom bd-gray">
            <div class="cell "><h2 class="text ml-2 m-0 mt-1 mb-2">Objednávka </h2></div>
            <hr class="bg-darkGray"/>
        </div>


        <div class="row">
        <form name="invoiceHeader" action="savedata.php" id="revize_renew_process" method="POST">
            <input type="hidden" autocomplete='off' name="action" id="form_action" value="revize_renew_order"/>
            <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo @$revize["id"];?>"/>
            <input type="hidden" autocomplete='off' name="source" id="form_source" value="<?php echo @$source ?>"/>
        
        <div class="grid">


    <div class="row" style="width:400px !important">
        <div class="cell text-center mt-5">
            <h5 class="">Zvolte datum odeslání objednávky</h5>
            <input type="text" autocomplete='off'  class="metro-input text-center" id="form_order_date" name="order_date" value="" style="width:300"/>
        </div>
    </div>
   
    <div class="row">
        <div class="cell text-center m-4">
            <button class="button large success mr-3" onclick="revizeUpdateRenewOrder('revize_renew_process'); return false;" id="saveButton">Uložit</button>
        </div>
    </div>
</div>





        </div>
</div>
<script>

    $("#form_order_date").datepicker({
            showButtonPanel: true
        });
   

</script>