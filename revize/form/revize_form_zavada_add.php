<?php
if (!securityCheckRoleAccess(Array("spravce"))){
    die("access denied");
}

$revize = RevizeGetRecord($id);


  
if (!IsSet($formError)) $formError=Array();



?>



<div class="grid">
   
    <div class="row border-bottom bd-gray">
        <div class="cell "><h2 class="text ml-2 m-0 mt-1 mb-2">Přidat závadu</h2></div>
        <hr class="bg-darkGray"/>
    </div>


    <div class="row">
        <form name="invoiceHeader" action="savedata.php" id="revize_renew_process" method="POST">
            <input type="hidden" autocomplete='off' name="action" id="form_action" value="revize_zavada_add"/>
            <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo $id;?>"/>
            <input type="hidden" autocomplete='off' name="form_source" id="form_source" value="<?php echo $source;?>"/>
            <input type="hidden" autocomplete='off' name="remove" id="form_remove_flag" value="<?php echo @$remove;?>"/>
            <div class="grid">
                <div class="row" style="width:600px !important">
                    <div class="cell-4 text-center">
                        <h4 class="fg-crimson">Text Závady</h4>
                    </div>
                    <div class="cell-8 text-center">
                        <input type="text" name="failure_text" id="failure_text" value="<?php @$zavada["failure_text"]?>" style='width:98%'/>
                    </div>
                </div>

                <div class="row" style="width:600px !important">
                    <div class="cell-4 text-center ">
                        <h4 class="">Typ Závady</h4>
                    </div>
                    <div class="cell-8 text-center">
                        <SELECT class='validate' autocomplete='off' id='failure_type' name='failure_type' class='' style='width:98%'>
                        </SELECT>
                    </div>
                </div>
        
        
                <div class="row">
                    <div class="cell text-center m-4">
                        <button class="button large success mr-3" onclick="revizeAddFailure('revize_renew_process'); return false;" id="saveButton">Přidat</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>


<script>
    

        console.log("aa");
        $("#failure_type").select2({    dropdownCssClass: '',    placeholder: 'Vyberte typ Závady', allowClear:true });
        var url = "json/json.php?action=s2d_revize_zavada_types";
        $("#failure_type").select2({data:AjaxLoadData(url,"json")}).val(null).trigger("change");

        

       

</script>