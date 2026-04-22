<?php
    $invoice            = PodatelnaSvjGetInvoiceFullById($id);
    $subject            = PodatelnaSvjGetSubject($invoice["subject_id"]);
    $vyborApprovers     = PodatelnaSvjGetInvoiceVyborApprovers($invoice["subject_id"]);

if ($invoice["faktura_id"]=="") die("missing faktura_id");

?>




<div class="grid" style="min-width:800px !important;">
    <div class="row">
        <h1>Zpracovat fakturu  <small><?php echo $invoice["faktura_id"]; ?></small></h1>
        <hr class="bg-dark"/>
    </div>
    <div class="row" id='decisionOptions'>
        <div class="grid" style="min-width:800px !important;">
            
        <div class="row op-lime-hi text-center p-3 border bd-green border-radius-10" >
            <div class="grid" style="min-width:800px !important;">
                <div class="row">
                    <div class="cell">
                        <h2 class="text fg-emerald"> <span class='mif-checkmark'></span> Faktura je v pořádku </h2>
                    </div>
                </div>
                <div class="row" >
                    <div class="cell p-3 text-center">
                        <?php 
                            if ($subject["invoice_approve_limit"]==0){
                                echo "<h5 class=\"p-0 m-0 pt-2 fg-crimson\"><span class=\"mif-organization\"></span> Fakturu nelze odeslat výboru</h5>";
                                echo "<small class=\"fg-dark\">Nastavení objektu nevyžaduje schválení výborem</small>";
                            }else{
                                if ($vyborApprovers){
                                    echo "<button class=\"command-button bg-lime fg-white bg-darkLime-hover\" onClick=\"return processRequest('action=podatelnasvj_invoice_createVyborApproval&id=".$id."',true)\">
                                        <span class=\"mif-organization icon\"></span>
                                        <span class=\"caption\">
                                            Odeslat výboru SVJ
                                            <small>Odeslat a zavřít okno</small>
                                        </span>
                                    </button>
                                    <div class=\"text-center\">Počet schvalovatelů: <strong>".count($vyborApprovers)."</strong></div>";
                                }else{
                                    echo "<h5 class=\"p-0 m-0 pt-2 fg-crimson\"><span class=\"mif-organization\"></span> Fakturu nelze odeslat výboru</h5>";
                                    echo "<small class=\"fg-dark\">Nikdo z výboru nemá právo schvalovat faktury</small>";
                                }
                            }
                        ?>
                    </div>
                    <div class="cell p-3  text-center">
                        <button class="command-button  bg-emerald fg-white bg-darkEmerald-hover" onClick="return processRequest('action=podatelnasvj_invoice_sendtoAccounting&id=<?php echo $id;?>',true)">
                                <span class="mif-book-reference icon"></span>
                                <span class="caption">
                                    Odeslat do účetnictví
                                    <small>Odeslat do Domsys-u</small>
                                </span>
                        </button>
                    </div>
                </div>
            </div>    
        </div>
        <div class="row  op-red-hi text-center p-3 border bd-red border-radius-10 mt-5" >
            <div class="grid" style="min-width:800px !important;">
                <div class="row">
                    <div class="cell">
                        <h2 class="text fg-crimson"> <span class='mif-cross'></span> Faktura není v pořádku </h2>
                    </div>
                </div>
                <div class="row" >
            
                    <div class="cell p-3 ">
                        <button class="command-button   bg-crimson fg-white bg-darkCrimson-hover" onClick='$("#decisionOptions").hide(); $("#stornoRequest").show(); return false;' style="width:300px">
                                <span class="mif-event-busy icon"></span>
                                <span class="caption">
                                Žádost o STORNO 
                                    <small>Odeslat zpátky na podatelnu</small>
                                </span>
                        </button>
                    </div>
                    <div class="cell p-3 ">
                        <button class="command-button  bg-orange fg-white bg-darkOrange-hover" onClick='$("#decisionOptions").hide(); $("#repairRequest").show(); return false;' style="width:300px">
                                <span class="mif-tools icon"></span>
                                <span class="caption">
                                Žádost o opravu 
                                    <small>Odeslat zpátky na podatelnu</small>
                                </span>
                        </button>
                    </div>
        </div>
    </div>
    </div>
    </div>

    </div>
    <div class="row  op-crimson-hi text-center p-3 border bd-darkGray border-radius-10" id='stornoRequest' style="display:none">
        <div class="cell p-3 ">
            <h3>Zadejte důvod storna faktury:</h3>
            <input type='text' name='reason' id='reasonText_storno' class='input big'/>
            <div class="fg-red text-small text-left place-left text-bold reasonErrorText" style="display:none">Zadejte důvod storna</div>
            <button class="button alert place-right m-2" onClick='return PodatelnaSvjReturnRequest(<?php echo $id?>,"storno")'> Odeslat žádost</button>
        </div>
    </div>
    <div class="row op-orange-hi text-center p-3 border bd-darkGray border-radius-10" id='repairRequest' style="display:none">
        <div class="cell p-3 ">
            <h3>Zadejte důvod vrácení na podatelnu:</h3>
            <input type='text' name='reason' id='reasonText_repair' class='input big'/>
            <div class="fg-red text-small text-left place-left text-bold reasonErrorText"  style="display:none">Zadejte poznámku pro podatelnu</div>
            <button class="button warning place-right m-2" onClick='return PodatelnaSvjReturnRequest(<?php echo $id?>,"repair")'> Odeslat žádost</button>
        </div>
    </div>

    <form id="invoiceDraftFinal" >
        <input type="hidden" name="action" value="podatelnasvj_invoice_createVyborApproval"/>
        <input type="hidden" name="invoice_id" value="<?php echo $id;?>"/>
        <input type="hidden" name="mode" value="<?php echo $mode;?>"/>
        <input type="hidden" name="decision" value="" id="form_decision"/>
    </form>