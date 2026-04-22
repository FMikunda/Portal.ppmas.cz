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
            <div class="cell "><h2 class="text ml-2 m-0 mt-1 mb-2">Nastavení dodavatele </h2></div>
            <hr class="bg-darkGray"/>
        </div>


        <div class="row">
            <form name="revizeHeader" action="savedata.php" id="revize_renew_process" method="POST">
            <input type="hidden" autocomplete='off' name="action" id="form_action" value="revize_renew_supplier"/>
            <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo @$revize["id"];?>"/>
            <input type="hidden" autocomplete='off' name="original_supplier" id="original_supplier" value="<?php echo @$revize["supplier_id"];?>"/>
            <input type="hidden" autocomplete='off' name="source" id="form_source" value="<?php echo @$source ?>"/>

            <div class="grid">
                <div class="row" style="width:600px !important">
                    <div class="cell  m-2 text-center">
                        <h5 class="text-light fg-orange"><span class="mif-warning"></span> Pozor, Změnou dodavatele se resetuje celý proces obnovy. </br>Kontaktní osobu lze změnit bez omezení
                    </div>
                </div>

                <div class="row" style="width:600px !important">
                    <div class="cell-4 text-center">
                        <h4 class="">Dodavatel služby</h4>
                    </div>
                    <div class="cell-8 text-center">
                        <SELECT class='validate' autocomplete='off'  id='supplier_id' name='supplier_id' class='' style='width:98%'>";
                            <OPTION value=""></OPTION>    
                            <?php echo listVendors($revize["supplier_id"])?>
                        </SELECT>
                    </div>
                </div>

                <div class="row" style="width:600px !important" id="revize_supplier_contact_existing">
                    <div class="cell-4 text-center ">
                        <h4 class="">Kontaktní osoba</h4>
                    </div>
                    <div class="cell-8 text-center">
                        <SELECT class='validate' autocomplete='off' id='supplier_contact_id' name='supplier_contact_id' class='' style='width:98%'>";
                            <OPTION value=""></OPTION>  
                            <?php echo $value;?>  
                        </SELECT>
                        <a href="#" onclick="$('#revize_supplier_contact_existing').hide();$('#revize_supplier_contact_new').show();$('#supplier_contact_id').val(null).trigger('change');" class="place-right fg-purple">Nová kontaktní osoba</a>
                    </div>
                </div>
                <div class="row" style="width:600px !important; display:none" id="revize_supplier_contact_new">
                    <div class="cell-4 text-center ">
                        <h4 class="">Nová osoba</h4>
                    </div>
                    <div class="cell-8">
                        <div class="grid">
                            <div class="row">
                                <div class="cell-2 text-right">Jméno</div>
                                <div class="cell-8"><input type="text" name="supplier_contact_name" id="supplier_contact_name" value=""/></div>
                            </div>
                            <div class="row">
                                <div class="cell-2 text-right">Telefon</div>
                                <div class="cell-8"><input type="text" name="supplier_contact_phone" id="supplier_contact_phone" value=""/></div>
                            </div>
                            <div class="row">
                                <div class="cell-2 text-right">Email</div>
                                <div class="cell-8"><input type="text" name="supplier_contact_email" id="supplier_contact_email" value=""/></div>
                            </div>
                        </div>
                        <a href="#" onclick="$('#revize_supplier_contact_existing').show();$('#revize_supplier_contact_new').hide()" class="place-right fg-purple">Použít původní seznam</a>
                    </div>
                </div>
                <div class="row">
                    <?php if ($revize["order_date"]){ ?>
                        <div class="cell fg-red text-center mt-5"><h6><span class="mif-warning fg-red"></span> Proces obnovy je v průběhu, potvrzením volby se proces restartuje <br/> Akci nelze vrátit zpět</h6></div>
                    <?php }?>
                        
                </div>
                <div class="row">
                    <div class="cell text-center m-4">
                        <button class="button large success mr-3" onclick="revizeUpdateRenewSupplier('revize_renew_process'); return false;" id="saveButton">Uložit</button>
                    </div>
                </div>
            </div>
        </div>
</div>
<script>
    function populateSupplierContacts(supplier_id){
        $("#supplier_contact_id").empty().trigger("change");
        $("#supplier_contact_id").select2("val",null);
        var url = "json/json.php?action=s2d_supplier_contacts&id="+ supplier_id;
        $("#supplier_contact_id").select2({data:AjaxLoadData(url,"json")}).trigger("change");
    }

    
    $(document).ready(function() {
        $("#supplier_id").select2({    dropdownCssClass: '',    placeholder: 'Vyberte dodavatele', allowClear:true });
        $("#supplier_contact_id").select2({    dropdownCssClass: '',    placeholder: 'Vyberte kontakt', allowClear:true });
        // Zvolime puvodniho dodavatele
        $("#supplier_id").val(<?php echo $revize["supplier_id"]?>).trigger("change");

        // Nastavime kontakty
        populateSupplierContacts( $("#supplier_id").val());
        $("#supplier_contact_id").val(<?php echo $revize["supplier_contact_id"]?>).trigger("change");


        $("#supplier_id").on("select2:select",function(e){
            populateSupplierContacts(this.value);
            $("#supplier_contact_id").val(null).trigger("change");
        });

        $("#supplier_contact_id").on("select2:select",function(e){
           console.log(this.value);
        });



    });
</script>