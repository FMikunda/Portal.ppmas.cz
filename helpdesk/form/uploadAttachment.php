<?php
    $ticket    = HelpdeskGetSimpleTicketById($id);

    $source                 = IsSet($_GET["source"])            ? $_GET["source"] : ""; 
    $skipPrimary            = IsSet($_GET["skipPrimary"])       ? $_GET["skipPrimary"] : 0; 
    $skipConfirmation       = IsSet($_GET["skipConfirmation"])  ? $_GET["skipConfirmation"] : 0; 
    $remove                 = IsSet($_GET["remove"])            ? $_GET["remove"] : 0; 
    $manualOnly             = IsSet($_GET["manualOnly"])        ? $_GET["manualOnly"] : 0; 
    
    switch($_GET["source"]){
        // Nahrani potvrzeni o provedeni praci
        case "detail":
            $isConfirmation = 1;
            $action ="helpdesk_ticket";
            $url = "ajax.php?action=ticket_detail&id=".$ticket["ticket_id"];
            $target = "fancyformid";
            $remove = 0;
            $skipPrimary=1;
          
        break;
        default:
            $isConfirmation = 0;
            $action ="helpdesk_ticket";
            $url = "";
            $target = "fancyformid";
    }


?>


<div class="grid" style="min-width:800px !important;">
    <div class="row">
        <h2>Přidat přílohu | Požadavek #<?php echo $ticket["ticket_id"]?></h2>
        <hr class="bg-dark"/>
    </div>
    <div class="row">
        <div class="cell p-3">
            <div id="uploadArea" style="height:6rem" class="bg-light text-center p-3 border bd-darkGray border-radius-10" data-confirmation="<?php echo $isConfirmation?>" data-skipPrimary="<?php echo $skipPrimary?>" data-remove="<?php echo $remove?>" data-source="<?php echo $source;?>" data-action="<?php echo $action;?>" data-manualOnly="<?php echo $manualOnly?>" data-skipConfirmation="<?php echo $skipConfirmation?>" data-url="<?php echo $url?>" data-target="<?php echo $target;?>" data-itemId="<?php echo $ticket["ticket_id"];?>">
                    <div id="uploadAreaIcon" class="mif-folder-open mif-4x fg-cyan "></div>
                    <div id="uploadAreaText"><a href="#" id="uploadLink">Klikněte zde </a> nebo přetáhněte soubor do zóny pro přetažení</div>
                    <input type="file" name="file" id="uploadFile" style="display:none"/>
            </div>
        </div>
</div>
