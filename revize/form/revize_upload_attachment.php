<?php

if (!securityCheckRoleAccess(Array("spravce"))){
    die("access denied");
}


    $revize    = RevizeGetRecord($id);

    $source                 = IsSet($_GET["source"])            ? $_GET["source"] : ""; 
    $skipPrimary            = IsSet($_GET["skipPrimary"])       ? $_GET["skipPrimary"] : 0; 
    $skipConfirmation       = IsSet($_GET["skipConfirmation"])  ? $_GET["skipConfirmation"] : 0; 
    $remove                 = IsSet($_GET["remove"])            ? $_GET["remove"] : 0; 
    $manualOnly             = IsSet($_GET["manualOnly"])        ? $_GET["manualOnly"] : 0; 
    $docType                = IsSet($_GET["docType"])           ? $_GET["docType"] : ""; 
    
    switch($_GET["source"]){
        // Nahrani potvrzeni o provedeni praci
        case "renewDetail":
            $isConfirmation = 0;
            $action ="revize_upload_document";
            $url = "ajax.php?action=reload_revize_document_list&id=".$revize["id"];
            $target = "revize_content_renew_document_list";
          
        break;
        case "revizeDetail":
            $isConfirmation = 0;
            $action ="revize_upload_document";
            $url = "ajax.php?action=reload_revize_document_list&id=".$revize["id"];
            $target = "revize_content_document_list";
          
        break;
        default:
            $isConfirmation = 0;
            $action ="revize_upload_document";
            $url = "ajax.php?action=reload_revize_document_list&id=".$revize["id"];
            $target = "revize_content_document_list";
    }


?>


<div class="grid" style="min-width:400px !important;">
    <div class="row">
        <h2>Přidat přílohu </h2>
        <hr class="bg-dark"/>
    </div>


<div class="row">
        <div class="cell p-3">
            <div id="typeArea" style="height:6rem" class="bg-light text-center p-3 border bd-darkGray border-radius-10">
                    <div id="">Zvolte typ dokumentu</div>
                    <select name='documentType' onChange="revizeDocumentUploadForm()" id="document_upload_type">
                        <option value=""></option>
                        <option value="P" <?php echo $docType=="P" ? "SELECTED": ""?>>Protokol</option>
                        <option value="M" <?php echo $docType=="M" ? "SELECTED": ""?>>Příloha Emailu (Objednávka / Urgence, ...)</option>
                        <option value="F" <?php echo $docType=="F" ? "SELECTED": ""?>>Protokol - odstranění závady</option>
                        <option value="A" <?php echo $docType=="A" ? "SELECTED": ""?>>Příloha - Ostatní</option>
                    </select>
            </div>
        </div>
    </div>

    
    <div class="row" id="uploadAreaRow" style='display:none'>
        <div class="cell p-3">
            <div id="uploadArea" style="height:6rem" class="bg-light text-center p-3 border bd-darkGray border-radius-10" data-confirmation="<?php echo $isConfirmation?>" data-skipPrimary="<?php echo $skipPrimary?>" data-doctype="" data-remove="<?php echo $remove?>" data-source="<?php echo $source;?>" data-action="<?php echo $action;?>" data-manualOnly="<?php echo $manualOnly?>" data-skipConfirmation="<?php echo $skipConfirmation?>" data-url="<?php echo $url?>" data-target="<?php echo $target;?>" data-itemId="<?php echo $revize["id"];?>">
                    <div id="uploadAreaIcon" class="mif-folder-open mif-4x fg-cyan "></div>
                    <div id="uploadAreaText"><a href="#" id="uploadLink">Klikněte zde </a> nebo přetáhněte soubor do zóny pro přetažení</div>
                    <input type="file" name="file" id="uploadFile" style="display:none"/>
            </div>
        </div>
    </div>


    <script>
        revizeDocumentUploadForm();
        console.log("asasa");
    $(document).ready(function(){

        
        console.log($("#document_upload_type").val());

    });


    </script>