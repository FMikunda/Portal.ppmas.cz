<?php
if (!securityCheckRoleAccess(Array("spravce"))){
    die("access denied");
}

if (!IsSet($formError)) $formError=Array();

?>


<div class="grid">
   
    <div class="row border-bottom bd-gray">
        <div class="cell "><h2 class="text ml-2 m-0 mt-1 mb-2">Přidat záznam <span id="header_type"></span></h2></div>
        <hr class="bg-darkGray"/>
    </div>

    <div class="row">
        <form name="revizeHeader" action="savedata.php" id="revize_new_entry" method="POST">
        <input type="hidden" autocomplete='off' name="action" id="form_action" value="revize_new_entry"/>
        <input type="hidden" autocomplete='off' name="type" id="form_type" value=""/>


        <div class="container-fluid" id="grid_form_type" style=" width:700px !important">
            <div class="row">
                <div class="cell">
                    <h3 class="text-light ml-2 m-0 mt-1 mb-2">Zvolte typ:</h3>
                </div>
            </div>
            <div class="row flex-align-center"style="height:5rem;">
                <div class="cell text-center">
                    <button class="button big large fg-white bg-darkViolet" onclick='populateRevizeTemplates("R"); $("#form_type").val("R"); $("#grid_form_type").toggle(); $("#grid_form_main").toggle(); $("#header_type").html(" - "+$(this).text()); return false;'>Revize</button>
                </div>
                <div class="cell text-center">
                    <button class="button large fg-white  bg-darkCyan" onclick='populateRevizeTemplates("S"); $("#form_type").val("S"); $("#grid_form_type").toggle(); $("#grid_form_main").toggle(); $("#header_type").html(" - "+$(this).text()); return false;'>Servis</button>
                </div>
                <div class="cell text-center">
                    <button class="button large fg-white  bg-darkIndigo" onclick='populateRevizeTemplates("K"); $("#form_type").val("K"); $("#grid_form_type").toggle(); $("#grid_form_main").toggle();$("#header_type").html(" - "+$(this).text()); return false;'>Kalibrace</button>
                </div>
            </div>
        </div>

         <div class="grid" id="grid_form_main" style="display:none">
            <div class="row" style="width:600px !important">
                <div class="cell-4 text-right">
                    <h4 class="">Název objektu</h4>
                </div>
                <div class="cell-8 text-center">
                    <SELECT class='validate' autocomplete='off'  id='subject_id' name='subject_id' class='' style='width:98%'>";
                        <OPTION value=""></OPTION>    
                        <?php echo listSubjects(Array("spravce"),@$subject_id);?>
                    </SELECT>
                </div>
            </div>
            <div class="row" style="width:600px !important">
                <div class="cell-4 text-right">
                    <h4 class="">Dodavatel</h4>
                </div>
                <div class="cell-8 text-center">
                    <SELECT class='validate' autocomplete='off'  id='supplier_id' name='supplier_id' class='' style='width:98%'>";
                        <OPTION value=""></OPTION>    
                        <?php echo listVendors(@$supplier_id)?>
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
            <div class="row" style="width:600px !important">
                <div class="cell-4 text-right">
                    <h4 class="">Šablona</h4>
                </div>
               <div class="cell-8 text-center">
				    <select class='mb-1 pr-2' id='template_id' name="template_id"></select>
                    <input type="hidden" autocomplete='off'  class="metro-input text-center" id="form_unit"     name="repeat_unit" value="" style="width:"/>
                    <input type="hidden" autocomplete='off'  class="metro-input text-center" id="form_interval" name="repeat_interval" value="" style="width:"/>
			    </div>
            </div>
            <div class="row" style="width:600px !important">
                <div class="cell-4 text-right">
                    <h4 class="">Platnost Od</h4>
                </div>
               <div class="cell-8 text-center">
				    <input type="text" autocomplete='off'  class="metro-input text-center" id="valid_from" name="valid_from" value="" style="width:"/>

			    </div>
            </div>
            <div class="row" style="width:600px !important">
                <div class="cell-4 text-right">
                    <h4 class="">Platnost Do</h4>
                </div>
               <div class="cell-8 text-center">
				    <input type="hidden" autocomplete='off'  class="metro-input text-center" id="valid_till" name="valid_till" value="" style="width:"/>
                     <h5 class='text-center text-bold m-0 p-1' id='validTillText'></h5>
			    </div>
            </div>

            <div class="row">
                <div class="cell text-center m-4">
                    <button class="button large success mr-3" onclick="revizeCreateNewEntry('revize_new_entry'); return false;" id="saveButton">Uložit</button>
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

    function populateRevizeTemplates(type){
        var url = "json/json.php?action=s2d_revize_templates&type="+type;
		    $("#template_id").select2({
				data:AjaxLoadData(url,"json"),
				width:'100%',
				placeholder:'Zvolte šablonu', 
				allowClear:true}).val(null).trigger("change");
    }



    $(document).ready(function(){
        $("#subject_id").select2({
            placeholder:"Zvolte Objekt",
            allowClear:1,
            dropdownCssClass: 'select2-result-300'
        });
        $("#supplier_id").select2({
            placeholder:"Zvolte Dodavatele",
            allowClear:1,
            dropdownCssClass: 'select2-result-300'
        });
        $("#valid_till").datepicker({
            showButtonPanel: true
        });

        $("#supplier_contact_id").select2({    dropdownCssClass: '',    placeholder: 'Vyberte kontakt', allowClear:true });
        
        $("#supplier_id").on("select2:select",function(e){
            populateSupplierContacts(this.value);
            $("#supplier_contact_id").val(null).trigger("change");
        });

        $("#template_id").on("select2:select",function(e){
            if ($(this).val()>0){
                var url = 'json/json.php?action=get_template&id='+$(this).val();
                var data = AjaxLoad(url,'json');
                if(data){
                    $("#form_unit").val(data.repeat_unit);
                    $("#form_interval").val(data.repeat_interval);
                    $("#valid_till").val('');
                    $("#valid_from").val('');
                    $("#validTillText").text('');
                }
            }
        });

        $("#valid_from").datepicker({
        showButtonPanel: true,
        onSelect: function(dateText) {
            var date = moment(dateText,"DD.MM.YYYY");
            if (date.isValid()){
                console.log(date);
                unit = $("#form_unit").val()=="R" ? "Y" : $("#form_unit").val();
                var newDate = moment(date).add($("#form_interval").val(),unit);
                $("#validTillText").text(moment(newDate).format("DD.MM.YYYY"));
                $("#valid_till").val(moment(newDate).format("DD.MM.YYYY"));
            }else{
                console.log("Unable to get a date from "+ dateText);
            }
                
        }
    });


});
</script>