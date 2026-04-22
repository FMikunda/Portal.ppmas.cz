<?php

if (!securityCheckRoleAccess(Array("spravce"))){
    die("access denied");
}

    $source = IsSet($_GET["source"]) ? $_GET["source"] : ""; 
    
    switch($source){
        // Nahrani potvrzeni o provedeni praci
        case "dokument":
            
        break;
        case "revizeDetail":
            
        break;
        default:
            
    }



?>

    <script src="<?php echo  $portal["urlPath"]?>/js/upload.js"></script>
<div class="grid p-1" style="min-width:400px !important;">
    <div class="row">
        <h2>Přidat Zápis </h2>
        <hr class="bg-dark"/>
    </div>

<div class="grid">
    <div class="row ">
        <div id="documentHeaderForm" class="cell-10 offset-1 bg-grey text-center p-3 border bd-darkGray border-radius-10">
            <h4 class='text-left m-0 p-0'>Základní informace</h4>
            <div id="" style="height:4rem" class="text-center p-3">
                    <select name='subject_id'  id="document_upload_subject_id" style="width:100%" onChange="ZapisCheckData()">
                        <option></option>
                            <?php echo listSubjects(Array("spravce"),null); ?>
                    </select>
            </div>

            <div id="" style="height:4rem" class="text-center p-3">
                    <select name='zapis_type' id="document_upload_zapis_type" style="width:100%" onChange="ZapisCheckData()">
                        <option></option>
                            <?php 
                                   $types = SQL_GetTableEnumValues("doc_zapis","zapis_type");
                                   foreach($types as $type){
                                        echo "<OPTION value='".$type."'>".$type."</OPTION>";
                                   }
                                
                                ?>
                    </select>
            </div>

            <div class="row">
                <div class="cell-7 ">
                    <h6 class='mt-2 text-light fg-drakGrey'><span class='mif-calendar'></span> Datum konání:</h6>
                </div>
                <div class='cell-5'>
                    <input type="text" autocomplete='off'  class="metro-input text-center bd-red" id="zapis_date" name="zapis_date" value="" style="width:300" onChange="ZapisCheckData()"/>
                    
                </div>
            </div>
           
        </div>
    </div>
       
    <div class="row mt-2 " id="uploadAreaRow" style='display:none'>
        <div class="cell-10 offset-1 p-3 op-yellow-hi text-center p-3 border bd-darkGray border-radius-10">
            <div id="uploadArea" style="height:6rem" class=""  data-source="<?php echo $source;?>" data-action="zapis_add">
                    <div id="uploadAreaIcon" class="mif-folder-open mif-4x fg-cyan "></div>
                    <div id="uploadAreaText"><a href="#" id="uploadLink">Klikněte zde </a> nebo přetáhněte soubor do zóny pro přetažení</div>
                    <input type="file" name="file" id="uploadFile" style="display:none"/>
            </div>
        </div>
    </div>

</div>
    <script>
        
    $(document).ready(function(){
        $("#zapis_date").datepicker({
            showButtonPanel: true,
        });

       $("#document_upload_subject_id").select2({
            placeholder:"Zvolte Objekt",
            allowClear:1
        });
        $("#document_upload_zapis_type").select2({
            placeholder:"Zvolte Typ zápisu",
            allowClear:1
        });
  });
        function ZapisCheckData(){
            console.log($("#document_upload_subject_id").val());
            console.log($("#document_upload_zapis_type").val());

            if ($("#document_upload_subject_id").val()>0 && $("#document_upload_zapis_type").val()!="" && $("#zapis_date").val()!=""){
                $("#uploadAreaRow").show();
                $("#documentHeaderForm").removeClass("bg-light").addClass("op-lime-low");

            }else{
                $("#uploadAreaRow").hide();
                $("#documentHeaderForm").removeClass("op-lime-low").addClass("bg-light");
            }
        }
  


    </script>