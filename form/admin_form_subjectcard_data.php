<?php
if (!securityCheckRoleAccess(Array())){
    die("access denied");
}

if ($action_type == "U"){
    $header = "Základní provozní informace - Společné části domu";
}else{
    $header = "Základní provozní informace - Jednotka majitele";
}

if (!IsSet($formError)) $formError=Array();

$subject = GetSubject($id);

?>


<div class="grid">
   
    <div class="row border-bottom bd-gray">
        <div class="cell "><h2 class="text ml-2 m-0 mt-1 mb-2">Přidat záznam </h2></div>
        <hr class="bg-darkGray"/>
    </div>

    <div class="row">
        <form name="revizeHeader" action="savedata.php" id="subjectcard_data" method="POST">
        <input type="hidden" autocomplete='off' name="action"       id="form_action" value="subjectcard_data"/>
        <input type="hidden" autocomplete='off' name="id"           id="form_item_id" value="<?php echo $id?>"/>
        <input type="hidden" autocomplete='off' name="type"         id="form_type" value="<?php echo @$action_type?>"/>
        <input type="hidden" autocomplete='off' name="source"       id="form_source" value="<?php echo @$source ?>"/>

         <div class="grid">
            <div class="row" style="width:650px !important">
                <div class="cell-4 text-right">
                    <h4 class="">Název objektu</h4>
                    
                </div>
                <div class="cell-8 text-center">
                        <h4><?php echo $subject["address_street"];?></h4>
                </div>
            </div>
            <div class="row" style="width:650px !important">
                <div class="cell-4 text-right">
                    <h4 class="">Typ záznamu</h4>
                </div>
                <div class="cell-8 text-center">
                           <h6><?php echo $header;?></h6>
                </div>
            </div>

            <div class="row" style="width:650px !important">
                <div class="cell-4 text-right">
                    <h4 class="">Oblast</h4>
                </div>
                <div class="cell-8 text-center">
                    <SELECT class='validate'  data-validate='required' data-type='select2' autocomplete='off'  id='area_id' name='area_id' class='' style='width:98%'>";
                        <OPTION value=""></OPTION>    
                        <?php echo listSubjectCardArea($action_type);?>
                    </SELECT>
                </div>
            </div>
            <div class="row" style="width:650px !important">
                <div class="cell-4 text-right">
                    <h4 class="">Postup</h4>
                </div>
                <div class="cell-8 text-center" id="action_id_box">
                    <SELECT class='validate' data-validate='required' data-type='select2' autocomplete='off'  id='action_id' name='action_id' class='' style='width:98%'>";
                        <OPTION value=""></OPTION>    
                        <?php echo listSubjectCardAction($action_type)?>
                    </SELECT>
                </div>
            </div>
             <div class="row" style="width:650px !important">
                <div class="cell-4 text-right">
                    <h4 class="">Dodavatel / Servis</h4>
                </div>
                <div class="cell-8 text-center">
                    <SELECT class='validate' data-validate='required' data-type='select2' autocomplete='off'  id='supplier_id' name='supplier_id' class='' style='width:98%'>";
                        <OPTION value=""></OPTION>    
                        <?php echo listVendors(null)?>
                    </SELECT>
                </div>
            </div>
            <div class="row" style="width:650px !important" id="revize_supplier_contact_existing">
                    <div class="cell-4 text-center ">
                        <h4 class="">Kontaktní osoba</h4>
                    </div>
                    <div class="cell-8 text-center">
                        <SELECT class='validate' data-validate='required' data-type='select2' autocomplete='off' id='supplier_contact_id' name='supplier_contact_id' class='' style='width:98%'>";
                            <OPTION value=""></OPTION>  
                            <?php echo $value;?>  
                        </SELECT>
                        <a href="#" onclick="$('#revize_supplier_contact_existing').hide();$('#supplier_contact_id').removeClass('validate');$('#supplier_contact_name').addClass('validate');$('#revize_supplier_contact_new').show();$('#supplier_contact_id').val(null).trigger('change');" class="place-right fg-purple">Nová kontaktní osoba</a>
                    </div>
            </div>
            <div class="row" style="width:650px !important; display:none" id="revize_supplier_contact_new">
                    <div class="cell-4 text-center ">
                        <h4 class="">Nová osoba</h4>
                    </div>
                    <div class="cell-8">
                        <div class="grid">
                            <div class="row">
                                <div class="cell-2 text-right">Jméno</div>
                                <div class="cell-8"><input type="text"  class='' data-validate='required' data-optional='' name="supplier_contact_name" id="supplier_contact_name" value=""/></div>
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
                    </div>
                </div>
            <div class="row" style="width:650px !important">
                <div class="cell-4 text-right">
                    <h4 class="">Pohotovost</h4>
                </div>
               <div class="cell-8 text-center">
				    <input type='checkbox' name='emergency_flag' id='emergency_flag' data-role='checkbox' value='1'   data-cls-caption='text-bold' data-caption=''/></div>
			    </div>
            </div>
            <div class="row" style="width:650px !important">
                <div class="cell-4 text-right">
                    <h4 class="">Poznámka</h4>
                </div>
               <div class="cell-8 text-center">
				    <input type="text" autocomplete='off'  class="metro-input text-center" id="note" name="note" value=""/>
			    </div>
            </div>

            <div class="row">
                <div class="cell text-center m-4">
                    <button class="button large success mr-3" onclick="adminSubjectCardDataSubmit('subjectcard_data'); return false;" id="saveButton">Uložit</button>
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



    $(document).ready(function(){
  
        $("#area_id").select2({
            placeholder:"Zvolte Oblast",
            allowClear:1,
            dropdownCssClass: 'select2-result-300',
        });

        $("#action_id").select2({
            placeholder:"Zvolte postup",
            allowClear:1,
            dropdownCssClass: 'select2-result-300'
        });

        $("#supplier_id").select2({
            placeholder:"Zvolte Dodavatele",
            allowClear:1,
            dropdownCssClass: 'select2-result-300'
           
        });

        $("#supplier_contact_id").select2({    dropdownCssClass: '',    placeholder: 'Vyberte kontakt', allowClear:true });
        
        $("#supplier_id").on("select2:select",function(e){
            populateSupplierContacts(this.value);
            $("#supplier_contact_id").val(null).trigger("change");
        });

        $('*[aria-labelledby="select2-action_id-container"]').addClass("bd-blue");

      
   




});
</script>