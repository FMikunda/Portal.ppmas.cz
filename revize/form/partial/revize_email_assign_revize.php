            <form name="" action="savedata.php" id="revize_assign_email" method="POST">
                <input type="hidden" autocomplete='off' name="action" id="form_action" value="revize_assign_email"/>
                <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo $id;?>"/>
                <div class="row" >
                    
                            <div class="cell border p-0 m-0 bd-cyan m-1 bg-white border-radius-10">
                                <div class="bg-cyan pt-1 pb-1 border-radius-10">
                                    <h2 class="text-light m-1 fg-white">Přiřadit Email k procesu obnovy
                                </div>
                                <div class="grid p-2" style="height:10rem; overflow-y:auto">
                                    <div class="row p-1">
                                        <div class="cell-4 text-right pr-5"><h6 class='m-0 p-0'>Objekt</h6></div>
                                        <div class="cell-8">
                                            <?php
                                                echo "<SELECT class=\"\" autocomplete='off' data-type=\"select2\" name=\"subject_id\" id=\"form_subject\" style='width:98%' onChange=''>";
                                                echo "<OPTION value=\"\"></OPTION>";
                                                echo listSubjects(Array("spravce","helpdesk"),$email["subject_id"]);                           
                                                echo "</SELECT>";
                                            ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="cell-4 text-right pr-5"><h6 class='m-0 p-0'>Proces Obnovy</h6></div>
                                        <div class="cell-8">
                                            <?php
                                                echo "<SELECT class=\"\" autocomplete='off' data-type=\"select2\" name=\"revize_id\" id=\"form_revize\" style='width:98%' onChange=''>";
                                                echo "</SELECT>";
                                            ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="cell text-center"><button id="button_spravce" class='button success' style='display:none;' onClick='return revizeRenewFormSubmit("revize_assign_email")'>Potvrdit volbu</button></div>
                                    </div>
                                </div>
                            </div>
                </div>
            </form>
            <script>
    $(document).ready(function(){
         $("#form_subject").select2({
            placeholder:"Zvolte Objekt",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
        });
  
        $("#form_revize").select2({
            placeholder:"Zvolte Proces Obnovy",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
        });
        $("#form_revize").on("select2:unselect",function(e){ 
            $("#button_spravce").hide();
        });
        $("#form_revize").on("select2:select",function(e){ 
            $("#button_spravce").show();
        });
        $("#form_subject").on("select2:select",function(e){ 
            if ($(this).val() > 0){
                var url = "json/json.php?action=s2d_revize_obnova_subject&id="+ $(this).val();
                $("#form_revize").select2({data:AjaxLoadData(url,"json")}).val(null).trigger("change");
            }
        });
        $("#form_subject").on("select2:unselect",function(e){ 
            $("#form_revize").
            $("#button_spravce").hide();
        });

    });

</script>

