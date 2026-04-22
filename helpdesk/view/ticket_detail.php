<?php
$ticket = $id > 0 ? HelpdeskGetSimpleTicketById($id) : false;
$attachments = $ticket ? HelpdeskGetTicketAttachments($ticket["ticket_id"]) : array();
$notes = $ticket ? HelpdeskGetTicketNotes($ticket["ticket_id"]) : array();
$comms = $ticket ? HelpdeskGetTicketCommunications($ticket["ticket_id"]) : array();

function formatTicketDate($value){
    if (!$value || $value == "0000-00-00 00:00:00"){
        return "-";
    }
    return date("d.m.Y H:i", strtotime($value));
}

function renderRequestorIcon($type){
    switch($type){
        case "OWNERS": return "<span class='mif-home fg-white bg-cyan p-1 mr-1 border-radius-7'></span>";
        case "DEPUTY": return "<span class='mif-verified fg-white bg-emerald p-1 mr-1 border-radius-7'></span>";
        case "RENTAL": return "<span class='mif-users fg-white bg-orange p-1 mr-1 border-radius-7'></span>";
        default: return "<span class='mif-user fg-white bg-steel p-1 mr-1 border-radius-7'></span>";
    }
}


if ($ticket["state_id"]<99){
    If ($_SESSION["user_id"]==$ticket["assigned_user_id"] || securityCheckRoleAccess(Array("spravce"))){
        $AllowModify=true;
    }else{
        $AllowModify=false;
    }
}else{
    $AllowModify = false;
}

?>

<style>
    .table.row-hover tbody tr:hover,
    .table.row-hover .tbody tr:hover,
    .table.row-hover tbody .tr:hover,
    .table.row-hover .tbody .tr:hover {
        background-color: rgba(233, 143, 203, .1);
        cursor:pointer;
    }
    .detail-badge { display:inline-flex; align-items:center; gap:.5rem; padding:.5rem 1rem; border-radius:999px; font-weight:700; }
    .detail-meta dt { font-weight:700; }
    .detail-meta dd { margin:0 0 1rem 0; }
    .detail-panel { min-height:420px; }

    #target_resolution li a { color:white  !important}
</style>

<div class="container-fluid" id="mainContent">
        <?php if (!$ticket): ?>
        <div class="row">
            <div class="cell">
                <div class="panel warning">
                    <div class="heading">Požadavek nenalezen</div>
                    <div class="content">Zadané ID požadavku není platné nebo neexistuje.</div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Hlavička -->
        <div class="row bg-grayWhite border-radius-10 bd-gray border">
            <div class="cell-4 m-0">
                <h3 class="text- mb-0 ml-10 m-1 text-bold">Požadavek #<?php echo $ticket["ticket_id"]; ?></h3>
            </div>
            <div class="cell-5 text m2-5 border-radius-10">
                <h4 class="text-normal fg-darkGrayBlue mt-0 p-0 mb-0 ml-10 text-bold"><?php echo $ticket["subject_name"]; ?></h4>
            </div>
            <div class="cell-3 text-center border-radius-10 bg-<?php echo $ticket["state_color"] ?: 'gray'; ?> border">
                <h4 class="text-normal mb-0 ml-10 mt-4 fg-white"><span class="mif-<?php echo $ticket["state_icon"] ?: 'tag'; ?>"></span> <?php echo $ticket["state_name"]; ?></h4>
            </div>
        </div>

        <!-- Timeline/Progress bar -->
        <div class="row mt-2 mb-2" style="opacity:0.9">
            <div class="cell-3 p-0 m-0 text-center bg-darkMauve fg-white">
                <span class="mif-tag place-left mif-3x mt-3 ml-3"></span>
                <small class="fg-white">Přiřazeno</small>
                <h6 class="mt-1 p-0"><strong><?php echo @$ticket["assigned_displayName"]; ?> </strong></h6>
            </div>
            <div class="cell-3 p-0 m-0 text-center bg-<?php echo $ticket["priority_color"] ?: 'gray'; ?> fg-white">
                <span class="mif-<?php echo $ticket["priority_icon"] ?: 'star'; ?> place-left mif-3x mt-3 ml-3"></span>
                <small class="fg-white">Priorita</small>
                <h6 class="mt-1 p-0"><strong><?php echo $ticket["priority_name"]; ?></strong></h6>
            </div>
            <div class="cell-3 p-0 m-0 text-center bg-darkMauve fg-white">
                <span class="mif-folder-open2 place-left mif-3x mt-3 ml-3"></span>
                <small class="fg-white">Kategorie</small>
                <h6 class="mt-1 p-0"><strong><?php echo $ticket["category_name"]; ?></strong></h6>
            </div>
            <div class="cell-3 p-0 m-0 text-center bg-darkMauve fg-white">
                <span class="mif-<?php echo $ticket["state_icon"] ?: 'tag'; ?> place-left mif-3x mt-3 ml-3"></span>
                <small class="fg-white">Poslední aktualizace</small>
                <h6 class="mt-1 p-0"><strong><?php echo formatTicketDate($ticket["last_update"]); ?></strong></h6>
            </div>
        </div>

        <!-- Prvni radek 4 sloupce -->
        <div class="row">
            <!-- Kontakt žadatele -->
            <div class="cell-3" id="ticket_r1_c1">
                <!-- Kontakt žadatele -->
                <div class="border bd-darkBlue m-2 bg-white">
                    <div class="bg-darkBlue pt-1 pb-1">
                        <h3 class="text-light m-1 fg-white">Kontakt žadatele</h3>
                    </div>
                    <div class="grid p-4">
                        <div class="row m-0">
                            <?php echo renderRequestorIcon($ticket["requestor_type"]); ?>
                            <strong><?php echo $ticket["ownership_person_id"]!="" ? "<a href='#' onclick='Fancybox.show([{src: \"ajax.php?action=ownership_person_detail&id=".$ticket["ownership_person_id"]."\", type: \"ajax\", opts:{touch:false,dragToClose: false}}]);'>".   $ticket["requestor_name"]."</a>" : '-'; ?></strong>
                        </div>
                        <div class="row m-0 mt-2">
                            <small><strong>Telefon:</strong><br><?php echo $ticket["requestor_phone"] ?: '-'; ?></small>
                        </div>
                        <div class="row m-0">
                            <small><strong>Email:</strong><br><?php echo $ticket["requestor_email"] ?: '-'; ?></small>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Objekt a prostor -->
            <div class="cell-3" id="ticket_r1_c2">
                <!-- Objekt a prostor -->
                <div class="border bd-darkGreen m-2 bg-white">
                    <div class="bg-darkGreen pt-1 pb-1">
                        <h3 class="text-light m-1 fg-white">Objekt a prostor
                            <span class='place-right mr-1' id="objekt_cardPreview"><a href="#" onclick="parent.Fancybox.show([{ src: 'ajax.php?action=subjectcard_detail&source=detail&id=<?php echo $ticket["subject_id"]; ?>', type: 'ajax', opts:{touch:false,dragToClose: false}}]);" class="fg-yellow text-bold" title="Karta objektu"><span class="mif-book-reference"></span></a></span>

                        </h3>
                    </div>
                    <div class="grid p-4">
                        <div class="row m-0">
                            <strong><?php echo $ticket["subject_name"] ?: '-'; ?></strong>
                        </div>
                        <?php if (!empty($ticket["unit_name"])): ?>
                        <div class="row m-0 mt-2">
                            <small><strong>Jednotka:</strong><br><?php echo $ticket["unit_type"] ?: '-'; ?> | <?php echo $ticket["unit_name"] ?: '-'; ?></small>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($ticket["subject_address"])): ?>
                        <div class="row m-0">
                            <small><strong>Adresa:</strong><br><?php echo $ticket["subject_address"]; ?></small>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- Přílohy -->
            <div class="cell-3" id="ticket_r1_c3">
                <div class="border bd-gray m-2 bg-white">
                    <div class="bg-darkOlive pt-1 pb-1">
                        <h3 class="text-light m-1 fg-white">Přílohy
                        <?php
                            if (securityCheckRoleAccess(Array() || $ticket["assigned_user_id"]==$_SESSION["user_id"])){
                        ?>
                        <small class="mif-plus m-1 fg-yellow place-right" style='cursor:pointer' onClick="Fancybox.show([{src: 'form.php?action=upload_attachment&id=<?php echo $ticket["ticket_id"]?>&source=helpdesk_ticket_detail',type: 'iframe', width: 1000, height: 400, preloader: 'true',cache: false,}]);"></small>
                        <?php
                            }
                        ?>
                        </h3>
                    </div>
                    <div class="grid p-4" style="height:180px; overflow:scroll" class=" bg-grayWhite">
                        <?php if (!empty($attachments)): ?>
                            <?php foreach($attachments as $att): ?>
                                <div class="row mb-2">
                                    <div class="cell">
                                        <a href="getfile.php?action=getTicketAttachment&id=<?php echo $att['attachment_id']; ?>" target="_blank"><?php echo $att['displayName']; ?></a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="row">
                                <div class="cell">Žádné přílohy k tomuto požadavku.</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>  
            <!-- Inerni poznámka -->
            <div class="cell-3" id="ticket_r1_c4">
                <!-- Interní poznámka -->
                <div class="border bd-gray m-2 bg-white">
               <div class="bg-darkOlive pt-1 pb-1">
                        <h3 class="text-light m-1 fg-white">Interní poznámky</h3>
                    </div>
                    <div class="grid p-4">
                        <div style="height:150px; overflow-y:hidden">
                            <div class="">
                                <form id="InterniPoznamkaForm" class="no-paddig no-margin" onsubmit="return false">
                                <input type="hidden" name="action" value="helpdesk_update_internal_note"/>
                                <input type="hidden" name="id" value="<?php echo $id;?>"/>
                                <small><textarea style="width:100% !important" rows="7" id="InterniPoznamka" name="internal_note"><?php echo $ticket["internal_note"]; ?></textarea></small>
                                <h5 class="place-left" id="InterniPoznamkaResult"></h5>
                                
                                <?php if ($AllowModify){?>
                                    <button class="small-button button success mini place-right" onclick="submitData($('#InterniPoznamkaForm').serialize()); return false;">Uložit</button>
                                <?php } ?>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
                <!-- Požadavek a řešení -->
            <div class="cell-6" id="ticket_r2_c2">
                <div class="border bd-gray m-2 bg-white">
                    <div class="bg-gray pt-1 pb-1">
                        <div class="row">
                            <div class="cell-6">
                                <h3 class="text-light m-1 fg-white">Požadavek</h3>
                            </div>
                            <div class="cell-6 text-right">
                                <a class="button primary full-size" href="#" onclick="Fancybox.show([{src:'form.php?action=ticket_state&source=detail&id=<?php echo $ticket["ticket_id"]; ?>',type:'iframe',preloader:'true',width:'800',height:'420',autoSize:'false',cache:false}]);return false;" title="Změnit stav"><span class="mif-cogs"></span></a>
                                <a class="button warning full-size" href="#" onclick="Fancybox.show([{src:'form.php?action=ticket_priority&source=detail&id=<?php echo $ticket["ticket_id"]; ?>',type:'iframe',preloader:'true',width:'800',height:'420',autoSize:'false',cache:false}]);return false;" title="Změnit prioritu"><span class="mif-list-numbered"></span></a>
                                <a class="button bg-emerald fg-white full-size" href="#" onclick="Fancybox.show([{src:'form.php?action=ticket_category&source=detail&id=<?php echo $ticket["ticket_id"]; ?>',type:'iframe',preloader:'true',width:'800',height:'400',autoSize:'false',cache:false}]);return false;" title="Změnit kategorii"><span class="mif-folder-open2"></span></a>
                                <?php 
                                    echo $ticket["resolved_date"]=="" ? "<a class='button success full-size' href='#' onclick='Fancybox.show([{src:\"form.php?action=ticket_close&source=detail&id=" . $ticket["ticket_id"] . "\",type:\"iframe\",preloader:\"true\",width:\"800\",height:\"420\",autoSize:\"false\",cache:false}]);return false;'><span class=\"mif-checkmark\"></span> Uzavřít požadavek</a>" : ""; 
                                ?>    
                            </div>
                        </div>

                    </div>
                    <div class="grid p-4">
                        <ul data-role="tabs" data-expand="true" data-tabs-type="">
                            <li><a href="#target_issue" class="bg-crimson fg-white" id="target_issue_link" onclick="$(this).removeClass('op-crimson-hi').addClass('bg-crimson'); $('#target_resolution_link').removeClass('bg-emerald').addClass('op-emerald-hi')">Popis požadavku</a></li>
                            <li style="<?php echo $ticket['resolved_date']=="" ? 'display:none' : ''; ?>"><a href="#target_resolution" class="op-emerald-hi fg-white" id="target_resolution_link" onclick="$(this).removeClass('op-emerald-hi').addClass('bg-emerald'); $('#target_issue_link').removeClass('bg-crimson').addClass('op-crimson-hi')">Řešení požadavku</a></li>
                        </ul>
                        <div id="target_issue" style="height:200px !important; overflow:scroll" class="op-red-hi bd-crimson border-size-2 border">
                            <div class="row p-5 text-small" style="white-space:pre-wrap;">
                                <?php echo nl2br($ticket["issue_text"]); ?>
                            </div>
                        </div>
                        <div id="target_resolution" style="height:200px !important; overflow:scroll"  class="op-lime-hi bd-emerald border-size-2 border">
                            <div class="row p-5 text-small" style="white-space:pre-wrap;"><?php echo nl2br(@$ticket["resolved_text"]); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cell-6" id="ticket_r2_c3">
                <!-- Přehled komunikace -->
                <div class="border bd-gray m-2 bg-white">
                    <div class="bg-darkCobalt pt-1 pb-1">
                        <h3 class="text-light m-1 fg-white">Přehled komunikace
                            <?php 
                                echo $ticket["resolved_date"]=="" ? "<a class='button primary place-right' href='#' onclick='Fancybox.show([{src:\"form.php?action=ticket_emailresponse&source=detail&id=" . $ticket["ticket_id"] . "\",type:\"iframe\",preloader:\"true\",width:\"1200\",height:\"800\",autoSize:\"false\",cache:false}]);return false;'><span class=\"mif-checkmark\"></span> Odpovědět žadateli</a>" : ""; 
                            ?>    
                       </h3>
                    </div>
                    <div style="height:250; overflow:scroll" class=" bg-grayWhite p-4">
                        <?php if (!empty($comms)): ?>
                            <table class="table compact row-hover striped">
                                <thead>
                                    <tr>
                                        <th>Typ</th>
                                        <th>Čas</th>
                                        <th>Detail</th>
                                        </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    foreach($comms as $comm): 
                                        $typColor = $comm["processed"] ? "fg-emerald" : "fg-orange";
                                    ?>
                                        
                                        <tr>
                                            <td>
                                                <code class="detail-badge <?php echo $typColor; ?>">
                                                    <span class="mif-info"></span>
                                                    <?php echo $comm['action'] ?? 'Neznámý typ'; ?>
                                    </code>
                                            </td>
                                            <td><?php echo formatTicketDate($comm['receivedDateTime'] ?? $comm['receivedDateTime'] ?? ''); ?></td>
                                            <td style="white-space:pre-wrap;"><?php echo nl2br($comm['subject'] ?? ''); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="row">
                                <div class="cell">K tomuto požadavku není žádný záznam.</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="cell">
                <div class="border bd-gray m-2 bg-white">
                    <div class="bg-darkCobalt pt-1 pb-1">
                        <h3 class="text-light m-1 fg-white">Historie</h3>
                    </div>
                    <div class="p-4">
                        <?php if (!empty($notes)): ?>
                            <table class="table compact row-hover striped">
                                <thead>
                                    <tr>
                                        <th>Typ</th>
                                        <th>Čas</th>
                                        <th>Autor</th>
                                        <th>Text</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($notes as $note): ?>
                                        
                                        <tr>
                                            <td>
                                                <code class="detail-badge bg-<?php echo $note['note_color'] ?? 'gray'; ?> fg-white">
                                                    <span class="mif-<?php echo $note['note_icon'] ?? 'info'; ?>"></span>
                                                    <?php echo $note['note_name'] ?? 'Neznámý typ'; ?>
                                    </code>
                                            </td>
                                            <td><?php echo formatTicketDate($note['created'] ?? $note['created'] ?? ''); ?></td>
                                            <td><?php echo $note['createdByName'] ?? ''; ?></td>
                                            <td style="white-space:pre-wrap;"><?php echo nl2br($note['note_text'] ?? ''); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="row">
                                <div class="cell">K tomuto požadavku není žádný záznam.</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
