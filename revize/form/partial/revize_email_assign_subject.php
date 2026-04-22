            <form name="" action="savedata.php" id="revize_process_email" method="POST">
                <input type="hidden" autocomplete='off' name="action" id="form_action" value="revize_process_email"/>
                <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo $id;?>"/>
                <div class="row" >
                    
                            <div class="cell border p-0 m-0 bd-cyan m-1 bg-white border-radius-10">
                                <div class="bg-cyan pt-1 pb-1 border-radius-10">
                                    <h2 class="text-light m-1 fg-white">Přiřadit Email k Objektu / Správci
                                </div>
                                <div class="grid p-2" style="height:10rem; overflow-y:auto">
                                    <div class="row p-1">
                                        <div class="cell-3 text-right pr-5"><h6 class='m-0 p-0'>Objekt</h6></div>
                                        <div class="cell-9">
                                            <?php
                                                echo "<SELECT class=\"\" autocomplete='off' data-type=\"select2\" name=\"subject_id\" id=\"form_subject\" style='width:98%' onChange='revizeGetSpravce4Objekt()'>";
                                                echo "<OPTION value=\"\"></OPTION>";
                                                echo listSubjects(Array("spravce","helpdesk"),null);                           
                                                echo "</SELECT>";
                                            ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="cell-3 text-right pr-5"><h6 class='m-0 p-0'>Správce</h6></div>
                                        <div class="cell-9" id="populate_spravce"></div>
                                    </div>
                                    <div class="row">
                                        <div class="cell text-center"><button id="button_spravce" class='button success' style='display:none;' onClick='revizeRenewFormSubmit("revize_process_email")'>Potvrdit volbu</button></div>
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

        $("#form_subject").on("select2:unselect",function(e){ 
            $("#populate_spravce").html('');
            $("#button_spravce").hide();
        });
    });
</script>