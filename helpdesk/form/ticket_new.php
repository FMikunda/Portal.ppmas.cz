<?php

function MarkMissing($a,$b){
return false;
};
$missing = "";
$requestor =0;


?>

<h2 class='fg-darkCyan mb-0 pt-0'> <span class='mif-mail-read fg-darkCyan'></span> Nový požadavek</h2>
<hr class='bg-cyan'/>

 <form name="invoiceHeader" action="savedata.php" id="helpdesk_newticket" method="POST">
    <input type="hidden" autocomplete='off' name="action" id="form_action" value="helpdesk_newticket"/>
    <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo $email["id"];?>"/>
    <input type="hidden" autocomplete='off' name="ownership_person_id" id="form_ownership_person_id" value=""/>

<div class="row p-0 m-0" >
    <div class="cell p-o m-0">
        <h4 class="m-0 p-0 ml-5 pt-1 fg-blue"><span class="mif-user icon"></span> Informace o Žadateli</h4>
    </div>
</div>
<div class="row m-0 p-0">
    <div class="cell-3 m-0 p-0 ">
        <div>Typ Žadatele <?php echo MarkMissing("requestorType",@$missing);?></div>
        <div class="input-control  select full-size">
            <select name="requestorType"  style="width:98%" id="tiket_form_requestorType" <?php echo @$requestor==1 ? "DISABLED" : "";?> >
                <option value=""></option>
                <?php  
                    $value = !@$person["ownership_group_name"] ? "OTHERS" : $person["ownership_group_name"];
                    list_PersonType($value);
                ?>
            </select>
        </div>
    </div>
    <div class="cell-9 m-0 p-0 " id="owners_select_container" style="display: none;">
        <div id="owners_select_header">Vybrat majitele</div>
        <div class="input-control  select">
            <select id="tiket_form_owner_select" style="width:98%">
                <option value="">-- Vyberte majitele --</option>
            </select>
        </div>
    </div>
    <div class="cell-9  m-0 p-0" id="requestor_data_container">
        <div class="row ml-5">
            <div class="cell  m-0 p-0">
                <div>Jméno <?php echo MarkMissing("requestorName",@$missing);?></div>
                <div class="input-control text full-size">
                <input type="text" class="validate" data-validate='required'  name="requestorName" value="<?php echo @$person["name"];?>" id="tiket_form_jmeno" <?php echo @$requestor==1 ? "DISABLED" : "";?> />
                </div>
            </div>
            <div class="cell  m-0 p-0">
                <div>Telefon <?php echo MarkMissing("requestorPhone",@$missing);?></div>
                <div class="input-control text full-size">
                <input type="text" class="" name="requestorPhone" value="<?php echo @$person["cell_phone"];?>" id="tiket_form_phone" <?php echo @$requestor==1 ? "DISABLED" : "";?> />
                </div>
            </div>
            <div class="cell  m-0 p-0">
                <div>Email <?php echo MarkMissing("requestorEmail",@$missing);?></div>
                <div class="input-control text full-size">
                <input type="text" class=""  name="requestorEmail" value="<?php echo @$email["senderEmail"];?>" id="tiket_form_email" <?php echo @$requestor==1 ? "DISABLED" : "";?>/>
                </div>
            </div>
        </div>    
    </div>    
</div>


<div class="row p-0 m-0" >
    <div class="cell p-0 m-0">
        <h4 class="m-0 p-0 ml-5 pt-5  fg-blue"><span class="mif-home icon"></span> Informace o objektu</h4>
    </div>
</div>

<div class="row  p-0 m-0 ">
    <div class="cell-5  m-0 p-0">
        <div class='pr-2'>Objekt <?php echo MarkMissing("subject_id",$missing);?> 
            <span style="display:none" class='place-right mr-1 text-small' id="objekt_cardPreview"><a href="#" onclick="parent.Fancybox.show([{ src: 'ajax.php?action=subjectcard_detail&source=detail&id='+ $('#tiket_form_subject').val(), type: 'ajax', opts:{touch:false,dragToClose: false}}]);" class="fg-orange text-bold"><span class="mif-book-reference"></span> Karta objektu</a></span>
            <span style="display:none" class="place-right mr-1" id="objekt_showHavarieInfo"><a href="#" onclick="" class="fg-lightRed text-bold"><span class="mif-warning "></span> Pozor, Havárie ! </a></span>
        </div>
        <div class="input-control  full-size">
            <select name="subject_id"  style="width:98%" id="tiket_form_subject" <?php echo $requestor==1 ? "DISABLED" : "";?>>
                <option value=""></option>
                <?php listSubjects(Array(),$person["subject_id"]);?>
            </select>
        </div>
    </div>
    <div class="cell-5  m-0 p-0">
        <div>Jednotka</div>
        <div class="input-control  full-size">
            <select name="ownership_unit_id" style="width:98%"  id="tiket_ownership_unit_id" >
            <option></option>
            <?php 
                list_OwnershipUnits($person["subject_id"],$unit_id);
            ?>
            </select>
        </div>
    </div>
    <div class="cell-2  m-0 p-0">
        <div>Typ Prostoru  <?php echo MarkMissing("prostorType",$missing);?></div>
        <div class="input-control  full-size">
            <select name="unit_type"  style="width:98%" id="tiket_form_Unitype" >
                <option value=""></option>
                <?php list_OwnershipUnitType();?>
            </select>
        </div>
    </div>
</div>



<div class="row p-0 m-0" >
    <div class="cell  p-0 m-0">
        <h4 class="m-0 p-0 ml-5 pt-5 fg-blue"><span class="mif-tag icon"></span> Informace o požadavku</h4>
    </div>
</div>

<div class="row m-o p-0">
    <div class="cell-4  p-0 m-0">
        <div>Kategorie  <?php echo MarkMissing("c1",$missing);?></div>
        <div class="input-control  full-size">
            <select name="c"  class="full-size" style="width:98%" id="tiket_form_category">
                <option value=""></option>
                <?php list_HelpdeskCategories(@$c);?>
            </select>
        </div>
    </div>
   
    <div class="cell-4  p-0 m-0">
        <div>Bude Přiděleno  
            <?php echo MarkMissing("assigned_user_id",$missing);?> <a href="#" class="place-right pr-2" onclick="GetPirazenoK(); return false;" id="tiket_prirazenoK_link"><span class="mif-list icon"></span></a>
        </div>
        <div class="input-control text">
            <input name="prirazenokName"  style="width:98%" class=""  type="text" class="" READONLY id="tiket_form_prirazeno_displayName" value="<?php ?>" onclick="" />
            <input name="assigned_user_id"  type="hidden" class="" id="tiket_form_assigned_user_id" value="<?php ?>"/>
        </div>
    </div>
    <div class="cell-4  p-0 m-0">
        <div>Priorita <?php echo MarkMissing("priorita",$missing);?></div>
        <div class="input-control  full-size">
            <select name="p"  style='width:98%' id="tiket_form_priority" >
                <option value=""></option>
                <?php 
                   $p = isset($p) ?  $p: 1;
                   echo  list_HelpdeskPriorities($p);
                ?>
            </select>
        </div>
    </div>
</div>

<div class="row p-0 m-0" >
    <div class="cell p-0 m-0">
        <h4 class="m-0 p-0 ml-5 pt-5 fg-blue"><span class="mif-pencil icon"></span> Popis požadavku <?php echo MarkMissing("popis",$missing);?></h4>
    </div>
</div>

<div class="row p-0 m-0" >
    <div class="cell  p-0 m-0">
        <textarea name="t" rows="7" style="width:100%" class="full-size text-small" ></textarea>
    </div>
</div>
<div class="row p-0 m-0">
    <div class="cell-8 p-0 m-0 ">
        <h4 class="m-0 p-0 ml-5 pt-5 fg-blue"><span class="mif-bookmarks icon"></span>Štítek Požadavku</h4>
        <div class="input-control text ">
            <input name="tag"  type="text" class="w-50"  id="tiket_form_stitek" maxlength="50" value="<?php echo @$stitek?>"/>
        </div>
    </div>
    <div class="cell-4 p-0 m-0 align-center" style="padding-top:40px">
        <button class="button mt-5 success large" onclick="HelpdeskSubmitNewTicket('helpdesk_newticket'); return false;">Vytvořit požadavek</button>
    </div>
</div>



</form>

<script>
    $(document).ready(function(){

        $("#tiket_form_requestorType").select2({
            placeholder:"Zvolte typ",
            allowClear:true,
            minimumResultsForSearch: Infinity,
        });

        $("#tiket_form_owner_select").select2({
            placeholder:"Zadejte minimálně 3 znaky",
            allowClear:true,
            minimumInputLength: 3,
            ajax: {
                url: 'json/json.php?action=searchPersons',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        t: $('#tiket_form_requestorType').val()
                    };
                },
                processResults: function (data) {
                    return {
                        results: data.results
                    };
                }
            },
            templateResult: formatOwnerResult,
            templateSelection: formatOwnerSelection
        });

         $("#tiket_form_Unitype").select2({
            allowClear:true,
            placeholder:"Zvolte Typ jednotky",
            minimumResultsForSearch: Infinity,
        });

        $("#tiket_ownership_unit_id").select2({
            allowClear:true,
            placeholder:"Zvolte Jednotku",
            templateResult: formatOwnershipUnitResults,
            templateSelection : formatOwnershipUnitSelection

        });
        
        $("#tiket_form_category").select2({
            allowClear:true,
            placeholder:"Zvolte Kategorii",
        });

         $("#tiket_form_priority").select2({
            allowClear:true,
            placeholder:"Zvolte Prioritu",
            minimumResultsForSearch: Infinity,
            templateResult: formatTiketPriority,
            templateSelection : formatTiketPriority
        });
        

        //Typ žadatele - Majitelé
        $("#tiket_form_requestorType").on("select2:select",function(e){
            var val = $(this).val();

            if (val === "OWNERS") {
                $("#owners_select_header").html("Vyberte Majitele");
                $("#owners_select_container").show();
                $("#requestor_data_container").hide();
            }else if(val === "RENTAL"){
                $("#owners_select_header").html("Vyberte Nájemce");
                $("#owners_select_container").show();
                $("#requestor_data_container").hide();
            }else if (val === "DEPUTY"){
                $("#owners_select_header").html("Vyberte člena výboru");
                $("#owners_select_container").show();
                $("#requestor_data_container").hide();
            } else {
                $("#owners_select_container").hide();
                $("#requestor_data_container").show();
                $("#tiket_form_owner_select").val(null).trigger("change");
                ClearOwnerData();
            }
        });

        $("#tiket_form_requestorType").on("select2:unselect",function(e){
            $("#owners_select_container").hide();
            $("#requestor_data_container").show();
            $("#tiket_form_owner_select").val(null).trigger("change");
            ClearOwnerData();
        });

        $("#tiket_form_owner_select").on("select2:select",function(e){
            var selected = $(this).select2('data')[0];
            if (selected) {
                PopulateOwnerData(selected);
            }
        });

        //Kategorie
        $("#tiket_form_category").on("select2:select",function(e){
            var val   = $(this).val();
            var group = $("#tiket_form_category :SELECTED").data("primarygroup");
            if (group !=""){
                console.log(group);
                UpdatePrirazenoK();
            }
        });
        
        // Objekt
        $("#tiket_form_subject").select2({
            allowClear:true,
            placeholder:"Zvolte Objekt" 
        });
        $("#tiket_form_subject").on("select2:unselect",function(e){ 
                $("#tiket_form_subject").select2("val",""); 
                $("#tiket_ownership_unit_id").prop("disabled",true); 
                UpdatePrirazenoK(); 
                UpdateUnits(null);
                $("#objekt_cardPreview").hide();
        });
        $("#tiket_form_subject").on("select2:select",function(e){
                $("#tiket_ownership_unit_id").prop("disabled",false);
                UpdatePrirazenoK();
                UpdateUnits($(this).val());
                $("#objekt_cardPreview").show();
        });


        //Jednotka
         $("#tiket_ownership_unit_id").on("select2:select",function(e){
             UpdateUnitType();
        });

        

        //Initialize
        InitializeForm();
       

       
        

    });

    function formatOwnershipUnitResults (unit) {
        if (!unit.id) { return unit.text; }
        var parts = unit.text.split("|");
        if (parts.length >= 3) {
            var option = $('<div class="text-bold m-0 p-0">'+parts[0]+'</div><div class="row m-0" p-0><div class="text-small cell-6 m-0 p-0">'+parts[2]+'</div><div class="cell-6 text-small c-0 p-0">'+parts[1]+'</div></div>');
            return option;
        } else {
            return unit.text;
        }
    };

    function formatOwnershipUnitSelection (unit) {
        if (!unit.id) { return unit.text; }
        var parts = unit.text.split("|");
        if (parts.length >= 3) {
            var option = $('<div class="m-0 p-0">('+parts[1]+') '+parts[0]+'</div>');
            return option;
        } else {
            return unit.text;
        }
    };

    function formatTiketPriority (prio) {
        if (!prio.id) { return prio.text; }
        var parts = prio.text.split(":");
        var prio = $('<span class="fg-'+ parts[1] +'"><span class=\"mif-'+ parts[2]+' icon\"></span> ' + parts[0] + '</span>');
        return prio;
    };

    function InitializeForm(){
        // Hide owners container and show requestor data container by default
        $("#owners_select_container").hide();
        $("#requestor_data_container").show();
        
        UpdateUnitType();
        if($("#tiket_form_subject").val()>0){
            $("#tiket_ownership_unit_id").prop("disabled",false);
            UpdateUnits($("#tiket_form_subject").val());
            $("#objekt_cardPreview").show();
        }else{
            $("#tiket_ownership_unit_id").prop("disabled",true);
            $("#objekt_cardPreview").hide();
        }
    }


    function UpdateUnitType(){
        var val = $("#tiket_ownership_unit_id").val();
        if(val>0){
            var url = "json/json.php?action=getOwnershipUnitType&id="+val;
            var response = AjaxLoadData(url,"json");
            if(response){
                $("#tiket_form_Unitype").val(response.data.usage_type).trigger("change");
            }
        }else{
            $("#tiket_form_Unitype").val(null).trigger("change");
        }
    }

    function UpdateUnits(subject_id){
         if(subject_id>0){
            var url = "json/json.php?action=getSubjectUnits&subject_id="+subject_id;
            $("#tiket_ownership_unit_id").select2({data:AjaxLoadData(url,"json"),allowClear:true,placeholder:"Zvolte Jednotku",minimumResultsForSearch: Infinity,templateResult: formatOwnershipUnitResults,templateSelection : formatOwnershipUnitSelection}).trigger("change");
            $("#tiket_ownership_unit_id").val(null).trigger("change");
         }else{
            $("#tiket_ownership_unit_id").empty().trigger("change");
         }
         UpdateUnitType();
    }
  


    function UpdatePrirazenoK(){
        if ($("#tiket_form_subject").val()>0 && ($("#tiket_form_category").val()>0)){
            var url = "json/json.php?action=getAssigned2Category&subject_id="+ $("#tiket_form_subject").val() +"&role_id="+ $("#tiket_form_category :SELECTED").data("primarygroup");
            data = AjaxLoadData(url,'json');
            if(data && data["response"].result==true){
                $("#tiket_form_assigned_user_id").val(data["data"][0].user_id)
                $("#tiket_form_prirazeno_displayName").val(data["data"][0].displayName);
            }else{
                $("#tiket_form_assigned_user_id").val("")
                $("#tiket_form_prirazeno_displayName").val("");
            }
        }else{
            $("#tiket_form_assigned_user_id").val("")
            $("#tiket_form_prirazeno_displayName").val("");
            
        }
    }

        function GetPirazenoK(){
            console.log('"'+$("#tiket_form_subject").val()+'","'+$("#tiket_form_category").val()+'"');
            if ($("#tiket_form_category").val()=="" && $("#tiket_form_subject").val()==""){
                Metro.dialog.create({
                    clsTitle: "bg-red fg-white",
                    width: '500px',
                    title: 'Chyba',
                    content: '<div class="row"><div class="cell"><h5>Nejprve vyberte kategorii a objekt požadavku</h5></div></div>',
                    actions: [
                        {
                            caption: 'OK',
                            cls: 'js-dialog-close bg-green fg-white text-bold',
                            onclick: function(){
                                // Nothing to do, just close
                            }
                        }
                    ]
                });
                return false;
            }else{
                var url = "form.php?action=ticket_new_assignedTo&subject_id="+ $("#tiket_form_subject").val() +"&category_id="+ $("#tiket_form_category").val();
                Fancybox.show([{ src: url, type: 'iframe', preloader: 'true', width: '600', height: '450', autoSize: 'false', cache: false}]);

            }
    }

    function formatOwnerResult(owner) {
        if (!owner.id) { return owner.text; }
        var displayName = owner.name;
        if (owner.subject_name) {
            displayName += ' (' + owner.subject_name + ')';
        }
        return $('<div><strong>' + displayName + '</strong><br/><small style="color:#666;">' + (owner.phone || '') + (owner.phone && owner.email ? ' | ' : '') + (owner.email || '') + '</small></div>');
    }

    function formatOwnerSelection(owner) {
        if (owner.id) { 
            var displayName = owner.name;
            if (owner.subject_name) {
                displayName += ' (' + owner.subject_name + ')';
            }
            return displayName; 
        }else{
            return owner.text;
        }
        
    }

    function PopulateOwnerData(owner) {
        $("#tiket_form_jmeno").val(owner.name);
        $("#tiket_form_phone").val(owner.phone || "");
        $("#tiket_form_email").val(owner.email || "");
        $("#form_ownership_person_id").val(owner.id);
    }

    function ClearOwnerData() {
        $("#tiket_form_jmeno").val("");
        $("#tiket_form_phone").val("");
        $("#tiket_form_email").val("");
        $("#form_ownership_person_id").val("");
    }

        


</script>