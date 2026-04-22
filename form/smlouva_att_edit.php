<?php

if (!securityCheckRoleAccess(Array("spravce","helpdesk"))){
    die("access denied");
}

    $source = IsSet($_GET["source"]) ? $_GET["source"] : ""; 
    $attachment = docGetAttachment($id);
    $smlouva = getSmlouva($attachment["item_id"]);
    $attachments = docGetAttachments("S",$attachment["item_id"]);
    $hasSmlouva = false;
    foreach($attachments as $atts){
        if ($atts["document_category"]=="S"){
            $hasSmlouva = true;
            break;
        }
    }


?>

    <script src="<?php echo  $portal["urlPath"]?>/js/upload.js"></script>
<div class="grid p-1" style="min-width:450px !important;">
    <div class="row">
        <h2 class="fg-darkRed">Editovat přílohu ke smlouvě</h2>
        <hr class="bg-dark"/>
    </div>
   <form name="" action="savedata.php" id="form_smlouva_att_edit" method="POST">
            <input type="hidden" autocomplete='off' name="action" id="form_action" value="smlouva_att_edit"/>
            <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo @$id;?>"/>
            <input type="hidden" autocomplete='off' name="parent_id" id="form_parent_id" value="<?php echo @$attachment["item_id"];?>"/>
        
      
<div id="documentHeaderForm" class="grid bg-light cell-10 offset-1 bg-grey text-center p-3 border bd-darkGray border-radius-10">
    <div class="row ">
        <div class="cell">
            <h4 class='text-left m-0 p-0'>Základní informace</h4><hr class="bg-steel"/>
        </div>
    </div>
    <div class="row ">
        <div class="cell-4 text-right"><h6>Objekt</h6></div>
        <div class="cell-8 text-left"><h6><?php echo $smlouva["subject_name"];   ?> </h6></div>
    </div>
    <div class="row ">
        <div class="cell-4 text-right"><h6>Smlouva</h6></div>
        <div class="cell-8 text-left"><h6><?php echo $smlouva["type_name"];   ?> </h6></div>
    </div>
    <div class="row">
        <div class="cell-4 text-right">
                <h6 class='mt-1 text-light fg-drakGrey'>Kategorie Dokumentu</h6>
        </div>
       <div class="cell-8 text-left m-0 p-1">
        <?php 
        if ($hasSmlouva == true){
            if ($attachment["document_category"]=="S"){
                echo "Dokument byl označen jako SMLOUVA. <br/> Kategorii již nelze změnit";
            }else{
                echo "  <SELECT name='smlouva_doc_cat' id='form_smlouva_doc_cat' style='width:90%'>";
                echo "<option></option>";
                echo "<option value='D' ".($attachment["document_category"]=="D" ? "SELECTED" : "").">Dodatek ke smlouvě</option>";
                echo "<option value='P' ".($attachment["document_category"]=="P" ? "SELECTED" : "").">Příloha smlouvy</option>";
                echo "</SELECT>";
            }
        }else{
             echo "  <SELECT name='smlouva_doc_cat' id='form_smlouva_doc_cat' style='width:90%'>";
                echo "<option></option>";
                echo "<option value='S' ".($attachment["document_category"]=="S" ? "SELECTED" : "").">Hlavní dokument - SMLOUVA</option>";
                echo "<option value='D' ".($attachment["document_category"]=="D" ? "SELECTED" : "").">Dodatek ke smlouvě</option>";
                echo "<option value='P' ".($attachment["document_category"]=="P" ? "SELECTED" : "").">Příloha smlouvy</option>";
                echo "</SELECT>";
        }
        ?>
        </div>
    </div>
</div>
       
    <div class="row mt-2 " id="uploadAreaRow" style='display:none'>
        <div class="cell-10 offset-1 p-3 op-yellow-hi text-center p-3 border bd-darkGray border-radius-10">
            <div id="uploadArea" style="height:6rem" class=""  data-source="<?php echo $source;?>" data-action="smlouva_att_add" data-itemId="<?php echo $id?>">
                  <div class="cell text-center pt-6"><button id="button_spravce" class='button success large' style='display:;' onClick='docSmlouvaAttUpdate("form_smlouva_att_edit"); return false; '>Uložit kategorii dokumentu</button></div>
            </div>
        </div>
    </div>

</div>
    <script>
        
    $(document).ready(function(){
        $("#form_smlouva_doc_cat").select2({
            placeholder:"Zvolte Kategorii dokumentu",
            allowClear:1
        });

    $("#form_smlouva_doc_cat").on("select2:select",function(e){     
        $("#uploadAreaRow").show();
        $("#documentHeaderForm").removeClass("op-steel-hi").addClass("op-lime-low");
    });
    $("#form_smlouva_doc_cat").on("select2:unselect",function(e){     
         $("#uploadAreaRow").hide();
        $("#documentHeaderForm").removeClass("op-lime-low").addClass("op-steel-hi");
    });


  });
       
  


    </script>