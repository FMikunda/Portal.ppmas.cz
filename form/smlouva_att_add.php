<?php

if (!securityCheckRoleAccess(Array("spravce"))){
    die("access denied");
}

    $source = IsSet($_GET["source"]) ? $_GET["source"] : ""; 
    $smlouva = getSmlouva($id);
?>

    <script src="<?php echo  $portal["urlPath"]?>/js/upload.js"></script>
<div class="grid p-1" style="min-width:450px !important;">
    <div class="row">
        <h2 class="fg-darkRed">Přidat přílohu ke smlouvě</h2>
        <hr class="bg-dark"/>
    </div>

      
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
            <select name='smlouva_doc_cat' id="form_smlouva_doc_cat" style="width:90%" onChange="">
                <option></option>
                <option value='D'>Dodatek ke smlouvě</option>
                <option value='P'>Příloha</option>
                
            </select>
        </div>
    </div>
</div>
       
    <div class="row mt-2 " id="uploadAreaRow" style='display:none'>
        <div class="cell-10 offset-1 p-3 op-yellow-hi text-center p-3 border bd-darkGray border-radius-10">
            <div id="uploadArea" style="height:6rem" class=""  data-source="<?php echo $source;?>" data-action="smlouva_att_add" data-itemId="<?php echo $id?>">
                    <div id="uploadAreaIcon" class="mif-folder-open mif-4x fg-cyan "></div>
                    <div id="uploadAreaText"><a href="#" id="uploadLink">Klikněte zde </a> nebo přetáhněte soubor do zóny pro přetažení</div>
                    <input type="file" name="file" id="uploadFile" style="display:none"/>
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