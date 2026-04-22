<?php
    $invoice            = PodatelnaSvjGetInvoiceFullById($id);
    $subject            = PodatelnaSvjGetSubject($invoice["subject_id"]);
    $vyborApprovers     = PodatelnaSvjGetInvoiceVyborApprovers($invoice["subject_id"]);

if ($invoice["faktura_id"]=="") die("missing faktura_id");

?>




<div class="grid" style="min-width:800px !important;">
    <div class="row">
        <h1>Přidat poznámku <small><?php echo $invoice["faktura_id"]; ?></small></h1>
        <hr class="bg-dark"/>
    </div>
    <div class="row  op-gray-hi text-center p-3 border bd-darkGray border-radius-10">
        <div class="grid" style="min-width:800px !important;">
            <div class="row ">
                <div class="cell p-3 text-left">
                    Zadejte text:
                    <input type='text' name='note' id='invoice_note' class='input big'/>
                    <div class="fg-red text-small text-left place-left text-bold reasonErrorText" style="display:none">Zadejte text poznámky</div>
                <div style="clear:both">
                    <input type="checkbox" data-role="checkbox" name="showVyborFlag" id="showVyborFlag" data-caption="Zobrazit poznámku výboru SVJ" data-cls-check="" data-cls-caption="text-bold fg-dark">
                    <button class="button alert place-right m-2" onClick='return PodatelnaSvjAddNote(<?php echo $id?>)'> Odeslat</button>
                </div>
                </div>

            </div>
        </div>
    </div>
</div>
    
