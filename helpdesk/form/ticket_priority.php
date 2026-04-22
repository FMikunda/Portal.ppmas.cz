<?php

$priorities = HelpdeskGetPriorities($ticket);

?>


 <form name="helpdesk_ticket_form" action="savedata.php" id="form_ticket_priority" method="POST">
        <input type="hidden" autocomplete='off' name="action" id="form_action" value="helpdesk_ticket_priority"/>
        <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo @$ticket["ticket_id"];?>"/>
        <input type="hidden" autocomplete='off' name="source" id="form_source" value="<?php echo @$source ?>"/>


<div>
    <h3 class="text-light fg-steel"><span class="mif-list-numbered icon"></span> Změna priority požadavku</h3>
    <hr/>
</div>


<div class="grid m-0 pr-4 p-0">
        <div class="row bg-light">
            <div class="cell-5 text-center  m-0 p-0">
                <?php
                echo "<h4 class=\" text-light m-0 p-0 mt-2 fg-".$ticket["priority_color"]."\"><span class=\"mif-".$ticket["priority_icon"]." icon\"></span> ".$ticket["priority_name"]."</h4>";
                ?>
            </div>
            <div class="cell-2 text-center m-0 p-0 ">
                <h4 class='  p-0 m-0'><span class="mif-forward mif-3x fg-gray icon text-light"></span></h4>
            </div>
            <div class="cell-5 text-center">
                <div class='mt-1 '>
                <?php
                    echo "<Select name='priority'  id=\"form_newpriority\" style='width:98%'>";
                    echo "<option></option>";
                    foreach ($priorities as $priority){
                        if ($ticket["priority_id"]==$priority["priority_id"]){
                            continue;
                        } 
                            
                        echo "<option value='".$priority["priority_id"]."'>".$priority["priority_name"].":".$priority["priority_color"].":".$priority["priority_icon"]."</option>";
                    }
                    echo "</select>";
                ?>
                </div>
            </div>
        </div>
<div class="row">
    <div class="cell">
        
        <h4 class="text-light fg-dark" id="poznamkaText">Poznámka</h4>
        <span id="poznamkaVyreseno" class="fg-lightRed " style="display:none"><span class="mif-warning icon>"></span> Poznámku vidí majitel v Klientské zóně</span>
        <span id="poznamkaPovinne" class="fg-lightRed " style="display:none"><span class="mif-warning icon>"></span></span>
        <span id ="notifyRequestorWarning" style="display:none;" class="text-light place-right fg-orange"><span class="icon mif-mail-read"></span> Žadatel obdrží email s poznámkou ! </span> 
        
        
        <div class="input-control textarea full-size">
            <textarea name="poznamka" id="poznamkaTextarea" rows='3'></textarea>
        </div>
    </div>
</div>
<div class="row">
    <div class='cell text-right'>
        <button id='buttonSaveUnit' class='button large success mr-3' onclick="return HelpdeskSaveData('form_ticket_priority')">Uložit</button>
    </div>
</div>
</form>

        
<script>
    function formatTiketPriority (prio) {
        if (!prio.id) { return prio.text; }
        var parts = prio.text.split(":");
        var prio = $('<span class=\"fg-'+ parts[1] +'\"><span class=\"mif-'+ parts[2]+' icon\"></span> ' + parts[0] + '</span>');
        return prio;
    };

    
$(document).ready(function () {
    $("#form_newpriority").select2({
        placeholder: "Zvolte prioritu",
        templateResult: formatTiketPriority,
        templateSelection : formatTiketPriority

    });
          
});
</script>