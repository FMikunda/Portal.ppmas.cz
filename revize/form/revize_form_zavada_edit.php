<?php
if (!securityCheckRoleAccess(Array("spravce"))){
    die("access denied");
}




$failure = RevizeGetFailure($id);
  
if (!IsSet($formError)) $formError=Array();



?>



<div class="grid">
   
    <div class="row border-bottom bd-gray">
        <div class="cell "><h2 class="text ml-2 m-0 mt-1 mb-2">Editovat závadu</h2></div>
        <hr class="bg-darkGray"/>
    </div>


    <div class="row">
        <form name="invoiceHeader" action="savedata.php" id="revize_failure_edit" method="POST">
            <input type="hidden" autocomplete='off' name="action" id="form_action" value="revize_failure_edit"/>
            <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo $id;?>"/>
            <input type="hidden" autocomplete='off' name="revize_id" id="form_revize_id" value="<?php echo $failure["revize_id"];?>"/>
            <input type="hidden" autocomplete='off' name="form_source" id="form_source" value="<?php echo $source;?>"/>
            <input type="hidden" autocomplete='off' name="remove" id="form_remove_flag" value="<?php echo @$remove;?>"/>
            <div class="grid">
                <div class="row" style="width:600px !important">
                    <div class="cell-5 text-right">
                        <h4 class="fg-crimson">Text Závady</h4>
                    </div>
                    <div class="cell-7 text-center">
                        <input type="text" class='bd-red' DISABLED name="failure_text"  id="failure_text" value="<?php echo $failure["failure_text"]?>" style='width:98%'/>
                    </div>
                </div>

                <div class="row" style="width:600px !important">
                    <div class="cell-5 text-right ">
                        <h4 class="">Typ Závady</h4>
                    </div>
                    <div class="cell-7 text-center">
                        <SELECT class='validate' DISABLED autocomplete='off' id='failure_type' name='failure_type' class='' style='width:98%'>
                        </SELECT>
                    </div>
                </div>

                <div class="row" style="width:600px !important">
                    <div class="cell-5 text-right ">
                        <h4 class="">Popis řešení</h4>
                    </div>
                    <div class="cell-7 text-center">
                        <INPUT type="text" class='bd-green' autocomplete='off' id='resolution_text' name='resolution_text'  value='<?php echo $failure["resolution_text"]?>' style='width:98%'/>
                        
                    </div>
                </div>

                <div class="row" style="width:600px !important">
                    <div class="cell-5 text-right ">
                        <h4 class="">Datum opravy</h4>
                    </div>
                    <div class="cell-7">
                        <input type="text" class='bd-green' autocomplete='off'  class="metro-input text-center" id="resolution_date" name="resolution_date" value="<?php echo $failure["resolved_date"]=="" ? "" : DateTime::createFromFormat("Y-m-d", $failure["resolved_date"])->format("d.m.Y")?>" style="width:300"/>
                    </div>
                </div>

                <div class="row" style="width:600px !important">
                    <div class="cell-5 text-right ">
                        <h4 class="">Závada odstraněna</h4>
                    </div>
                    <div class="cell-7">
                            <input type="checkbox" name='resolved' id='form_resolved' <?php echo $failure["resolved"]==1 ? "CHECKED" : ""?> data-role="checkbox" >
                    </div>
                </div>

                <div class="row" style="width:600px !important">
                    <div class="cell-5 text-right ">
                        <h4 class="">Dokument</h4>
                    </div>
                    <div class="cell-7">
                        
                        <?php
                            if ($failure["revize_document_id"]){
                                $doc = RevizeGetDocument($failure["revize_document_id"]);
                                echo "<div class='mt-1 fg-blue'><span>".$doc["displayName"]."</span> <a href='#' onClick='RevizeFailureRemoveDocument(\"".$doc["displayName"]."\",\"".$failure["revize_document_id"]."\",\"".$id."\",\"".$failure["revize_id"]."\")' class='text-small fg-red'>Odstranit</a></div>";
                            }else{
                                echo "<select name='document_id' id='failure_doc' style='width:100%'></select>";
                            }
                        ?>
                            
                             <!--
                                nevyresena obnova seznamu dokumentu
                                <a href="#" class="place-right" onClick="Fancybox.show([{src: 'form.php?action=revize_upload_attachment&remove=1&id=<?php echo $failure["revize_id"];?>&source=failureEdit&docType=F',type: 'iframe'}]);">Přidat dokument</a>
                            -->
                    </div>
                </div>
        
        
                <div class="row">
                    <div class="cell text-center m-4">
                        <button class="button large success mr-3" onclick="revizeEditFailure('revize_failure_edit'); return false;" id="saveButton">Aktualizovat</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>


<script>
    $(document).ready(function(){
        $("#failure_type").select2({    dropdownCssClass: '',    placeholder: 'Vyberte typ Závady', allowClear:true });
        $("#failure_type").select2({data:AjaxLoadData( "json/json.php?action=s2d_revize_zavada_types&type=F","json")});
        $("#failure_type").select2().val(<?php echo $failure["failure_type"]?>).trigger("change");

        $("#failure_doc").select2({    dropdownCssClass: '',    placeholder: 'Vyberte Dokument', allowClear:true });
        $("#failure_doc").select2({data:AjaxLoadData( "json/json.php?action=s2d_revize_unassigned_documents&type=F&id=<?php echo $failure["revize_id"]?>","json")});
        $("#failure_doc").select2().val(<?php echo $failure["revize_document_id"]!="" ? $failure["revize_document_id"] : "null"?>).trigger("change");
        console.log( $("#failure_doc").select2().val());
        

        $("#resolution_date").datepicker({
            showButtonPanel: true
        });

    });
            
   
       

</script>