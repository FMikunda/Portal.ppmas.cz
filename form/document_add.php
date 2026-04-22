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
        <h2>Přidat Dokument </h2>
        <hr class="bg-dark"/>
    </div>

<div class="grid">
    <div class="row ">
        <div id="documentHeaderForm" class="cell-10 offset-1 bg-grey text-center p-3 border bd-darkGray border-radius-10">
            <h4 class='text-left m-0 p-0'>Základní informace</h4>
            <div id="" style="height:4rem" class="text-center p-3">
                    <select name='subject_id' onChange="" id="document_upload_subject_id" style="width:100%" onChange="DokumentCheckData()">
                        <option></option>
                            <?php echo listSubjects(Array("spravce"),null); ?>
                    </select>
            </div>
            <div id="" style="height:4rem" class="text-center p-3">
                <input type="text" id="document_upload_document_name" name='document_name' data-role="input" data-prepend="Název dokumentu:" onKeyUp="DokumentCheckData()" style="width:100%">
            </div>
        </div>
    </div>
       
    <div class="row mt-2 " id="uploadAreaRow" style='display:none'>
        <div class="cell-10 offset-1 p-3 op-yellow-hi text-center p-3 border bd-darkGray border-radius-10">
            <div id="uploadArea" style="height:6rem" class=""  data-source="<?php echo $source;?>" data-action="document_add">
                    <div id="uploadAreaIcon" class="mif-folder-open mif-4x fg-cyan "></div>
                    <div id="uploadAreaText"><a href="#" id="uploadLink">Klikněte zde </a> nebo přetáhněte soubor do zóny pro přetažení</div>
                    <input type="file" name="file" id="uploadFile" style="display:none"/>
            </div>
        </div>
    </div>

</div>
    <script>
        
    $(document).ready(function(){

       $("#document_upload_subject_id").select2({
            placeholder:"Zvolte Objekt",
            allowClear:1
        });
  });
        function DokumentCheckData(){
            if ($("#document_upload_subject_id").val()>0 && $("#document_upload_document_name").val().length>5){
                $("#uploadAreaRow").show();
                $("#documentHeaderForm").removeClass("bg-light").addClass("op-lime-low");

            }else{
                $("#uploadAreaRow").hide();
                $("#documentHeaderForm").removeClass("op-lime-low").addClass("bg-light");
            }
        }
  


    </script>