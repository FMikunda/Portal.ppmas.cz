<?php

if (!securityCheckRoleAccess(Array("spravce"))){
    die("access denied");
}

$source = IsSet($_GET["source"]) ? $_GET["source"] : ""; 
  
$smlouva = GetSmlouva($id);


$valid_till = IsSet($smlouva) && @$smlouva["valid_till"]!="" ? DateTime::createFromFormat("Y-m-d", $smlouva["valid_till"])->format("d.m.Y")  : "";
$permanent = $valid_till=="" ? 1 : 0;

?>
<style>
    body{
        overflow: hidden;
    }
    </style>
        <form name="" action="savedata.php" id="form_smlouva_update" method="POST">
            <input type="hidden" autocomplete='off' name="action" id="form_action" value="smlouva_edit"/>
            <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo @$id;?>"/>
        

<div class="grid m-1" style="min-width:400px !important;">
    <div class="row">
        <h2 class='fg-darkRed'>Editovat Smlouvu</h2>
        <hr class="bg-darkRed"/>
    </div>
<div class="grid m-2 mr-4 op-steel-hi text-center p-3 border bd-darkGray border-radius-10" id="documentHeaderForm">
    <div class="row">
        <div class="cell-4 text-right mr-6">
            <h6 class='mt-1 text-light fg-drakGrey'>Objekt</h6>
        </div>
        <div class="cell-7 text-center">
            <select name='subject_id'  id="form_subject_id" style="width:100%" onChange="ZapisCheckData()">
                <option></option>
                    <?php echo listSubjects(Array("spravce"),$smlouva["subject_id"]); ?>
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
                  echo listVendors($smlouva["supplier_id"],0);                      
                ?>
            </select>
        </div>
    </div>
         <div class="row">
        <div class="cell-4 text-right mr-6">
                <h6 class='mt-1 text-light fg-drakGrey'>Název smlouvy</h6>
        </div>
        <div class='cell-7 text-left'>
            <input type="text" autocomplete='off'  class="metro-inputbd-red place-left" id="form_smlouva_name" name="smlouva_name" value="<?php echo $smlouva["smlouva_name"]?>"  style="width:100%" onKeyUp="ZapisCheckData()"/>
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
                    echo listSmouvaType($smlouva["smlouva_type_id"],0);                           
                ?>
            </select>
        </div>
    </div>
    <div class="row">
        <div class="cell-4 text-right mr-6">
                <h6 class='mt-2 text-light fg-drakGrey'>Platnost Od</h6>
        </div>
        <div class='cell-7 text-left '>
            <input type="text" autocomplete='off'  class="metro-inputbd-red" id="form_valid_from" name="valid_from" value="<?php  echo IsSet($smlouva) ? DateTime::createFromFormat("Y-m-d", $smlouva["valid_from"])->format("d.m.Y") : ""?>" style="width:200px" onChange="ZapisCheckData()"/>
        </div>
    </div>
    <div class="row">
        <div class="cell-4 text-right mr-6">
                <h6 class='mt-2 text-light fg-drakGrey'>Platnost Do</h6>
        </div>
        <div class='cell-7 text-left'>
            <input type="text" autocomplete='off'  class="metro-inputbd-red place-left" id="form_valid_till" name="valid_till" value="<?php echo $valid_till?>" style="width:200px; <?php echo $permanent==1 ? "display:none":""?>" onChange="ZapisCheckData()" />
            <div class="mt-0 place-left">
                <input type="checkbox" data-role="checkbox"  data-style="2" id="form_permanent_contract" name="permanent_contract"  data-cls-check="bd-steel" <?php echo $permanent==1 ? "checked" : ""?> value="<?php echo $permanent?>" onChange="this.value = $(this).is(':checked') ? 1:0; ZapisCheckData()" data-caption="Na dobou neurčitou" onclick="permanentContractToggle()" >    
            </div>
        </div>
    </div>
    <div class="row">
        <div class="cell-4 text-right mr-6">
                <h6 class='mt-2 text-light fg-drakGrey'>Výpovědní lhůta</h6>
        </div>
        <div class='cell-7 text-left '>
            <input type="text" autocomplete='off'  class="metro-input bd-steel"    id="form_notice_period" name="notice_period" value="<?php echo $smlouva["notice_period"];?>" style="width:98%" onChange="ZapisCheckData()"/>
        </div>
    </div>
</div>
 <div class="row">
        <div class="cell text-center">
                 <button class='button large primary' onclick='docSmlouvaUpdate("form_smlouva_update")' id='saveButton'>Aktualizovat</button>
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
            placeholder:"Zvolte Typ smlouvy",
            allowClear:1
        });
  });

    function permanentContractToggle(){
        $("#form_valid_till").toggle();
    }

    function ZapisCheckData(){
        console.log($("#form_permanent_contract").val());

    }
  


    </script>