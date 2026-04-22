<?php
    $invoice    = PodatelnaPPMGetInvoiceBasicById($id);

    $source                 = IsSet($_GET["source"])            ? $_GET["source"] : ""; 
    $skipPrimary            = IsSet($_GET["skipPrimary"])       ? $_GET["skipPrimary"] : 0; 
    $skipConfirmation       = IsSet($_GET["skipConfirmation"])  ? $_GET["skipConfirmation"] : 0; 
    $remove                 = IsSet($_GET["remove"])            ? $_GET["remove"] : 0; 
    $manualOnly             = IsSet($_GET["manualOnly"])        ? $_GET["manualOnly"] : 0; 
    
    switch($_GET["source"]){
        // Nahrani potvrzeni o provedeni praci
        case "invoice_head_confirmation":
            $isConfirmation = 1;
            $action ="podatelna_ppm_attachment";
            $url = "ajax.php?action=invoice_documents&id=".$invoice["id"]."&confirmation=1";
            $target = "invoiceConfirmationDocuments";
            $remove = 0;
            $skipPrimary=1;
          
        break;
        default:
            $isConfirmation = 0;
            $action ="podatelna_ppm_attachment";
            $url = "ajax.php?action=invoice_documents&id=".$invoice["id"];
            $target = "invoiceDocuments";
    }


?>


<div class="grid" style="min-width:800px !important;">
    <div class="row">
        <h2>Přidat přílohu | <?php echo ($invoice["faktura_id"]!="" ? $invoice["faktura_id"] : $invoice["draftId"])?></h2>
        <hr class="bg-dark"/>
    </div>
    <div class="row">
        <div class="cell p-3">
            <div id="uploadArea" style="height:6rem" class="bg-light text-center p-3 border bd-darkGray border-radius-10" data-confirmation="<?php echo $isConfirmation?>" data-skipPrimary="<?php echo $skipPrimary?>" data-remove="<?php echo $remove?>" data-source="<?php echo $source;?>" data-action="<?php echo $action;?>" data-manualOnly="<?php echo $manualOnly?>" data-skipConfirmation="<?php echo $skipConfirmation?>" data-url="<?php echo $url?>" data-target="<?php echo $target;?>" data-itemId="<?php echo $invoice["id"];?>">
                    <div id="uploadAreaIcon" class="mif-folder-open mif-4x fg-cyan "></div>
                    <div id="uploadAreaText"><a href="#" id="uploadLink">Klikněte zde </a> nebo přetáhněte soubor do zóny pro přetažení</div>
                    <input type="file" name="file" id="uploadFile" style="display:none"/>
            </div>
        </div>
</div>
