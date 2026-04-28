<?php

if (!securityCheckRoleAccess(Array("spravce"))){
    die("access denied");
}

$source = IsSet($_GET["source"]) ? $_GET["source"] : ""; 
  


?>
<style>
    body{
        overflow: hidden;
    }
    </style>
<script src="<?php echo  $portal["urlPath"]?>/js/upload.js"></script>
<div class="grid m-1" style="min-width:400px !important;">
    <div class="row">
        <h2 class='fg-darkRed'>Přidat Smlouvu</h2>
        <hr class="bg-dark"/>
    </div>

<div class="grid m-2 mr-4 op-steel-hi text-center p-3 border bd-darkGray border-radius-10" id="documentHeaderForm">
    <div class="row">
        <div class="cell-4 text-right mr-6">
            <h6 class='mt-1 text-light fg-drakGrey'>Objekt</h6>
        </div>
        <div class="cell-7 text-center">
            <select name='subject_id'  id="form_subject_id" style="width:100%" onChange="ZapisCheckData()">
                <option></option>
                    <?php echo listSubjects(Array("spravce"),null); ?>
            </select>
        </div>
    </div>
    <div class="row">
        <div class="cell-4 text-right mr-6">
                <h6 class='mt-1 text-light fg-drakGrey'>Smluvní strana</h6>
        </div>
       <div class="cell-7 text-center">
            <select name='supplier_id' id="form_supplier_id" style="width:100%" onChange="ZapisCheckData()">
                <option></option>
                <?php 
                  echo listVendors(null,0);                      
                ?>
            </select>
        </div>
    </div>
     <div class="row">
        <div class="cell-4 text-right mr-6">
                <h6 class='mt-1 text-light fg-drakGrey'>Název smlouvy</h6>
        </div>
        <div class='cell-7 text-left'>
            <input type="text" autocomplete='off'  class="metro-inputbd-red place-left" id="form_smlouva_name" name="smlouva_name" value=""  style="width:100%" onKeyUp="ZapisCheckData()"/>
        </div>
    </div>
    <div class="row">
        <div class="cell-4 text-right mr-6">
                <h6 class='mt-1 text-light fg-drakGrey'>Kategorie smlouvy</h6>
        </div>
       <div class="cell-7 text-center">
            <select name='smlouva_type_id' id="form_smlouva_type_id" style="width:100%" onChange="ZapisCheckData()">
                <option></option>
                <?php 
                    echo listSmouvaType(null,0);                           
                ?>
            </select>
        </div>
    </div>
    <div class="row">
        <div class="cell-4 text-right mr-6">
                <h6 class='mt-2 text-light fg-drakGrey'>Platnost Od</h6>
        </div>
        <div class='cell-7 text-left '>
            <input type="text" autocomplete='off'  class="metro-inputbd-red" id="form_valid_from" name="valid_from" value="" style="width:200px" onChange="ZapisCheckData()"/>
        </div>
    </div>
    <div class="row">
        <div class="cell-4 text-right mr-6">
                <h6 class='mt-2 text-light fg-drakGrey'>Platnost Do</h6>
        </div>
        <div class='cell-7 text-left'>
            <input type="text" autocomplete='off'  class="metro-inputbd-red place-left" id="form_valid_till" name="valid_till" value="" style="width:200px" onChange="ZapisCheckData()"/>
            <div class="mt-0 place-left"><input type="checkbox" data-role="checkbox"  data-style="2"  data-cls-check="bd-steel"  id="form_permanent_contract" name="permanent_contract" value="0" onChange="this.value = $(this).is(':checked') ? 1:0; ZapisCheckData()" data-caption="Na dobou neurčitou" onclick="permanentContractToggle()"></div>
        </div>
    </div>
    <div class="row">
        <div class="cell-4 text-right mr-6">
                <h6 class='mt-2 text-light fg-drakGrey'>Výpovědní lhůta</h6>
        </div>
        <div class='cell-7 text-left '>
            <input type="text" autocomplete='off'  class="metro-inputbd-red" id="form_notice_period" name="notice_period" value="" style="width:98%" onKeyUp="ZapisCheckData()"/>
        </div>
    </div>
</div>
<div class="grid m-2 mr-4 text-center " id="uploadAreaBox" style='display:none'>
         <div class="row mt-2 " >
        <div class="cell op-yellow-hi text-center border bd-darkGray border-radius-10">
            <div id="uploadArea" style="height:6rem" class=""  data-source="<?php echo $source;?>" data-action="smlouva_add">
                    <div id="uploadAreaIcon" class="mif-folder-open mif-4x fg-cyan "></div>
                    <div id="uploadAreaText"><a href="#" id="uploadLink">Klikněte zde </a> nebo přetáhněte soubor do zóny pro přetažení</div>
                    <input type="file" name="file" id="uploadFile" style="display:none"/>
            </div>
        </div>
    </div>  
</div>
 
    

</div>
    <script>
        
    $(document).ready(function(){
        $("#form_valid_from").datepicker({
            showButtonPanel: true,
        });
        $("#form_valid_till").datepicker({
            showButtonPanel: true,
        });

       $("#form_subject_id").select2({
            placeholder:"Zvolte Objekt",
            allowClear:1
        });
         $("#form_supplier_id").select2({
            placeholder:"Zvolte Smluvní protistranu",
            allowClear:1
        });
        $("#form_smlouva_type_id").select2({
            placeholder:"Zvolte Kategorii",
            allowClear:1
        });
  });

            function permanentContractToggle(){
                $("#form_valid_till").toggle();
            }

        function ZapisCheckData(){
            console.log($("#form_permanent_contract").val());

            if ($("#form_subject_id").val()>0 && $("#form_supplier_id").val()>0 && $("#form_smlouva_type_id").val()>0 && $("#form_smlouva_name").val().length>5){
                if ($("#form_valid_from").val()!="" && ($("#form_valid_till").val()!="" || $("#form_permanent_contract").val()==1) && $("#form_notice_period").val().length>5){

                
                    $("#uploadAreaBox").show();
                    $("#documentHeaderForm").removeClass("op-steel-hi").addClass("op-lime-low");
                    return false;
                }
            }
            
            $("#uploadAreaBox").hide();
            $("#documentHeaderForm").removeClass("op-lime-low").addClass("op-steel-hi");
            
        }
  


    </script>